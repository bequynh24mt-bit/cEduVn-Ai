<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả bài thi - {{ $submission->assignment->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --success-color: #198754;
            --danger-color: #dc3545;
            --bg-color: #f8f9fa;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #212529;
        }

        /* Header Bar */
        .exam-header {
            background: white;
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-info-item {
            font-weight: 500;
            color: #495057;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .header-info-item i {
            color: var(--primary-color);
        }

        .exam-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
            font-size: 1.25rem;
        }

        /* Layout */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Question Column (Left) */
        .question-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e9ecef;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            scroll-margin-top: 100px;
        }

        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .question-number {
            font-weight: 700;
            color: var(--primary-color);
        }

        .score-badge {
            background-color: #d1e7dd;
            color: var(--success-color);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .score-badge.zero {
            background-color: #f8d7da;
            color: var(--danger-color);
        }

        /* Essay Answer */
        .essay-answer {
            background: #f8f9fa;
            border-left: 4px solid var(--primary-color);
            padding: 1rem 1.25rem;
            border-radius: 0 8px 8px 0;
            white-space: pre-wrap;
            line-height: 1.6;
            color: #333;
        }

        .essay-no-answer {
            color: #999;
            font-style: italic;
        }

        .option-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.75rem;
            padding: 0.5rem;
            border-radius: 6px;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        /* Radio Button Styling */
        .form-check-input {
            margin-top: 0.3rem;
            margin-right: 0.75rem;
            cursor: default;
        }
        
        /* Selected Answer Style */
        .option-item.selected {
             background-color: #cfe2ff; /* Light Blue */
             border-color: #b6d4fe;
        }
        
        .option-item.selected .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        /* Correct Answer Style (Override selected if needed or additive) */
        .option-item.correct {
            /* background-color: #d1e7dd;  Light Green */
            /* border-color: #badbcc; */
            color: var(--success-color);
            font-weight: 600;
        }

        .option-item.correct .form-check-label::after {
            content: "✓";
            margin-left: 8px;
            color: var(--success-color);
            font-weight: bold;
        }

        /* Sidebar (Right) */
        .sidebar-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid #e9ecef;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 100px; /* Adjust based on header height */
        }

        .student-info {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .student-avatar {
            width: 64px;
            height: 64px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: #6c757d;
        }

        .score-large {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--success-color);
            line-height: 1;
        }

        .score-total {
            font-size: 1.1rem;
            color: #6c757d;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #495057;
        }

        /* Question Grid */
        .question-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .grid-item {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            color: white;
            text-decoration: none;
            transition: transform 0.2s;
        }

        .grid-item:hover {
            transform: scale(1.05);
            color: white;
        }

        .grid-item.correct {
            background-color: var(--success-color);
        }

        .grid-item.incorrect {
            background-color: var(--danger-color);
        }
        
        .grid-item.pending {
            background-color: #ffc107;
            color: #000;
        }

        .grid-item.skipped {
            background-color: #6c757d;
        }
    </style>
</head>

<body>

    <!-- Top Header -->
    <div class="exam-header">
        <div class="container main-container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h1 class="exam-title">{{ $submission->assignment->title }}</h1>
                </div>
                <div class="col-md-12 d-flex flex-wrap gap-4 mt-2">
                    <div class="header-info-item">
                        <i class="fas fa-list-ol"></i>
                        Số câu hỏi: {{ isset($questions) ? $questions->count() : count($submission->grading_details ?? []) }}
                    </div>
                    <div class="header-info-item">
                        <i class="fas fa-book"></i>
                        Môn học: {{ $submission->assignment->subject }}
                    </div>
                     <div class="header-info-item ms-auto">
                        <a href="{{ route('student.tasks') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Trở về
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container main-container">
        <div class="row">
            <!-- Left Column: Questions List (70%) -->
            <div class="col-lg-8 mb-4">
                @if($submission->status === 'pending')
                    {{-- Waiting for grading message --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-clock text-warning" style="font-size: 4rem;"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Đang chờ giáo viên chấm điểm</h4>
                            <p class="text-muted mb-0">
                                Bài làm của bạn đã được nộp thành công và đang chờ giáo viên chấm điểm.<br>
                                Vui lòng quay lại sau để xem kết quả chi tiết.
                            </p>
                        </div>
                    </div>
                @else
                    {{-- Show full results --}}
                    @if($submission->grading_details)
                        @foreach($submission->grading_details as $index => $detail)
                            @php
                                $question = $questions[$detail['question_id']] ?? null;
                                if (!$question) continue;

                                // Detect essay vs MC: check question type OR no options
                                $isEssay = ($question->type === 'essay') || empty($question->option_a) || ($detail['question_type'] ?? '') === 'essay';
                                
                                // Fix: Use the score stored in submission details as priority, fallback to current database value
                                // This ensures the denominator matches what was calculated at the time of submission
                                $questionScore = $detail['score_per_question'] ?? $question->score ?? 0;
                                $pointsEarned = $detail['points_earned'] ?? 0;
                            @endphp
                            
                            <div class="question-card" id="question-{{ $index + 1 }}">
                                <div class="question-header">
                                    <div class="question-number">
                                        Câu {{ $index + 1 }}:
                                    </div>
                                    <div class="score-badge {{ $pointsEarned > 0 ? '' : 'zero' }}">
                                        +{{ number_format($pointsEarned, 1) }} / {{ number_format($questionScore, 1) }} Điểm
                                    </div>
                                </div>

                                <div class="mb-3 fw-bold">
                                    {!! nl2br(e($question->question_text)) !!}
                                </div>

                                @if($isEssay)
                                    {{-- Essay question: show text answer --}}
                                    <div class="essay-answer {{ empty($detail['student_answer']) ? 'essay-no-answer' : '' }}">
                                        @if(!empty($detail['student_answer']))
                                            {!! nl2br(e($detail['student_answer'])) !!}
                                        @else
                                            (Không có câu trả lời)
                                        @endif
                                    </div>
                                @else
                                    {{-- MC question: show A/B/C/D options --}}
                                    <div class="options-list">
                                        @foreach(['A', 'B', 'C', 'D'] as $option)
                                            @php
                                                $optionText = $question->{'option_' . strtolower($option)};
                                                $studentAns = $detail['student_answer'] ?? null;
                                                $correctAns = $detail['correct_answer'] ?? null;
                                                $isSelected = ($studentAns == $option);
                                                $isCorrectAnswer = ($correctAns == $option);
                                                
                                                $class = 'option-item';
                                                if ($isSelected) $class .= ' selected';
                                                if ($isCorrectAnswer) $class .= ' correct';
                                            @endphp
                                            
                                            <div class="{{ $class }}">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                           name="q_{{ $question->id }}" 
                                                           disabled 
                                                           {{ $isSelected ? 'checked' : '' }}>
                                                    <label class="form-check-label opacity-100">
                                                        <strong>{{ $option }}.</strong> {{ $optionText }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    @if(empty($detail['is_correct']) && !empty($detail['correct_answer']))
                                        <div class="mt-3 p-2 bg-light rounded border border-warning text-dark text-opacity-75" style="font-size: 0.9rem;">
                                            <i class="fas fa-info-circle text-warning me-1"></i> Đáp án đúng là: <strong>{{ $detail['correct_answer'] }}</strong>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>

            <!-- Right Column: Student Info & Grid (30%) -->
            <div class="col-lg-4">
                <div class="sidebar-card">
                    <div class="student-info">
                        <div class="student-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $submission->student->name }}</h5>
                        <p class="text-muted mb-3">{{ $submission->student->email }}</p>
                        
                        <div class="score-display">
                            @if($submission->status === 'graded')
                                <div class="score-large">{{ number_format($submission->total_score, 2) }}</div>
                                <div class="score-total">/ {{ number_format($submission->assignment->max_score, 1) }}</div>
                            @else
                                <div class="score-large text-muted">--</div>
                                <div class="score-total text-muted">Chờ chấm</div>
                            @endif
                        </div>
                        @if($submission->status === 'graded')
                            <div class="mt-2 text-success fw-bold">
                                Tổng điểm: {{ number_format($submission->total_score, 2) }}
                            </div>
                        @endif
                    </div>
                    {{-- Teacher Feedback Section --}}
                    @if($submission->status === 'graded' && !empty($submission->feedback))
                        <div class="alert alert-info border-0 mb-4" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-comment-dots text-primary fs-4 me-3 mt-1"></i>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-primary mb-2">
                                        <i class="fas fa-user-tie me-1"></i> Lời nhận xét của giáo viên
                                    </h6>
                                    <div class="text-dark" style="white-space: pre-wrap; line-height: 1.6;">{{ $submission->feedback }}</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <h6 class="fw-bold border-bottom pb-2 mb-3">Danh sách câu hỏi</h6>
                    @if($submission->status === 'graded')
                        <div class="question-grid">
                            @if($submission->grading_details)
                                @foreach($submission->grading_details as $index => $detail)
                                    @php
                                        $qForGrid = $questions[$detail['question_id']] ?? null;
                                        $isEssayQ = $qForGrid && (($qForGrid->type ?? '') === 'essay' || empty($qForGrid->option_a) || ($detail['question_type'] ?? '') === 'essay');
                                        $earned = $detail['points_earned'] ?? 0;
                                        
                                        if ($isEssayQ) {
                                            // Essay: green if has points, yellow if pending (0 points but has answer)
                                            $statusClass = $earned > 0 ? 'correct' : (empty($detail['student_answer']) ? 'skipped' : 'pending');
                                        } else {
                                            $statusClass = !empty($detail['is_correct']) ? 'correct' : 'incorrect';
                                            if(empty($detail['student_answer'])) $statusClass = 'skipped';
                                        }
                                    @endphp
                                    <a href="#question-{{ $index + 1 }}" 
                                       class="grid-item {{ $statusClass }}"
                                       title="Câu {{ $index + 1 }}">
                                        {{ $index + 1 }}
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-lock mb-2" style="font-size: 2rem; opacity: 0.3;"></i>
                            <p class="mb-0 small">Chờ chấm điểm</p>
                        </div>
                    @endif
                    
                    <div class="mt-4 pt-3 border-top text-center">
                        <small class="text-muted d-block mb-2">Chú thích:</small>
                        <div class="d-flex justify-content-center gap-3 text-sm">
                            <div class="d-flex align-items-center gap-1">
                                <span class="d-inline-block rounded bg-success" style="width:12px;height:12px;"></span> Đúng
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <span class="d-inline-block rounded bg-danger" style="width:12px;height:12px;"></span> Sai
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>