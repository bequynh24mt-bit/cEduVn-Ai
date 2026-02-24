@extends('student.layout')

@section('title', 'Lịch sử làm bài - ' . $assignment->title)

@section('content')
    <style>
        .history-header {
            background: linear-gradient(135deg, #1976d2 0%, #2196f3 100%);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: 0 8px 30px rgba(25, 118, 210, 0.25);
        }

        .history-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .history-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .attempt-badge {
            background: linear-gradient(135deg, #1976d2, #64b5f6);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
        }

        .score-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .score-circle.low {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .score-circle.medium {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .best-badge {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #78350f;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>

    <div class="history-header">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-2">{{ $assignment->title }}</h2>
                <p class="mb-0 opacity-75">
                    <i class="bi bi-book me-2"></i>{{ $assignment->subject }}
                </p>
            </div>
            <a href="{{ route('student.tasks') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <h4 class="fw-bold mb-3">
        <i class="bi bi-clock-history text-primary me-2"></i>Lịch sử làm bài
        <span class="badge bg-primary ms-2">{{ $submissions->count() }} lần</span>
    </h4>

    @php
        $bestScore = $submissions->max('total_score');
    @endphp

    @forelse($submissions as $index => $submission)
        @php
            $scorePercent = $submission->assignment->max_score > 0
                ? ($submission->total_score / $submission->assignment->max_score) * 100
                : 0;
            $scoreClass = $scorePercent >= 80 ? '' : ($scorePercent >= 50 ? 'medium' : 'low');
            $isBest = $submission->total_score == $bestScore;
        @endphp
        <div class="history-card">
            <div class="p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="attempt-badge">Lần {{ $submissions->count() - $index }}</span>
                    <div>
                        <div class="fw-semibold text-dark">
                            {{ $submission->submitted_at ? $submission->submitted_at->format('d/m/Y, H:i') : 'Chưa nộp (Bỏ cuộc)' }}
                            @if($isBest)
                                <span class="best-badge ms-2">
                                    <i class="bi bi-trophy-fill me-1"></i>Điểm cao nhất
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small">
                            @php
                                $gradingDetails = $submission->grading_details ?? [];
                                $hasEssay = collect($gradingDetails)->contains(fn($d) => ($d['question_type'] ?? '') === 'essay');
                                if (!$hasEssay) {
                                    // Also check assignment type
                                    $hasEssay = ($submission->assignment->type ?? '') === 'essay';
                                }
                                $correctCount = count(array_filter($gradingDetails, fn($d) => $d['is_correct'] ?? false));
                                $totalCount = count($gradingDetails);
                            @endphp
                            @if($submission->status == 'pending')
                                <i class="bi bi-hourglass-split text-warning me-1"></i>Đang chờ chấm
                            @elseif($hasEssay)
                                <i class="bi bi-check-circle text-success me-1"></i>Điểm:
                                {{ number_format($submission->total_score, 1) }}/{{ number_format($submission->assignment->max_score, 1) }}
                            @else
                                <i class="bi bi-check-circle text-success me-1"></i>{{ $correctCount }}/{{ $totalCount }} câu đúng
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="score-circle {{ $submission->status == 'pending' ? 'medium' : $scoreClass }}">
                        {{ $submission->status == 'pending' ? '--' : number_format($submission->total_score, 1) }}
                    </div>
                    <a href="{{ route('student.assignments.result', $submission->id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>Xem chi tiết
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5 bg-white rounded-4 shadow-sm">
            <i class="bi bi-inbox display-4 text-muted opacity-50 d-block mb-3"></i>
            <h5 class="text-muted">Bạn chưa làm bài tập này</h5>
            <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-primary mt-3">
                <i class="bi bi-play-fill me-2"></i>Làm bài ngay
            </a>
        </div>
    @endforelse

    @php
        $latestSubmission = $submissions->first();
        $attemptsDone = $latestSubmission ? $latestSubmission->attempt_count : 0;
        $max = $assignment->max_attempts;
        $canRetry = ($max == 0) || ($attemptsDone < $max);
    @endphp

    @if($submissions->count() > 0 && $canRetry)
        <div class="text-center mt-4">
            <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-primary btn-lg">
                <i class="bi bi-arrow-repeat me-2"></i>
                @if($max == 0)
                    Làm lại (Không giới hạn)
                @else
                    Làm lại (còn {{ $max - $attemptsDone }} lượt)
                @endif
            </a>
        </div>
    @endif
@endsection