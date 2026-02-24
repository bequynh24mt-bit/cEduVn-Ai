@extends('teacher.layout')

@section('content')
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-2">Chấm bài</h1>
            <p class="subtitle mb-0">{{ $submission->assignment->title }} - {{ $submission->student->name }}</p>
        </div>
        <a href="javascript:history.back()" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    @php
        $gradingDetails = $submission->grading_details ?? [];
        $questions = \App\Models\AssignmentQuestionModel::where('assignment_id', $submission->assignment_id)
            ->orderBy('question_order', 'asc')->get();

        // Build answers map from grading details
        $answers = [];
        $savedCorrectAnswers = [];
        foreach ($gradingDetails as $detail) {
            $answers[$detail['question_id']] = $detail['student_answer'] ?? null;
            $savedCorrectAnswers[$detail['question_id']] = $detail['correct_answer'] ?? null;
        }

        $isEssayAssignment = $submission->assignment->type === 'essay';
        $totalQuestions = $questions->count();
        $scorePerQuestion = $totalQuestions > 0 ? 10 / $totalQuestions : 0;
    @endphp

    <div class="row g-4">
        {{-- Left Column: Questions --}}
        <div class="col-lg-8">
            @foreach($questions as $index => $question)
                @php
                    $studentAnswer = $answers[$question->id] ?? null;
                    $correctAnswer = $savedCorrectAnswers[$question->id] ?? $question->correct_answer;
                    $isEssay = $isEssayAssignment || ($question->type === 'essay') || empty($question->option_a);
                @endphp

                <div class="grading-card mb-4" data-index="{{ $index }}" data-question-id="{{ $question->id }}">
                    {{-- Question Section --}}
                    <div class="card-section question-section">
                        <div class="section-header">
                            <span class="question-badge">Câu {{ $index + 1 }}</span>
                            <span class="score-badge">{{ number_format($scorePerQuestion, 1) }} điểm</span>
                        </div>
                        <div class="section-content">
                            <p class="question-text mb-0">{!! nl2br(e($question->question_text)) !!}</p>
                        </div>
                    </div>

                    {{-- Student Answer Section --}}
                    <div class="card-section answer-section">
                        <div class="section-header">
                            <i class="bi bi-person-check me-2"></i>Câu trả lời của học sinh
                        </div>
                        <div class="section-content">
                            @if($isEssay)
                                <div class="student-answer">
                                    {!! nl2br(e($studentAnswer ?? '(Không có câu trả lời)')) !!}
                                </div>
                            @else
                                <div class="mc-answer">
                                    <div class="selected-answer mb-3">
                                        <strong>Học sinh chọn:</strong>
                                        <span class="badge bg-primary fs-6 ms-2">{{ $studentAnswer ?? '(Trống)' }}</span>
                                    </div>
                                    <div class="options-grid">
                                        @foreach(['A', 'B', 'C', 'D'] as $opt)
                                            @php
                                                $optionValue = $question->{'option_' . strtolower($opt)};
                                                $isStudentChoice = ($studentAnswer === $opt);
                                                $isCorrectAnswer = ($correctAnswer === $opt);
                                            @endphp
                                            <div
                                                class="option-item {{ $isStudentChoice ? 'student-choice' : '' }} {{ $isCorrectAnswer ? 'correct-answer' : '' }}">
                                                <span class="option-letter">{{ $opt }}</span>
                                                <span class="option-text">{{ $optionValue }}</span>
                                                @if($isStudentChoice)
                                                    <i class="bi bi-person-fill option-icon"></i>
                                                @endif
                                                @if($isCorrectAnswer)
                                                    <i class="bi bi-check-circle-fill option-icon text-success"></i>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Score Input Section --}}
                    <div class="card-section score-section">
                        <div class="section-content d-flex align-items-center justify-content-between">
                            <label class="score-label mb-0">
                                <i class="bi bi-star-fill text-warning me-2"></i>Điểm:
                            </label>
                            @php
                                $savedScore = null;
                                $details = is_string($submission->grading_details) ? json_decode($submission->grading_details, true) : $submission->grading_details;
                                if ($details && is_array($details)) {
                                    foreach ($details as $detail) {
                                        if (($detail['question_id'] ?? null) == $question->id) {
                                            $savedScore = $detail['points_earned'] ?? null;
                                            break;
                                        }
                                    }
                                }
                                $displayScore = !is_null($savedScore) ? $savedScore : (($studentAnswer === $correctAnswer && !$isEssay) ? $scorePerQuestion : 0);
                            @endphp
                            <div class="score-input-wrapper">
                                <input type="number" name="scores[{{ $question->id }}]" class="score-input question-score-input"
                                    min="0" max="{{ $scorePerQuestion }}" step="0.1" value="{{ $displayScore }}"
                                    data-max-score="{{ $scorePerQuestion }}" data-question-id="{{ $question->id }}">
                                <span class="score-max">/ {{ number_format($scorePerQuestion, 1) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Right Column: Summary --}}
        <div class="col-lg-4">
            <div class="summary-card sticky-top" style="top: 100px;">
                <div class="summary-header">
                    <i class="bi bi-clipboard-check me-2"></i>Tổng điểm
                </div>
                <div class="summary-body">
                    <div class="total-score-display">
                        <span id="totalScoreDisplay">{{ number_format($submission->total_score ?? 0, 1) }}</span>
                        <span class="total-max">/ 10</span>
                    </div>
                    <div class="progress mt-3" style="height: 10px;">
                        <div class="progress-bar bg-primary" id="scoreProgress"
                            style="width: {{ ($submission->total_score ?? 0) * 10 }}%"></div>
                    </div>
                    <div class="text-muted small text-center mt-2">
                        <span id="gradedCount">0</span> / {{ $totalQuestions }} câu đã chấm
                    </div>
                </div>

                {{-- Feedback --}}
                <div class="summary-section mt-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-chat-left-text me-2"></i>Nhận xét (Tùy chọn)
                    </label>
                    <textarea name="feedback" id="feedbackInput" class="form-control" rows="4"
                        placeholder="Nhập nhận xét cho học sinh...">{{ $submission->feedback ?? '' }}</textarea>
                </div>

                {{-- Save Button --}}
                <button type="button" id="saveBtn" class="btn btn-primary w-100 mt-4">
                    <i class="bi bi-check-circle me-2"></i>Lưu kết quả
                </button>

                {{-- Status indicator --}}
                <div id="saveStatus" class="text-center mt-2 small"></div>
            </div>
        </div>
    </div>

    <input type="hidden" id="submissionId" value="{{ $submission->id }}">
    <input type="hidden" id="csrfToken" value="{{ csrf_token() }}">
    <input type="hidden" id="saveUrl" value="{{ route('teacher.submissions.update-grade', $submission->id) }}">
@endsection

@section('custom_styles')
    <style>
        .grading-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .card-section {
            border-bottom: 1px solid #e9ecef;
        }

        .card-section:last-child {
            border-bottom: none;
        }

        .section-header {
            background: #f8f9fa;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            color: #495057;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-content {
            padding: 1.25rem;
        }

        .question-badge {
            background: linear-gradient(135deg, #4f46e5, #0a58ca);
            color: white;
            padding: 0.35rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .score-badge {
            background: #e9ecef;
            color: #495057;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .question-text {
            font-size: 1.1rem;
            color: #212529;
            line-height: 1.6;
        }

        .student-answer {
            background: #f8f9fa;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            border-left: 4px solid #4f46e5;
            min-height: 80px;
            white-space: pre-wrap;
            line-height: 1.6;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .option-item {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
        }

        .option-item.student-choice {
            border-color: #4f46e5;
            background: rgba(79, 70, 229, 0.05);
        }

        .option-item.correct-answer {
            border-color: #198754;
            background: rgba(25, 135, 84, 0.05);
        }

        .option-letter {
            width: 28px;
            height: 28px;
            background: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            flex-shrink: 0;
        }

        .option-item.student-choice .option-letter {
            background: #4f46e5;
            color: white;
        }

        .option-item.correct-answer .option-letter {
            background: #198754;
            color: white;
        }

        .option-icon {
            position: absolute;
            right: 0.75rem;
            font-size: 1rem;
        }

        .score-section .section-content {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .score-label {
            font-weight: 600;
            font-size: 1rem;
            color: #212529;
        }

        .score-input-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .score-input {
            width: 80px;
            height: 45px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 700;
            color: #4f46e5;
            transition: all 0.2s;
        }

        .score-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            outline: none;
        }

        .score-input.error {
            border-color: #dc3545;
            animation: shake 0.3s ease-in-out;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        .score-max {
            color: #6c757d;
            font-weight: 600;
        }

        /* Summary Card */
        .summary-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            overflow: hidden;
        }

        .summary-header {
            background: linear-gradient(135deg, #4f46e5, #0a58ca);
            color: white;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .summary-body {
            padding: 1.5rem;
        }

        .summary-section {
            padding: 0 1.5rem 1.5rem;
        }

        .total-score-display {
            text-align: center;
        }

        .total-score-display #totalScoreDisplay {
            font-size: 3rem;
            font-weight: 800;
            color: #4f46e5;
        }

        .total-max {
            font-size: 1.5rem;
            color: #6c757d;
            font-weight: 600;
        }

        #saveBtn {
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
        }

        #saveBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
        }

        #saveBtn.saving {
            background: #6c757d;
            border-color: #6c757d;
        }

        #saveBtn.saved {
            background: #198754;
            border-color: #198754;
        }

        #saveStatus.success {
            color: #198754;
        }

        #saveStatus.error {
            color: #dc3545;
        }
    </style>
@endsection

@section('custom_scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const scoreInputs = document.querySelectorAll('.question-score-input');
            const totalScoreDisplay = document.getElementById('totalScoreDisplay');
            const scoreProgress = document.getElementById('scoreProgress');
            const gradedCount = document.getElementById('gradedCount');
            const saveBtn = document.getElementById('saveBtn');
            const saveStatus = document.getElementById('saveStatus');
            const feedbackInput = document.getElementById('feedbackInput');
            const saveUrl = document.getElementById('saveUrl').value;
            const csrfToken = document.getElementById('csrfToken').value;

            let saveTimeout = null;

            // Calculate total score
            function calculateTotalScore() {
                let total = 0;
                let graded = 0;

                scoreInputs.forEach(input => {
                    const value = parseFloat(input.value) || 0;
                    total += value;
                    if (value > 0) graded++;
                });

                total = Math.min(total, 10);
                totalScoreDisplay.textContent = total.toFixed(1);
                scoreProgress.style.width = (total * 10) + '%';
                gradedCount.textContent = graded;

                return total;
            }

            // Save via AJAX
            function saveGrades() {
                const formData = new FormData();
                formData.append('_token', csrfToken);
                const totalScore = calculateTotalScore();
                formData.append('score', totalScore);
                formData.append('total_score', totalScore);
                formData.append('feedback', feedbackInput.value);

                // Collect individual question scores
                scoreInputs.forEach(input => {
                    formData.append(input.name, input.value);
                });

                // Update button state
                saveBtn.classList.add('saving');
                saveBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang lưu...';
                saveBtn.disabled = true;

                fetch(saveUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                try {
                                    const json = JSON.parse(text);
                                    throw new Error(json.message || 'Lỗi server: ' + response.status);
                                } catch (e) {
                                    if (e.message.startsWith('Lỗi server') || e.message.startsWith('Có lỗi') || e.message.startsWith('Dữ liệu')) throw e;
                                    throw new Error('Lỗi server: ' + response.status);
                                }
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            saveBtn.classList.remove('saving');
                            saveBtn.classList.add('saved');
                            saveBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Đã lưu!';
                            saveStatus.textContent = 'Lưu thành công lúc ' + new Date().toLocaleTimeString('vi-VN');
                            saveStatus.className = 'text-center mt-2 small success';

                            setTimeout(() => {
                                saveBtn.classList.remove('saved');
                                saveBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Lưu kết quả';
                                saveBtn.disabled = false;
                            }, 2000);
                        } else {
                            throw new Error(data.message || 'Không thể lưu kết quả');
                        }
                    })
                    .catch(error => {
                        console.error('Save error:', error);
                        saveBtn.classList.remove('saving');
                        saveBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Lỗi!';
                        saveBtn.classList.add('btn-danger');
                        saveStatus.textContent = error.message || 'Có lỗi xảy ra, vui lòng thử lại';
                        saveStatus.className = 'text-center mt-2 small error';

                        setTimeout(() => {
                            saveBtn.classList.remove('btn-danger');
                            saveBtn.classList.add('btn-primary');
                            saveBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Lưu kết quả';
                            saveBtn.disabled = false;
                        }, 2000);
                    });
            }

            // Score input handlers
            scoreInputs.forEach(input => {
                input.addEventListener('input', function () {
                    const maxScore = parseFloat(this.dataset.maxScore) || 0;
                    let value = parseFloat(this.value) || 0;

                    // Validate max score
                    if (value > maxScore) {
                        this.value = maxScore;
                        this.classList.add('error');
                        setTimeout(() => this.classList.remove('error'), 300);
                    }

                    // Validate min score
                    if (value < 0) {
                        this.value = 0;
                    }

                    // Calculate total only on input change
                    calculateTotalScore();
                });
            });

            // Manual save button
            saveBtn.addEventListener('click', function () {
                saveGrades();
            });

            // Initial calculation
            calculateTotalScore();
        });
    </script>
@endsection