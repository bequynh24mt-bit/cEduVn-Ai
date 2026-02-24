@extends('teacher.layout')

@section('content')
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Chi tiết bài tập</h1>
                <p class="subtitle mb-0">{{ $assignment->title }}</p>
            </div>
            <div>
                @if($assignment->status == 'rejected')
                    <button class="btn btn-outline-danger me-2"
                        onclick="showFeedback('{{ addslashes($assignment->admin_feedback) }}')">
                        <i class="bi bi-exclamation-triangle me-1"></i>Xem lý do từ chối
                    </button>
                @endif
                <a href="{{ route('teacher.assignments.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Questions Section -->
            <div class="content-card mb-4">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <span>Danh sách câu hỏi</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill">{{ $questions->count() }} câu</span>
                    </div>
                </div>
                <div class="p-4">
                    @forelse($questions as $index => $question)
                        <div class="mb-4 pb-4 border-bottom last:border-0">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="fw-bold text-primary">Câu {{ $index + 1 }}</h5>
                                <span class="badge bg-light text-dark border">{{ number_format(10 / $questions->count(), 2) }}
                                    điểm</span>
                            </div>
                            <p class="fw-semibold mb-3">{!! nl2br(e($question->question_text)) !!}</p>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div
                                        class="p-2 border rounded {{ $question->correct_answer == 'A' ? 'bg-success bg-opacity-10 border-success' : 'bg-light' }}">
                                        <span class="fw-bold me-2">A.</span> {{ $question->option_a }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div
                                        class="p-2 border rounded {{ $question->correct_answer == 'B' ? 'bg-success bg-opacity-10 border-success' : 'bg-light' }}">
                                        <span class="fw-bold me-2">B.</span> {{ $question->option_b }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div
                                        class="p-2 border rounded {{ $question->correct_answer == 'C' ? 'bg-success bg-opacity-10 border-success' : 'bg-light' }}">
                                        <span class="fw-bold me-2">C.</span> {{ $question->option_c }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div
                                        class="p-2 border rounded {{ $question->correct_answer == 'D' ? 'bg-success bg-opacity-10 border-success' : 'bg-light' }}">
                                        <span class="fw-bold me-2">D.</span> {{ $question->option_d }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            Chưa có câu hỏi nào được thêm.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Meta Info -->
            <div class="content-card mb-4">
                <div class="card-header-custom">Thông tin bài tập</div>
                <div class="p-3">
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">TRẠNG THÁI</label>
                        <div class="mt-1">
                            @if($assignment->status == 'approved')
                                <span class="badge bg-success w-100 py-2">Đã duyệt</span>
                            @elseif($assignment->status == 'rejected')
                                <span class="badge bg-danger w-100 py-2">Từ chối</span>
                            @else
                                <span class="badge bg-warning text-dark w-100 py-2">Chờ duyệt</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted fw-bold">MÔN HỌC</label>
                        <div class="fw-semibold">{{ $assignment->subject }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted fw-bold">LỚP</label>
                        <div class="fw-semibold">{{ $assignment->class_target }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted fw-bold">LOẠI BÀI TẬP</label>
                        <div class="fw-semibold text-uppercase">{{ $assignment->type }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted fw-bold">HẠN NỘP</label>
                        <div class="fw-semibold text-danger">
                            {{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') : 'Không có hạn' }}
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="small text-muted fw-bold">NGÀY TẠO</label>
                        <div class="">{{ \Carbon\Carbon::parse($assignment->created_at)->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header-custom">Mô tả</div>
                <div class="p-3 text-muted">
                    {!! nl2br(e($assignment->description ?? 'Không có mô tả.')) !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Lý do từ chối
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <p class="mb-0 text-dark" id="feedbackContent" style="white-space: pre-line; font-size: 1.05rem;">
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showFeedback(feedback) {
            document.getElementById('feedbackContent').textContent = feedback;
            const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
            modal.show();
        }
    </script>
@endsection