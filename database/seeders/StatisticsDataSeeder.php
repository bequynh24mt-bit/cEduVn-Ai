<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\UserModel;
use App\Models\AssignmentModel;
use App\Models\SubmissionModel;

class StatisticsDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure we have teachers and students
        $teachers = UserModel::where('role', 'teacher')->get();
        if ($teachers->isEmpty()) {
            $this->command->info('No teachers found. Please create some users first.');
            return;
        }
        $students = UserModel::where('role', 'student')->get();
        if ($students->isEmpty()) {
            $this->command->info('No students found. Please create some users first.');
            return;
        }

        // 2. Create Assignments with diverse subjects
        $subjects = ['Toán', 'Ngữ Văn', 'Tiếng Anh', 'Vật Lý', 'Hóa Học', 'Sinh Học', 'Lịch Sử', 'Địa Lý'];
        $assignmentIds = [];

        foreach ($subjects as $index => $subject) {
            // Create 3 assignments per subject
            for ($i = 0; $i < 3; $i++) {
                $teacher = $teachers->random();
                $assignmentId = DB::table('assignments')->insertGetId([
                    'teacher_id' => $teacher->id,
                    'title' => "Bài tập $subject nghỉ hè - Số " . ($i + 1),
                    'subject' => $subject,
                    'class_target' => '10A1', // Example
                    'grade_level' => 10,
                    'description' => "Mô tả bài tập $subject...",
                    'deadline' => Carbon::now()->addDays(rand(1, 30)),
                    'duration_minutes' => 45,
                    'max_attempts' => 1,
                    'max_score' => 10,
                    'created_at' => Carbon::now()->subDays(rand(1, 60)),
                    'status' => 'published',
                    'type' => 'essay'
                ]);
                $assignmentIds[] = $assignmentId;
            }
        }

        // 3. Create Submissions (Last 30 days focus)
        $count = 0;
        foreach ($assignmentIds as $assignmentId) {
            // Take random 3-10 students per assignment
            $randomStudents = $students->random(min($students->count(), rand(3, 10)));

            foreach ($randomStudents as $student) {
                // Random submission time in last 40 days (some outside 30 days window)
                $daysAgo = rand(0, 40);

                // Random hour for Heatmap (mostly evening 18-22, some morning 7-11)
                $hour = rand(0, 10) > 7 ? rand(7, 11) : rand(18, 23);
                $submittedAt = Carbon::now()->subDays($daysAgo)->setHour($hour)->setMinute(rand(0, 59));

                DB::table('submissions')->insert([
                    'assignment_id' => $assignmentId,
                    'student_id' => $student->id,
                    'total_score' => rand(50, 100) / 10, // 5.0 to 10.0
                    'submitted_at' => $submittedAt,
                    'status' => 'graded',
                    'attempt_count' => 1
                ]);
                $count++;
            }
        }

        $this->command->info("Seeded 24 assignments and $count submissions.");
    }
}
