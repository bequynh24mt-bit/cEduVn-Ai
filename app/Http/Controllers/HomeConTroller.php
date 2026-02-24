<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Services\WeeklyActivityService;
use App\Services\AiSystemPrompt;

class HomeConTroller extends Controller
{
    public function homePage(Request $request)
    {
        return view('home_page');
    }
    public function login(Request $request)
    {
        return view('auth.login');
    }
    public function register(Request $request)
    {
        return view('auth.register');
    }

    public function terms(Request $request)
    {
        return view('auth.terms');
    }
    public function adminDashboard(Request $request)
    {
        $studentCount = UserModel::where('role', 'student')->count();

        // 1. Total Assignments
        $totalAssignments = \App\Models\AssignmentModel::count();

        // 2. Total Submissions (excluding abandoned/draft if necessary, but here we count actual submissions)
        // Adjust filter based on specific requirements (e.g., status != 'abandoned' or submitted_at != null)
        $totalSubmissions = \App\Models\SubmissionModel::whereNotNull('submitted_at')->count();

        // 3. Completion Rate
        // Theoretical max submissions = Total Assignments * Total Students
        // This is an approximation as not all assignments might be for all students, but accurate enough for high-level KPI.
        $totalExpected = $totalAssignments * ($studentCount > 0 ? $studentCount : 1);
        $completionRate = $totalExpected > 0 ? round(($totalSubmissions / $totalExpected) * 100) : 0;

        $weeklyActivity = WeeklyActivityService::getWeeklyActivity();

        return view('admin.dashboard', compact('studentCount', 'weeklyActivity', 'totalAssignments', 'totalSubmissions', 'completionRate'));
    }
    public function teacherDashboard(Request $request)
    {
        $teacherId = session('user_id');
        $teacher = \App\Models\UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login');
        }

        // 1. Số lớp phụ trách (Hardcoded as 1 per user request)
        $classCount = 1;

        // 2. Tổng học sinh (Student class matches teacher class AND School matches)
        $studentCount = 0;
        if ($teacher->class) {
            $studentCount = \App\Models\UserModel::where('role', 'student')
                ->where('class', $teacher->class)
                ->where('school', $teacher->school) // Filter by school
                ->count();
        }

        // 3. Bài tập đã giao tuần này (Mon-Sun) - AssignmentModel already filtered by teacher_id, so it's implicitly school-scoped
        $startOfWeek = \Carbon\Carbon::now()->startOfWeek();
        $endOfWeek = \Carbon\Carbon::now()->endOfWeek();

        $assignmentsThisWeek = \App\Models\AssignmentModel::where('teacher_id', $teacherId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();

        // 4. Bài cần chấm (pending) - assignments are owned by teacher, so submissions are from valid students
        $pendingCount = \App\Models\SubmissionModel::whereHas('assignment', function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })->where('status', 'pending')->count();

        // 5. Bài nộp gần đây (5 bài mới nhất)
        $recentSubmissions = \App\Models\SubmissionModel::with(['student', 'assignment'])
            ->whereHas('assignment', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->orderBy('submitted_at', 'desc')
            ->take(5)
            ->get();

        // 6. Tiến độ lớp học (% hoàn thành)
        // 6. Tiến độ lớp học (% hoàn thành)
        $assignments = \App\Models\AssignmentModel::where('teacher_id', $teacherId)->get();

        // Fetch all students in teacher's school once for efficiency
        $students = \App\Models\UserModel::where('role', 'student')
            ->where('school', $teacher->school)
            ->get();

        $totalExpected = 0;
        foreach ($assignments as $assignment) {
            // Count eligible students matching strictly or by grade
            $count = $students->filter(function ($student) use ($assignment) {
                // If target is all or empty, everyone is eligible
                if (!$assignment->class_target || $assignment->class_target === 'all') {
                    return true;
                }

                // Logic mirrors StudentTasks: strict class match
                if ($student->class === $assignment->class_target) {
                    return true;
                }

                // Check if target is a grade (e.g. "7") and student class starts with it
                // Only if target is numeric to avoid mismatching "7" with "7A" if target was "7A"
                // But StudentTasks logic is: "7" matches "7/1".
                // We use simple checks:
                // 1. Target matches start of class (e.g. Target "7" matches "7/4")
                // 2. We should be careful about "1" matching "10"

                // Parse grade from student class
                preg_match('/^(\d+)/', $student->class, $matches);
                $studentGrade = $matches[1] ?? null;

                // If target is just digits, treat as grade match
                if (ctype_digit((string) $assignment->class_target)) {
                    if ($studentGrade === $assignment->class_target) {
                        return true;
                    }
                }

                return false;
            })->count();

            $totalExpected += $count;
        }

        $totalSubmitted = \App\Models\SubmissionModel::whereHas('assignment', function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })->count();

        $completionRate = $totalExpected > 0 ? round(($totalSubmitted / $totalExpected) * 100) : 0;

        // 7. % đúng trung bình
        $gradedSubmissions = \App\Models\SubmissionModel::whereHas('assignment', function ($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })->where('status', 'graded')->with('assignment')->get();

        $averageScore = 0;
        if ($gradedSubmissions->count() > 0) {
            $totalPercent = 0;
            foreach ($gradedSubmissions as $sub) {
                if ($sub->assignment->max_score > 0) {
                    $totalPercent += ($sub->total_score / $sub->assignment->max_score) * 100;
                }
            }
            $averageScore = round($totalPercent / $gradedSubmissions->count());
        }

        // 8. Top 3 chủ đề (bài tập) học sinh sai nhiều
        $topicStats = [];
        foreach ($gradedSubmissions as $sub) {
            $topic = $sub->assignment->title ?? 'Khác';
            if (!isset($topicStats[$topic])) {
                $topicStats[$topic] = ['total_percent' => 0, 'count' => 0];
            }
            if ($sub->assignment->max_score > 0) {
                $topicStats[$topic]['total_percent'] += ($sub->total_score / $sub->assignment->max_score) * 100;
                $topicStats[$topic]['count']++;
            }
        }

        $weakestSubjects = collect($topicStats)->map(function ($stat, $topic) {
            return [
                'subject' => $topic, // Keep key name 'subject' to avoid view changes
                'avg_percent' => $stat['count'] > 0 ? round($stat['total_percent'] / $stat['count']) : 0
            ];
        })->sortBy('avg_percent')->take(3);

        return view('teacher.dashboard', compact(
            'classCount',
            'studentCount',
            'assignmentsThisWeek',
            'pendingCount',
            'recentSubmissions',
            'completionRate',
            'averageScore',
            'weakestSubjects'
        ));
    }
    public function studentDashboard(Request $request)
    {
        return redirect()->route('student.home');
    }

    public function studentHome(Request $request)
    {
        $studentId = session('user_id');
        $student = \App\Models\UserModel::find($studentId);

        // 1. Quick Stats
        $gradedSubmissions = \App\Models\SubmissionModel::where('student_id', $studentId)
            ->where('status', 'graded')
            ->with('assignment')
            ->get();

        $avgScore = $gradedSubmissions->avg('total_score') ?? 0;
        $completedCount = $gradedSubmissions->count();

        // Calculate correct rate
        $totalMaxScore = $gradedSubmissions->sum(function ($sub) {
            return $sub->assignment->max_score ?? 10;
        });
        $totalEarnedScore = $gradedSubmissions->sum('total_score');
        $correctRate = $totalMaxScore > 0 ? round(($totalEarnedScore / $totalMaxScore) * 100) : 0;

        // 2. Subject Progress
        // Get all assignments available to student (similar logic to studentTasks)
        $userClass = $student ? $student->class : null;
        preg_match('/^(\d+)/', $userClass ?? '', $matches);
        $userGrade = $matches[1] ?? null;

        $assignments = \App\Models\AssignmentModel::where('status', 'approved')
            ->when($userClass, function ($q) use ($userClass, $userGrade) {
                return $q->where(function ($subQ) use ($userClass, $userGrade) {
                    $subQ->where('class_target', 'all')
                        ->orWhereNull('class_target')
                        ->orWhere('class_target', '')
                        ->orWhere('class_target', $userClass)
                        ->orWhere('class_target', $userGrade);
                });
            })
            ->when($student && $student->school, function ($q) use ($student) {
                $q->whereHas('teacher', function ($subQ) use ($student) {
                    $subQ->where('school', $student->school);
                });
            })
            ->with([
                'submissions' => function ($q) use ($studentId) {
                    $q->where('student_id', $studentId)->where('status', 'graded');
                }
            ])
            ->get();

        $standardSubjects = ['Toán Học', 'Ngữ Văn', 'Tiếng Anh', 'Vật Lý', 'Hóa Học', 'Sinh Học', 'Lịch Sử', 'Địa Lý', 'GDCD', 'Tin Học', 'Công Nghệ'];

        // Group assignments by subject
        $groupedAssignments = $assignments->groupBy('subject');

        // Merge standard subjects with any extra subjects found in DB
        $allSubjects = array_unique(array_merge($standardSubjects, $groupedAssignments->keys()->toArray()));
        sort($allSubjects);

        $subjectStats = collect($allSubjects)->mapWithKeys(function ($subject) use ($groupedAssignments) {
            $group = $groupedAssignments->get($subject, collect()); // Get assignments for subject or empty collection

            $totalAssignments = $group->count();
            $gradedCount = $group->filter(function ($a) {
                return $a->submissions->isNotEmpty();
            })->count();

            $totalScore = $group->sum(function ($a) {
                return $a->submissions->first()->total_score ?? 0;
            });

            $avgSubjectScore = $gradedCount > 0 ? ($totalScore / $gradedCount) : 0;

            return [
                $subject => [
                    'count' => $totalAssignments,
                    'avg_score' => round($avgSubjectScore, 1),
                    'graded_count' => $gradedCount
                ]
            ];
        });

        return view('student.home', [
            'activePage' => 'home',
            'avgScore' => round($avgScore, 1),
            'completedCount' => $completedCount,
            'correctRate' => $correctRate,
            'subjectStats' => $subjectStats
        ]);
    }

    public function studentTasks(Request $request)
    {
        // Use session('user_id') as AuthController manages session manually
        $userId = session('user_id');
        $user = $userId ? \App\Models\UserModel::find($userId) : null;
        $userClass = $user ? $user->class : null; // e.g., "7/1", "7A1", "8/2"

        // Extract grade level from user's class (first digit(s) - e.g., "7/1" -> "7", "10A1" -> "10")
        $userGrade = null;
        if ($userClass) {
            preg_match('/^(\d+)/', $userClass, $matches);
            $userGrade = $matches[1] ?? null;
        }

        $query = \App\Models\AssignmentModel::where('status', 'approved')
            ->when($userClass, function ($q) use ($userClass, $userGrade) {
                return $q->where(function ($subQ) use ($userClass, $userGrade) {
                    // Match assignments that:
                    // 1. Target 'all' students
                    // 2. Target student's exact class (e.g., "7/1")
                    // 3. Target student's grade only (e.g., "7")
                    // 4. Have null or empty class_target
                    $subQ->where('class_target', 'all')
                        ->orWhereNull('class_target')
                        ->orWhere('class_target', '')
                        ->orWhere('class_target', $userClass) // Exact class match
                        ->orWhere('class_target', $userGrade); // Grade match
                });
            })
            // Filter by school: Teacher's school must match Student's school
            ->when($user && $user->school, function ($q) use ($user) {
                $q->whereHas('teacher', function ($subQ) use ($user) {
                    $subQ->where('school', $user->school);
                });
            })
            ->with([
                'submissions' => function ($q) use ($userId) {
                    if ($userId) {
                        $q->where('student_id', $userId);
                    }
                },
                'teacher' // Eager load teacher for efficiency
            ]);

        // Get subjects for filter
        $existingSubjects = \App\Models\AssignmentModel::where('status', 'approved')
            ->when($userClass, function ($q) use ($userClass, $userGrade) {
                return $q->where(function ($subQ) use ($userClass, $userGrade) {
                    $subQ->where('class_target', 'all')
                        ->orWhereNull('class_target')
                        ->orWhere('class_target', '')
                        ->orWhere('class_target', $userClass)
                        ->orWhere('class_target', $userGrade);
                });
            })->distinct()->pluck('subject')->toArray();

        // Standard subjects list
        $standardSubjects = ['Toán Học', 'Ngữ Văn', 'Tiếng Anh', 'Vật Lý', 'Hóa Học', 'Sinh Học', 'Lịch Sử', 'Địa Lý', 'GDCD', 'Tin Học', 'Công Nghệ'];

        // Merge and sort
        $subjects = array_unique(array_merge($standardSubjects, $existingSubjects));
        sort($subjects);

        // Apply Subject Filter
        if ($request->filled('subject') && $request->subject !== 'all') {
            $query->where('subject', $request->subject);
        }

        // Apply Status Filter
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status == 'completed' && $user) {
                $query->whereHas('submissions', function ($q) use ($user) {
                    $q->where('student_id', $user->id)
                        ->whereIN('status', ['graded', 'submitted']); // Assuming 'submitted' or 'graded'
                });
            } elseif ($request->status == 'pending') {
                if ($user) {
                    $query->whereDoesntHave('submissions', function ($q) use ($user) {
                        $q->where('student_id', $user->id);
                    });
                }
            }
        }

        $assignments = $query->orderBy('deadline', 'asc')->get();

        // Add status flags and sort by: 1) Not submitted (active), 2) Submitted, 3) Ended (not submitted)
        $now = now();
        $assignments = $assignments->map(function ($assignment) use ($userId, $now) {
            // Check if ended (deadline passed)
            $assignment->isEnded = $assignment->deadline && $now->greaterThan($assignment->deadline);

            // Check if submitted
            $assignment->hasSubmitted = $assignment->submissions->count() > 0;

            // Assign sort priority:
            // 0 = not submitted & still active (can still take exam)
            // 1 = already submitted (regardless of deadline)
            // 2 = ended AND not submitted
            if ($assignment->hasSubmitted) {
                $assignment->sortPriority = 1;
            } elseif ($assignment->isEnded) {
                $assignment->sortPriority = 2;
            } else {
                $assignment->sortPriority = 0;
            }

            return $assignment;
        })->sortBy('sortPriority')->values();

        return view('student.tasks', ['activePage' => 'tasks', 'assignments' => $assignments, 'subjects' => $subjects]);
    }

    public function studentAchievements(Request $request)
    {
        $studentId = session('user_id');
        $student = \App\Models\UserModel::find($studentId);

        // 1. Average Score (from graded submissions)
        $avgScore = \App\Models\SubmissionModel::where('student_id', $studentId)
            ->where('status', 'graded')
            ->avg('total_score') ?? 0;

        // 2. Completed Assignments count
        $completedCount = \App\Models\SubmissionModel::where('student_id', $studentId)
            ->where('status', 'graded')
            ->count();

        // 3. Streak (from user model or session)
        $streak = $student->streak ?? session('streak', 0);

        // 4. Assignment History (last 10 graded submissions)
        $history = \App\Models\SubmissionModel::with('assignment')
            ->where('student_id', $studentId)
            ->where('status', 'graded')
            ->orderBy('submitted_at', 'desc')
            ->take(10)
            ->get();

        return view('student.achievements', [
            'activePage' => 'achievements',
            'avgScore' => round($avgScore, 1),
            'completedCount' => $completedCount,
            'streak' => $streak,
            'history' => $history
        ]);
    }

    public function studentCourses(Request $request)
    {
        return view('student.courses', ['activePage' => 'courses']);
    }

    // ============================================
    // AI CHAT — Shared across all roles
    // ============================================

    public function aiPage(Request $request)
    {
        $userId = session('user_id');
        $role = session('user_role', 'student');

        $conversations = \App\Models\AiConversationModel::where('user_id', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();

        $viewMap = [
            'teacher' => 'teacher.ai',
            'admin' => 'admin.ai',
            'student' => 'student.ai',
        ];

        return view($viewMap[$role] ?? 'student.ai', [
            'activePage' => 'ai',
            'conversations' => $conversations
        ]);
    }

    public function aiLoad(Request $request, $id)
    {
        $userId = session('user_id');
        $conversation = \App\Models\AiConversationModel::where('id', $id)
            ->where('user_id', $userId)
            ->with([
                'messages' => function ($q) {
                    $q->orderBy('created_at', 'asc');
                }
            ])
            ->first();

        if (!$conversation) {
            return response()->json(['status' => 'error', 'message' => 'Conversation not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'conversation' => $conversation
        ]);
    }

    public function aiRename(Request $request, $id)
    {
        $request->validate(['title' => 'required|string|max:255']);
        $userId = session('user_id');

        $conversation = \App\Models\AiConversationModel::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$conversation) {
            return response()->json(['status' => 'error', 'message' => 'Conversation not found'], 404);
        }

        $conversation->update(['title' => $request->title]);

        return response()->json(['status' => 'success', 'message' => 'Renamed successfully']);
    }

    public function aiDelete(Request $request, $id)
    {
        $userId = session('user_id');

        $conversation = \App\Models\AiConversationModel::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$conversation) {
            return response()->json(['status' => 'error', 'message' => 'Conversation not found'], 404);
        }

        $conversation->delete();

        return response()->json(['status' => 'success', 'message' => 'Deleted successfully']);
    }

    public function aiAsk(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
            'conversation_id' => 'nullable|integer'
        ]);

        $message = $request->input('message');
        $conversationId = $request->input('conversation_id');
        $userId = session('user_id');
        $role = session('user_role', 'student');
        $userName = session('user_name', '');
        $driver = env('AI_DRIVER', 'groq');

        // 1. Get or Create Conversation
        if ($conversationId) {
            $conversation = \App\Models\AiConversationModel::where('id', $conversationId)
                ->where('user_id', $userId)
                ->first();
            if (!$conversation) {
                $conversation = \App\Models\AiConversationModel::create([
                    'user_id' => $userId,
                    'title' => mb_substr($message, 0, 30) . '...'
                ]);
            }
        } else {
            $conversation = \App\Models\AiConversationModel::create([
                'user_id' => $userId,
                'title' => mb_substr($message, 0, 30) . '...'
            ]);
        }

        // 2. Save User Message
        \App\Models\AiMessageModel::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $message
        ]);

        $conversation->touch();

        try {
            $aiResponseText = '';

            $history = \App\Models\AiMessageModel::where('conversation_id', $conversation->id)
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->reverse();

            // Role-aware system prompt
            $systemPrompt = AiSystemPrompt::generate($role, $userName);
            $messages = [['role' => 'system', 'content' => $systemPrompt]];

            foreach ($history as $msg) {
                $messages[] = ['role' => $msg->role, 'content' => $msg->content];
            }

            switch ($driver) {
                case 'ollama':
                    $aiResponseText = $this->callOllamaWithContext($messages);
                    break;
                case 'groq':
                default:
                    $aiResponseText = $this->callGroqWithContext($messages);
            }

            // 3. Save AI Response
            \App\Models\AiMessageModel::create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $aiResponseText
            ]);

            return response()->json([
                'status' => 'success',
                'response' => $aiResponseText,
                'conversation_id' => $conversation->id,
                'title' => $conversation->title
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("AI Driver Error [{$driver}]: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'response' => 'Hệ thống đang bảo trì hoặc gặp sự cố. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    // Legacy aliases for backward compatibility with student routes
    public function studentAi(Request $request)
    {
        return $this->aiPage($request);
    }
    public function studentAiLoad(Request $request, $id)
    {
        return $this->aiLoad($request, $id);
    }
    public function studentAiRename(Request $request, $id)
    {
        return $this->aiRename($request, $id);
    }
    public function studentAiDelete(Request $request, $id)
    {
        return $this->aiDelete($request, $id);
    }
    public function studentAiAsk(Request $request)
    {
        return $this->aiAsk($request);
    }


    private function callGroqWithContext($messages)
    {
        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) {
            throw new \Exception('Chưa cấu hình API Key cho Groq.');
        }

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => 'Bearer ' . trim($apiKey),
            'Content-Type' => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => $messages,
                    'temperature' => 0.7
                ]);

        if ($response->successful()) {
            return $response->json()['choices'][0]['message']['content'] ?? 'Lỗi phản hồi.';
        }

        throw new \Exception('Lỗi kết nối Groq (' . $response->status() . '): ' . $response->body());
    }

    private function callOllamaWithContext($messages)
    {
        $host = env('OLLAMA_HOST', 'http://127.0.0.1:11434');
        $model = env('OLLAMA_MODEL', 'llama3');

        $response = \Illuminate\Support\Facades\Http::timeout(60)->post("$host/api/chat", [
            'model' => $model,
            'messages' => $messages,
            'stream' => false
        ]);

        if ($response->successful()) {
            return $response->json()['message']['content'] ?? 'Lỗi phản hồi.';
        }

        throw new \Exception('Lỗi kết nối Ollama: ' . $response->status());
    }
}
