<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssignmentModel;
use App\Models\AssignmentQuestionModel;

class StudentAssignmentController extends Controller
{
    /**
     * Show the assignment for the student to take.
     */
    public function show($id)
    {
        $assignment = AssignmentModel::findOrFail($id);

        // Check if assignment is approved and deadline hasn't passed (optional but good)
        if ($assignment->status != 'approved') {
            return redirect()->route('student.tasks')->with('error', 'Bài tập không khả dụng.');
        }

        // Check max attempts
        $submission = \App\Models\SubmissionModel::where('assignment_id', $id)
            ->where('student_id', session('user_id'))
            ->first();

        if ($assignment->max_attempts > 0 && $submission && $submission->attempt_count >= $assignment->max_attempts) {
            return redirect()->route('student.tasks')->with('error', 'Bạn đã hết lượt làm bài tập này.');
        }

        $questions = AssignmentQuestionModel::where('assignment_id', $id)
            ->orderBy('question_order', 'asc')
            ->get();

        $currentAttempt = ($submission->attempt_count ?? 0) + 1;

        return view('student.assignments.show', compact('assignment', 'questions', 'currentAttempt'));
    }

    /**
     * Handle assignment submission and auto-grading.
     */
    public function submit(Request $request, $id)
    {
        $assignment = AssignmentModel::findOrFail($id);
        $studentId = session('user_id');

        // Check if deadline has passed
        if ($assignment->deadline && now()->greaterThan($assignment->deadline)) {
            return redirect()->route('student.tasks')->with('error', 'Bài tập đã kết thúc. Bạn không thể nộp bài.');
        }

        // Get student answers from request
        $studentAnswers = $request->input('answers', []);

        // Fetch all questions with correct answers
        $questions = AssignmentQuestionModel::where('assignment_id', $id)
            ->orderBy('question_order', 'asc')
            ->get();

        // Check if assignment has essay questions
        $hasEssayQuestions = $questions->contains('type', 'essay');

        // Grade the answers
        // Score per question = Assignment Max Score / total number of questions
        $gradingDetails = [];
        $totalQuestions = $questions->count();
        $assignmentMaxScore = $assignment->max_score ?? 10;
        $scorePerQuestion = $totalQuestions > 0 ? $assignmentMaxScore / $totalQuestions : 0;
        $correctCount = 0;

        foreach ($questions as $question) {
            $questionId = $question->id;
            $studentAnswer = $studentAnswers[$questionId] ?? null;

            // Handle based on question type
            if ($question->type === 'essay') {
                // Essay questions: store text answer, manual grading required
                $gradingDetails[] = [
                    'question_id' => $questionId,
                    'question_text' => $question->question_text,
                    'question_type' => 'essay',
                    'student_answer' => $studentAnswer, // Text answer
                    'correct_answer' => null, // No correct answer for essays
                    'is_correct' => null, // Will be determined by teacher
                    'points_earned' => 0, // Teacher will assign
                    'score_per_question' => $scorePerQuestion,
                ];
            } else {
                // Multiple choice: auto-grade
                $correctAnswer = $question->correct_answer;
                $isCorrect = ($studentAnswer === $correctAnswer);

                if ($isCorrect) {
                    $correctCount++;
                }

                $gradingDetails[] = [
                    'question_id' => $questionId,
                    'question_text' => $question->question_text,
                    'question_type' => 'multiple_choice',
                    'student_answer' => $studentAnswer,
                    'correct_answer' => $correctAnswer,
                    'is_correct' => $isCorrect,
                    'points_earned' => $isCorrect ? $scorePerQuestion : 0,
                    'score_per_question' => $scorePerQuestion,
                ];
            }
        }

        // Calculate final score and status
        $score = 0;
        $status = 'pending';

        // If has essay questions OR grading_type is manual, require teacher grading
        if ($hasEssayQuestions || $assignment->grading_type === 'manual') {
            $status = 'pending';
            $score = 0; // Teacher will assign final score
        } elseif ($assignment->grading_type === 'auto') {
            // Pure multiple choice with auto grading
            $score = $correctCount * $scorePerQuestion;
            $status = 'graded';
        }

        // Use firstOrNew to handle potential race conditions
        $submission = \App\Models\SubmissionModel::firstOrNew([
            'assignment_id' => $id,
            'student_id' => $studentId
        ]);

        if (!$submission->exists) {
            // New submission
            $submission->fill([
                'total_score' => $score,
                'status' => $status,
                'grading_details' => $gradingDetails,
                'submitted_at' => now(),
                'attempt_count' => 1,
            ]);

            try {
                $submission->save();
            } catch (\Illuminate\Database\QueryException $e) {
                // Error 1062: Duplicate entry (Race condition hit)
                if ($e->errorInfo[1] == 1062) {
                    $submission = \App\Models\SubmissionModel::where('assignment_id', $id)
                        ->where('student_id', $studentId)
                        ->firstOrFail();
                    // Fall through to update logic
                } else {
                    throw $e;
                }
            }
        }

        // If it exists (found originally or recovered from race condition), update it
        if ($submission->exists && !$submission->wasRecentlyCreated) {
            $highestScore = max($submission->total_score ?? 0, $score);

            $submission->update([
                'total_score' => $highestScore,
                'status' => $status,
                'grading_details' => $gradingDetails,
                'submitted_at' => now(),
                'attempt_count' => $submission->attempt_count + 1,
            ]);
        }

        // Redirect to result page
        return redirect()->route('student.assignments.result', $submission->id);
    }

    /**
     * Show submission result.
     */
    public function result($submissionId)
    {
        $submission = \App\Models\SubmissionModel::with(['assignment', 'student'])->findOrFail($submissionId);

        // Check that the logged-in student owns this submission
        if ($submission->student_id != session('user_id')) {
            abort(403, 'Bạn không có quyền xem kết quả này.');
        }

        // Fetch questions keyed by ID for efficient lookup in view
        $questions = \App\Models\AssignmentQuestionModel::where('assignment_id', $submission->assignment_id)
            ->get()
            ->keyBy('id');

        return view('student.assignments.result', compact('submission', 'questions'));
    }

    /**
     * Show submission history for an assignment.
     */
    public function history($assignmentId)
    {
        $assignment = AssignmentModel::findOrFail($assignmentId);
        $studentId = session('user_id');

        $submissions = \App\Models\SubmissionModel::where('assignment_id', $assignmentId)
            ->where('student_id', $studentId)
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('student.assignments.history', compact('assignment', 'submissions'));
    }

    /**
     * Record an attempt when student navigates away without submitting.
     */
    public function recordAttempt(Request $request, $id)
    {
        $studentId = session('user_id');
        $assignment = AssignmentModel::findOrFail($id);

        // Use firstOrNew to handle potential race conditions
        $submission = \App\Models\SubmissionModel::firstOrNew([
            'assignment_id' => $id,
            'student_id' => $studentId
        ]);

        if (!$submission->exists) {
            $submission->fill([
                'total_score' => 0,
                'status' => 'abandoned',
                'grading_details' => [],
                'submitted_at' => null,
                'attempt_count' => 1,
            ]);

            try {
                $submission->save();
            } catch (\Illuminate\Database\QueryException $e) {
                if ($e->errorInfo[1] == 1062) {
                    $submission = \App\Models\SubmissionModel::where('assignment_id', $id)
                        ->where('student_id', $studentId)
                        ->firstOrFail();
                } else {
                    throw $e;
                }
            }
        }

        if ($submission->exists && !$submission->wasRecentlyCreated) {
            // Always increment attempt count when leaving
            $submission->increment('attempt_count');

            // Only change status to 'abandoned' if there's no actual submission yet
            if (!$submission->submitted_at) {
                $submission->update(['status' => 'abandoned']);
            }
        }

        return response()->json(['success' => true]);
    }
}
