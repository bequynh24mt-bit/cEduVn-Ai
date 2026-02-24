<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\AssignmentModel;
use App\Models\SubmissionModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminStatisticsController extends Controller
{
    public function index(Request $request)
    {
        // 1. KPI Cards
        $totalStudents = UserModel::where('role', 'student')->count();
        $totalTeachers = UserModel::where('role', 'teacher')->count();
        $totalAssignments = AssignmentModel::count();
        $totalSubmissions = SubmissionModel::count();

        // Calculate average score (assuming max_score varies, we might need percentage)
        // For simplicity, let's take average of (total_score / max_score * 10) if max_score exists?
        // Or just average 'total_score' if everything is on same scale. 
        // Let's assume average score from submissions directly for now.
        $avgScore = SubmissionModel::avg('total_score');
        $avgScore = number_format($avgScore ?? 0, 2);

        // Completion Rate: Submissions / (Students * Assignments) ? 
        // Or just percentage of assignments that have at least one submission?
        // Let's go with: (Total Submissions / (Total Assignments * Total Students)) * 100 roughly? 
        // Better: Average completion rate per assignment.
        // For now, let's use a simple metric: (Total Submissions / (AssignmentsCount * StudentsCount)) * 100
        // This is rough but gives an idea of "Global Engagement".
        $possibleSubmissions = $totalAssignments * $totalStudents;
        $completionRate = $possibleSubmissions > 0 ? ($totalSubmissions / $possibleSubmissions) * 100 : 0;
        $completionRate = number_format($completionRate, 1);

        // 2. Charts Data

        // Chart 1: Submissions by Date (Last 30 days)
        $submissionsByDate = SubmissionModel::select(DB::raw('DATE(submitted_at) as date'), DB::raw('count(*) as count'))
            ->where('submitted_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartDataSubmissions = [
            'labels' => $submissionsByDate->pluck('date'),
            'data' => $submissionsByDate->pluck('count'),
        ];

        // Chart 2: User Growth (Last 30 days)
        // Requires created_at on users table
        $thirtyDaysAgo = Carbon::now()->subDays(30)->startOfDay();
        $userGrowthRaw = UserModel::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill in all 30 days (including days with 0 registrations)
        $growthLabels = [];
        $growthData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $growthLabels[] = Carbon::now()->subDays($i)->format('d/m');
            $growthData[] = isset($userGrowthRaw[$date]) ? $userGrowthRaw[$date]->count : 0;
        }

        $chartDataGrowth = [
            'labels' => $growthLabels,
            'data' => $growthData,
        ];

        // Chart 3: Subject Distribution
        $assignmentsBySubject = AssignmentModel::select('subject', DB::raw('count(*) as count'))
            ->groupBy('subject')
            ->get();

        $chartDataSubjects = [
            'labels' => $assignmentsBySubject->pluck('subject'),
            'data' => $assignmentsBySubject->pluck('count'),
        ];

        // Chart 4: Heatmap (Hour of day) - Reset daily (only today's data)
        $submissionsByHour = SubmissionModel::select(DB::raw('HOUR(submitted_at) as hour'), DB::raw('count(*) as count'))
            ->whereDate('submitted_at', \Carbon\Carbon::today())
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // 3. Tables Data

        // Top Students (by avg score)
        // Need to join submissions or average score
        // This can be heavy, limit to 10
        $topStudents = UserModel::where('role', 'student')
            ->withCount('submissions')
            ->get() // Better to use join for sorting by score, but Eloquent collection sort for small set is okay
            ->map(function ($student) {
                $student->avg_score = $student->submissions()->avg('total_score') ?? 0;
                return $student;
            })
            ->sortByDesc('avg_score')
            ->take(10);

        // Top Teachers (by assignment count)
        $topTeachers = UserModel::where('role', 'teacher')
            ->withCount('assignments')
            ->orderByDesc('assignments_count')
            ->take(10)
            ->get();

        // Hardest Assignments (lowest avg score)
        $hardestAssignments = AssignmentModel::withCount('submissions')
            ->withSum('submissions', 'total_score')
            ->get()
            ->map(function ($a) {
                // Calculate average
                $a->avg_score = $a->submissions_count > 0 ? $a->submissions_sum_total_score / $a->submissions_count : 0;
                return $a;
            })
            ->sortBy('avg_score')
            ->take(10);


        return view('admin.statistics.index', compact(
            'totalStudents',
            'totalTeachers',
            'totalAssignments',
            'totalSubmissions',
            'avgScore',
            'completionRate',
            'chartDataSubmissions',
            'chartDataGrowth',
            'chartDataSubjects',
            'submissionsByHour',
            'topStudents',
            'topTeachers',
            'hardestAssignments'
        ));
    }

    public function export(Request $request, $type)
    {
        if ($type === 'pdf') {
            $totalStudents = UserModel::where('role', 'student')->count();
            $totalTeachers = UserModel::where('role', 'teacher')->count();
            $totalAssignments = AssignmentModel::count();
            $totalSubmissions = SubmissionModel::count();

            // Re-query top students just for PDF
            $topStudents = UserModel::where('role', 'student')
                ->withCount('submissions')
                ->get()
                ->map(function (UserModel $student) {
                    $student->avg_score = $student->submissions()->avg('total_score') ?? 0;
                    return $student;
                })
                ->sortByDesc('avg_score')
                ->take(10);

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.statistics.pdf', compact(
                'totalStudents',
                'totalTeachers',
                'totalAssignments',
                'totalSubmissions',
                'topStudents'
            ));

            return $pdf->download('bao-cao-thong-ke-' . date('Y-m-d') . '.pdf');
        } elseif ($type === 'excel') {
            $fileName = 'thong-ke-eduvn-' . date('Y-m-d') . '.csv';

            $topStudents = UserModel::where('role', 'student')
                ->withCount('submissions')
                ->get()
                ->map(function (UserModel $student) {
                    $student->avg_score = $student->submissions()->avg('total_score') ?? 0;
                    return $student;
                })
                ->sortByDesc('avg_score');

            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            return response()->stream(function () use ($topStudents) {
                $file = fopen('php://output', 'w');
                // Add BOM for Excel UTF-8 compatibility
                fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

                fputcsv($file, ['ID', 'Ho Ten', 'Ten Dang Nhap', 'Lop', 'Truong', 'So Bai Nop', 'Diem Trung Binh']);

                foreach ($topStudents as $student) {
                    fputcsv($file, [
                        $student->id,
                        $student->name,
                        $student->username,
                        $student->class,
                        $student->school,
                        $student->submissions_count,
                        number_format($student->avg_score, 2)
                    ]);
                }
                fclose($file);
            }, 200, $headers);
        }

        return redirect()->back()->with('success', 'Chức năng xuất báo cáo ' . $type . ' đang phát triển.');
    }
}
