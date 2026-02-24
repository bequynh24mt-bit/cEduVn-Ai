<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssignmentModel;
use App\Models\UserModel;
use Illuminate\Support\Facades\Auth;

class TeacherAssignmentController extends Controller
{
    public function submissionsIndex(Request $request)
    {
        $teacherId = session('user_id');
        $status = $request->input('status', 'all'); // Default to all
        $search = $request->input('search');

        $assignmentIds = AssignmentModel::where('teacher_id', $teacherId)->pluck('id');

        $query = \App\Models\SubmissionModel::whereIn('assignment_id', $assignmentIds)
            ->with(['student', 'assignment']);

        if ($status == 'pending') {
            $query->where('status', 'pending');
        } elseif ($status == 'graded') {
            $query->where('status', 'graded');
        }

        if ($search) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('assignment', function ($q) use ($search, $assignmentIds) {
                $q->whereIn('id', $assignmentIds)
                    ->where('title', 'like', "%{$search}%");
            });
        }

        $submissions = $query->orderBy('submitted_at', 'desc')->paginate(15);

        return view('teacher.submissions.index', compact('submissions', 'status', 'search'));
    }

    /**
     * Show list of teacher's assignments.
     */
    public function index()
    {
        // Assuming there is a way to get logged in teacher. 
        // If not using Laravel Auth default, I might need to adjust.
        // For now, I'll assume Auth::id() or check session if the auth system is custom.
        // Based on routes, it seems to use simple auth or custom.
        // I'll check how AuthController works later if this fails, but strict standard is Auth user.

        // However, checking AdminController, it doesn't seem to use Auth facade explicitly but `terms` etc are public.
        // `adminDashboard` doesn't check auth in the controller, it might be in middleware.
        // But for `teacher_id`, I need the current user.

        // I will assume standard Guard or I'll look at the Login flow. 
        // For now:
        // Use session('user_id') as established in store method
        $teacherId = session('user_id');

        $status = request('status', 'all');
        $query = AssignmentModel::where('teacher_id', $teacherId);

        if ($status != 'all' && in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $status);
        }

        $assignments = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('teacher.assignments.index', compact('assignments', 'status'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('teacher.assignments.create');
    }

    /**
     * Store new assignment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:50',
            'class_target' => 'required|in:all,6,7,8,9',
            'specific_class' => 'nullable|string|max:20',
            'grade_level' => 'nullable|integer',
            'type' => 'required|in:quiz,essay,short_answer',
            'max_score' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'description' => 'nullable|string',
            'question_count' => 'required|integer|min:1|max:50',
            'grading_type' => 'required|in:teacher,auto',
            'max_attempts' => 'nullable|integer|min:0',
        ]);

        // Determine final class target:
        // - If specific_class is provided, use it (exact match like "7/4")
        // - Otherwise use the grade selection (all, 6, 7, 8, 9)
        $finalClassTarget = $request->class_target;
        if (!empty($request->specific_class)) {
            $finalClassTarget = trim($request->specific_class);
        }

        $assignment = AssignmentModel::create([
            'teacher_id' => session('user_id'),
            'title' => $request->title,
            'subject' => $request->subject,
            'grade_level' => $request->grade_level,
            'class_target' => $finalClassTarget,
            'description' => $request->description,
            'type' => $request->type,
            'grading_type' => $request->grading_type ?? 'teacher',
            'max_score' => $request->max_score,
            'deadline' => $request->deadline,
            'duration_minutes' => $request->duration_minutes,
            'max_attempts' => $request->max_attempts ?? 0,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        if ($assignment->type === 'essay') {
            return redirect()->route('teacher.assignments.essay-questions', ['id' => $assignment->id, 'count' => $request->question_count])
                ->with('success', 'Thông tin chung đã lưu. Vui lòng nhập nội dung câu hỏi tự luận.');
        }

        return redirect()->route('teacher.assignments.questions', ['id' => $assignment->id, 'count' => $request->question_count])
            ->with('success', 'Thông tin chung đã lưu. Vui lòng nhập nội dung câu hỏi.');
    }

    /**
     * Show the form for editing an assignment.
     */
    public function edit($id)
    {
        $teacherId = session('user_id');
        $assignment = AssignmentModel::where('id', $id)
            ->where('teacher_id', $teacherId)
            ->first();

        if (!$assignment) {
            return redirect()->route('teacher.assignments.index')
                ->with('error', 'Không tìm thấy bài tập hoặc bạn không có quyền chỉnh sửa.');
        }

        return view('teacher.assignments.edit', [
            'activePage' => 'assignments',
            'assignment' => $assignment
        ]);
    }

    /**
     * Update the specified assignment in storage.
     */
    public function update(Request $request, $id)
    {
        $teacherId = session('user_id');
        $assignment = AssignmentModel::where('id', $id)
            ->where('teacher_id', $teacherId)
            ->first();

        if (!$assignment) {
            return redirect()->route('teacher.assignments.index')
                ->with('error', 'Không tìm thấy bài tập hoặc bạn không có quyền chỉnh sửa.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:50',
            'class_target' => 'required|in:all,6,7,8,9',
            'specific_class' => 'nullable|string|max:20',
            'max_score' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
            'duration_minutes' => 'required|integer|min:5|max:180',
            'max_attempts' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Determine final class target
        $finalClassTarget = $request->class_target;
        if (!empty($request->specific_class)) {
            $finalClassTarget = trim($request->specific_class);
        }

        $assignment->update([
            'title' => $request->title,
            'subject' => $request->subject,
            'class_target' => $finalClassTarget,
            'description' => $request->description,
            'max_score' => $request->max_score,
            'max_attempts' => $request->max_attempts ?? 0,
            'deadline' => $request->deadline,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('teacher.assignments.edit-questions', $id)
            ->with('success', 'Thông tin bài tập đã cập nhật. Vui lòng kiểm tra và cập nhật câu hỏi để gửi duyệt.');
    }

    /**
     * Show form to edit existing questions.
     */
    public function editQuestions($id)
    {
        $teacherId = session('user_id');
        $assignment = AssignmentModel::where('id', $id)
            ->where('teacher_id', $teacherId)
            ->first();

        if (!$assignment) {
            return redirect()->route('teacher.assignments.index')
                ->with('error', 'Không tìm thấy bài tập hoặc bạn không có quyền chỉnh sửa.');
        }

        // Get existing questions
        $questions = \App\Models\AssignmentQuestionModel::where('assignment_id', $id)
            ->orderBy('question_order', 'asc')
            ->get();

        return view('teacher.assignments.edit-questions', [
            'activePage' => 'assignments',
            'assignment' => $assignment,
            'questions' => $questions
        ]);
    }

    /**
     * Update existing questions.
     */
    public function updateQuestions(Request $request, $id)
    {
        $teacherId = session('user_id');
        $assignment = AssignmentModel::where('id', $id)
            ->where('teacher_id', $teacherId)
            ->first();

        if (!$assignment) {
            return redirect()->route('teacher.assignments.index')
                ->with('error', 'Không tìm thấy bài tập hoặc bạn không có quyền chỉnh sửa.');
        }

        $questionsData = $request->input('questions', []);

        foreach ($questionsData as $questionId => $data) {
            $question = \App\Models\AssignmentQuestionModel::where('id', $questionId)
                ->where('assignment_id', $id)
                ->first();

            if ($question) {
                $question->update([
                    'question_text' => $data['text'],
                    'option_a' => $data['options']['A'],
                    'option_b' => $data['options']['B'],
                    'option_c' => $data['options']['C'],
                    'option_d' => $data['options']['D'],
                    'correct_answer' => $data['correct'],
                ]);
            }
        }

        // Set status to pending for admin approval
        $assignment->update(['status' => 'pending']);

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Đã cập nhật câu hỏi và gửi duyệt. Bài tập sẽ bị ẩn với học sinh cho đến khi Admin duyệt lại.');
    }

    public function questions(Request $request, $id)
    {
        $assignment = AssignmentModel::findOrFail($id);

        // Redirect to essay interface if type is essay
        if ($assignment->type === 'essay') {
            return redirect()->route('teacher.assignments.essay-questions', ['id' => $id, 'count' => $request->query('count', 10)]);
        }

        // Security check: ensure current teacher owns this assignment
        // if ($assignment->teacher_id != session('user_id')) abort(403);

        $questionCount = $request->query('count', 10);

        return view('teacher.assignments.questions', [
            'assignmentId' => $id,
            'questionCount' => $questionCount
        ]);
    }

    public function storeQuestions(Request $request, $id)
    {
        // Basic validation for all question types
        $request->validate([
            'questions' => 'required|array',
            'questions.*.text' => 'required|string',
            'questions.*.type' => 'required|in:multiple_choice,essay',
        ]);

        // Validate per question type
        foreach ($request->questions as $index => $question) {
            if ($question['type'] === 'multiple_choice') {
                $validator = \Illuminate\Support\Facades\Validator::make($question, [
                    'options.A' => 'required|string',
                    'options.B' => 'required|string',
                    'options.C' => 'required|string',
                    'options.D' => 'required|string',
                    'correct' => 'required|in:A,B,C,D',
                ]);

                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }
            }
        }

        // Clear old questions if any
        \App\Models\AssignmentQuestionModel::where('assignment_id', $id)->delete();

        foreach ($request->questions as $index => $q) {
            $data = [
                'assignment_id' => $id,
                'question_text' => $q['text'],
                'type' => $q['type'],
                'score' => 1, // Default score per question
                'question_order' => $index
            ];

            // Only add options for multiple choice
            if ($q['type'] === 'multiple_choice') {
                $data['option_a'] = $q['options']['A'];
                $data['option_b'] = $q['options']['B'];
                $data['option_c'] = $q['options']['C'];
                $data['option_d'] = $q['options']['D'];
                $data['correct_answer'] = $q['correct'];
            } else {
                // Essay questions don't have options
                $data['option_a'] = null;
                $data['option_b'] = null;
                $data['option_c'] = null;
                $data['option_d'] = null;
                $data['correct_answer'] = null;
            }

            \App\Models\AssignmentQuestionModel::create($data);
        }

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Bài tập và câu hỏi đã được tạo thành công, đang chờ duyệt.');
    }
    /**
     * Show assignment details.
     */
    public function show($id)
    {
        $assignment = AssignmentModel::findOrFail($id);

        // Fetch questions
        $questions = \App\Models\AssignmentQuestionModel::where('assignment_id', $id)
            ->orderBy('question_order', 'asc')
            ->get();

        // Fetch submissions
        $submissions = \App\Models\SubmissionModel::where('assignment_id', $id)
            ->with('student')
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('teacher.assignments.show', compact('assignment', 'questions', 'submissions'));
    }

    public function gradeView($id)
    {
        $submission = \App\Models\SubmissionModel::with(['assignment', 'student'])->findOrFail($id);

        // Get assignment questions and key by ID for easy lookup
        $questions = \App\Models\AssignmentQuestionModel::where('assignment_id', $submission->assignment_id)
            ->get()
            ->keyBy('id');

        // Update grading details with fresh question scores from database
        // This fixes the issue where old/incorrect scores might be stored in the JSON
        $gradingDetails = $submission->grading_details;
        if (is_string($gradingDetails)) {
            $gradingDetails = json_decode($gradingDetails, true);
        }

        if (is_array($gradingDetails)) {
            $totalQuestions = $questions->count();
            $assignmentMaxScore = $submission->assignment->max_score ?? 10;
            $defaultWeight = $totalQuestions > 0 ? $assignmentMaxScore / $totalQuestions : 1;

            foreach ($gradingDetails as &$detail) {
                if (isset($detail['question_id']) && isset($questions[$detail['question_id']])) {
                    $dbScore = floatval($questions[$detail['question_id']]->score);
                    // Use database score if it's explicitly set (not 1.0 default) OR if no score_per_question exists
                    // Otherwise keep the score_per_question that was calculated during submission
                    if ($dbScore != 1.0 || !isset($detail['score_per_question'])) {
                        $detail['score_per_question'] = $dbScore;
                    }
                }
            }
            // Assign back to submission object (in-memory update for view rendering)
            $submission->grading_details = $gradingDetails;
        }

        $hasEssayQuestions = $questions->contains('type', 'essay');

        // Route to appropriate grading view
        if ($hasEssayQuestions) {
            return view('teacher.assignments.grade-essay', [
                'submission' => $submission,
                'assignment' => $submission->assignment,
                'student' => $submission->student
            ]);
        }

        return view('teacher.assignments.grade', compact('submission'));
    }

    public function updateGrade(Request $request, $id)
    {
        try {
            $submission = \App\Models\SubmissionModel::findOrFail($id);

            // Check if this is essay grading (has scores array) or multiple choice grading
            if ($request->has('scores')) {
                $request->validate([
                    'scores' => 'required|array',
                    'scores.*' => 'required|numeric|min:0',
                    'feedback' => 'nullable|string',
                ]);

                // Update grading details with teacher-assigned scores
                $gradingDetails = $submission->grading_details;
                if (is_string($gradingDetails)) {
                    $gradingDetails = json_decode($gradingDetails, true);
                }

                $scores = $request->input('scores');

                // Match scores by question_id (form sends scores[question_id])
                foreach ($gradingDetails as $index => &$detail) {
                    $questionId = $detail['question_id'] ?? null;
                    if ($questionId && isset($scores[$questionId])) {
                        $detail['points_earned'] = floatval($scores[$questionId]);

                        // For essay questions, mark as graded
                        if (($detail['question_type'] ?? 'multiple_choice') === 'essay') {
                            $detail['is_correct'] = floatval($scores[$questionId]) > 0;
                        }
                    }
                }
                unset($detail);

                $submission->update([
                    'total_score' => $request->total_score ?? $request->score,
                    'feedback' => $request->feedback,
                    'status' => 'graded',
                    'grading_details' => $gradingDetails
                ]);

                return response()->json(['success' => true]);
            }

            // Original multiple choice grading logic
            $request->validate([
                'score' => 'required|numeric|min:0',
                'feedback' => 'nullable|string',
            ]);

            if ($request->score > $submission->assignment->max_score) {
                return response()->json([
                    'success' => false,
                    'message' => 'Điểm số không được vượt quá điểm tối đa (' . $submission->assignment->max_score . ')'
                ], 422);
            }

            // Update grading details based on teacher's selected keys
            $gradingDetails = $submission->grading_details ?? [];
            $newGradingDetails = [];

            // Re-construct grading details with updated correct/incorrect status
            foreach ($gradingDetails as $detail) {
                $questionId = $detail['question_id'];
                $studentAnswer = $detail['student_answer'];

                // Check if teacher provided a new correct key for this question
                $inputKey = 'correct_key_' . $questionId;
                $newCorrectAnswer = $request->input($inputKey, $detail['correct_answer']);

                // Determine if correct based on new key (or old one if unchanged)
                $isCorrect = ($studentAnswer === $newCorrectAnswer);

                $newGradingDetails[] = [
                    'question_id' => $questionId,
                    'student_answer' => $studentAnswer,
                    'correct_answer' => $newCorrectAnswer,
                    'is_correct' => $isCorrect
                ];
            }

            $submission->update([
                'total_score' => $request->score,
                'feedback' => $request->feedback,
                'status' => 'graded',
                'grading_details' => $newGradingDetails
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an assignment and all related data.
     */
    public function destroy($id)
    {
        $teacherId = session('user_id');

        // Find assignment owned by this teacher
        $assignment = AssignmentModel::where('id', $id)
            ->where('teacher_id', $teacherId)
            ->first();

        if (!$assignment) {
            return redirect()->route('teacher.assignments.index')
                ->with('error', 'Không tìm thấy bài tập hoặc bạn không có quyền xóa.');
        }

        // Delete related questions
        \App\Models\AssignmentQuestionModel::where('assignment_id', $id)->delete();

        // Delete related submissions
        \App\Models\SubmissionModel::where('assignment_id', $id)->delete();

        // Delete assignment
        $assignment->delete();

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Đã xóa bài tập "' . $assignment->title . '" thành công.');
    }

    /**
     * Display dedicated scoring page (pending submissions only).
     */
    public function scoringIndex(Request $request)
    {
        $teacherId = session('user_id');

        // Get assignments created by this teacher
        $assignmentIds = AssignmentModel::where('teacher_id', $teacherId)->pluck('id');

        // Get pending submissions only
        $submissions = \App\Models\SubmissionModel::whereIn('assignment_id', $assignmentIds)
            ->where('status', 'pending')
            ->with(['assignment', 'student'])
            ->orderBy('submitted_at', 'desc')
            ->paginate(15);

        // Search functionality
        $search = $request->input('search', '');
        if ($search) {
            $submissions = \App\Models\SubmissionModel::whereIn('assignment_id', $assignmentIds)
                ->where('status', 'pending')
                ->whereHas('student', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('assignment', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                })
                ->with(['assignment', 'student'])
                ->orderBy('submitted_at', 'desc')
                ->paginate(15);
        }

        return view('teacher.scoring.index', compact('submissions', 'search'));
    }
}
