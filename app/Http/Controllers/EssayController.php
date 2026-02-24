<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssignmentModel;
use App\Models\AssignmentQuestionModel;
use App\Models\SubmissionModel;
use Illuminate\Support\Facades\Auth;

class EssayController extends Controller
{
    /**
     * Show essay question creation form.
     */
    public function createQuestions(Request $request, $id)
    {
        $assignment = AssignmentModel::findOrFail($id);

        // Verify ownership
        if ($assignment->teacher_id != session('user_id')) {
            abort(403);
        }

        $questionCount = $request->query('count', 1);

        return view('teacher.assignments.essay-questions', [
            'assignmentId' => $id,
            'questionCount' => $questionCount,
            'assignment' => $assignment
        ]);
    }

    /**
     * Store essay questions.
     */
    public function storeQuestions(Request $request, $id)
    {
        $assignment = AssignmentModel::findOrFail($id);

        // Verify ownership
        if ($assignment->teacher_id != session('user_id')) {
            abort(403);
        }

        $request->validate([
            'questions' => 'required|array',
            'questions.*.text' => 'required|string',
            'questions.*.max_score' => 'required|numeric|min:0',
        ]);

        // Clear old questions if any
        AssignmentQuestionModel::where('assignment_id', $id)->delete();

        foreach ($request->questions as $index => $q) {
            AssignmentQuestionModel::create([
                'assignment_id' => $id,
                'question_text' => $q['text'],
                'type' => 'essay',
                'score' => $q['max_score'],
                'question_order' => $index,
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null
            ]);
        }

        // Update assignment grading type to manual
        $assignment->update(['grading_type' => 'manual']);

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Bài tập tự luận và câu hỏi đã được tạo thành công, đang chờ duyệt.');
    }

    /**
     * Show essay grading interface.
     */
    public function gradeSubmission($submissionId)
    {
        $submission = SubmissionModel::with(['assignment', 'student'])->findOrFail($submissionId);

        // Get questions
        $questions = AssignmentQuestionModel::where('assignment_id', $submission->assignment_id)
            ->orderBy('question_order')
            ->get();

        return view('teacher.assignments.grade-essay', [
            'submission' => $submission,
            'assignment' => $submission->assignment,
            'student' => $submission->student,
            'questions' => $questions
        ]);
    }

    /**
     * Save essay grades via AJAX.
     */
    public function saveGrade(Request $request, $submissionId)
    {
        try {
            $request->validate([
                'scores' => 'required|array',
                'scores.*' => 'required|numeric|min:0',
                'feedback' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ.',
                'errors' => $e->errors()
            ], 422);
        }

        try {
            $submission = SubmissionModel::findOrFail($submissionId);

            // Get grading details - handle both array and JSON string
            $gradingDetails = $submission->grading_details;
            if (is_string($gradingDetails)) {
                $gradingDetails = json_decode($gradingDetails, true) ?? [];
            } elseif (!is_array($gradingDetails)) {
                $gradingDetails = [];
            }

            $scores = $request->input('scores');
            $totalScore = 0;

            // Update each question's score
            foreach ($gradingDetails as $index => &$detail) {
                if (isset($scores[$index])) {
                    $score = floatval($scores[$index]);
                    $detail['points_earned'] = $score;
                    $totalScore += $score;
                }
            }

            // Cap total at 10
            $totalScore = min($totalScore, 10);

            $submission->update([
                'total_score' => $totalScore,
                'feedback' => $request->feedback,
                'status' => 'graded',
                'grading_details' => $gradingDetails
            ]);

            // Always return JSON for this endpoint
            return response()->json([
                'success' => true,
                'total_score' => $totalScore,
                'message' => 'Đã lưu điểm thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
}
