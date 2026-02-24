@extends('admin.layout')

@section('content')
    <div class="page-title mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.assignments.index') }}">Duyệt bài tập</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($assignment->title, 20) }}</li>
                    </ol>
                </nav>
                <h1>Chi tiết bài tập</h1>
                <p class="subtitle mb-0">Xem nội dung và duyệt bài tập từ giáo viên</p>
            </div>
            <a href="{{ route('admin.assignments.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Assignment Info Column -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title fw-bold mb-0 text-primary">Thông tin chung</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="text-muted small fw-bold text-uppercase mb-1">Tiêu đề</label>
                        <h4 class="fw-bold text-dark">{{ $assignment->title }}</h4>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small fw-bold text-uppercase mb-1">Mô tả</label>
                        <p class="text-secondary">{{ $assignment->description ?: 'Không có mô tả' }}</p>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="text-muted small fw-bold text-uppercase mb-1">Môn học</label>
                            <div class="fw-semibold"><i class="bi bi-book me-2 text-info"></i>{{ $assignment->subject }}
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small fw-bold text-uppercase mb-1">Lớp</label>
                            <div class="fw-semibold"><i
                                    class="bi bi-people me-2 text-warning"></i>{{ $assignment->class_target }}</div>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small fw-bold text-uppercase mb-1">Thời gian</label>
                            <div class="fw-semibold"><i
                                    class="bi bi-clock me-2 text-danger"></i>{{ $assignment->duration_minutes }} phút</div>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small fw-bold text-uppercase mb-1">Hạn nộp</label>
                            <div class="fw-semibold">
                                <i class="bi bi-calendar-event me-2 text-success"></i>
                                {{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') : 'Không giới hạn' }}
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small fw-bold text-uppercase mb-1">Giáo viên</label>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-2"
                                    style="width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                    {{ substr($teacher->name ?? 'T', 0, 1) }}
                                </div>
                                <span class="fw-semibold">{{ $teacher->name ?? 'Unknown' }}</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        @if($assignment->status === 'pending')
                            <button type="button" class="btn btn-success w-100 py-2 fw-bold"
                                onclick="showApproveModal('{{ $assignment->id }}', '{{ addslashes($assignment->title) }}')">
                                <i class="bi bi-check-lg me-2"></i>Duyệt bài tập
                            </button>
                            <button type="button" class="btn btn-danger w-100 py-2 fw-bold"
                                onclick="showRejectModal('{{ $assignment->id }}', '{{ addslashes($assignment->title) }}')">
                                <i class="bi bi-x-lg me-2"></i>Từ chối
                            </button>
                        @elseif($assignment->status === 'approved')
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                                <div><strong>Đã duyệt</strong><br>Bài tập này đang hoạt động.</div>
                            </div>
                            <button type="button" class="btn btn-outline-danger w-100"
                                onclick="showRejectModal('{{ $assignment->id }}', '{{ addslashes($assignment->title) }}')">
                                <i class="bi bi-exclamation-triangle me-2"></i>Gỡ bỏ & Từ chối
                            </button>
                        @elseif($assignment->status === 'rejected')
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-x-circle-fill me-2 fs-4"></i>
                                <div><strong>Đã từ chối</strong><br>Lý do: {{ $assignment->admin_feedback }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Questions Column -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0 text-primary">Danh sách câu hỏi</h5>
                    <span class="badge bg-primary rounded-pill">{{ $assignment->questions->count() }} câu</span>
                </div>
                <div class="card-body p-4 bg-light">
                    @forelse($assignment->questions as $index => $question)
                        <div class="card border-0 shadow-sm mb-4 rounded-3">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="fw-bold text-primary mb-0">Câu hỏi {{ $index + 1 }}</h5>
                                    <span class="badge bg-secondary">
                                        {{ number_format($question->score, 2) }}
                                        điểm
                                    </span>
                                </div>

                                <p class="lead fs-6 fw-normal mb-4" style="white-space: pre-wrap;">
                                    {{ $question->question_text }}
                                </p>

                                @php
                                    $isEssay = ($question->type === 'essay') || ($assignment->type === 'essay') || (empty($question->option_a) && empty($question->option_b));
                                @endphp
                                @if($isEssay)
                                    <div class="alert alert-info border-0 rounded-3">
                                        <div class="d-flex">
                                            <i class="bi bi-pencil-square fs-4 me-3 text-primary"></i>
                                            <div>
                                                <h6 class="fw-bold text-primary mb-1">Câu hỏi Tự luận</h6>
                                                <p class="mb-0 text-secondary">Đây là câu hỏi tự luận, giáo viên sẽ chấm điểm thủ
                                                    công sau khi học sinh nộp bài.</p>
                                            </div>
                                        </div>
                                        <hr class="my-3 text-primary opacity-25">
                                        <div class="bg-white p-3 rounded border">
                                            <small class="text-muted d-block mb-2 text-uppercase fw-bold">Khu vực trả lời của học
                                                sinh (minh họa)</small>
                                            <div
                                                style="height: 100px; background: #f8f9fa; border: 1px dashed #dee2e6; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #adb5bd;">
                                                Học sinh sẽ nhập câu trả lời vào đây...
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row g-3">
                                        @php
                                            $options = is_string($question->options) ? json_decode($question->options, true) : $question->options;
                                        @endphp
                                        @foreach(['A', 'B', 'C', 'D'] as $opt)
                                            <div class="col-md-6">
                                                <div class="p-3 border rounded-3 position-relative {{ $question->correct_answer == $opt ? 'bg-success bg-opacity-10 border-success' : 'bg-white' }}"
                                                    style="transition: all 0.2s;">
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="fw-bold me-2 fs-5 {{ $question->correct_answer == $opt ? 'text-success' : 'text-secondary' }}">{{ $opt }}.</span>
                                                        <span
                                                            class="{{ $question->correct_answer == $opt ? 'text-dark fw-medium' : 'text-secondary' }}">{{ $options[$opt] ?? '' }}</span>
                                                    </div>
                                                    @if($question->correct_answer == $opt)
                                                        <div class="position-absolute top-0 end-0 mt-2 me-2">
                                                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-clipboard-x display-1 text-muted opacity-25"></i>
                            <h5 class="mt-3 text-muted">Chưa có câu hỏi nào</h5>
                            <p class="text-muted">Bài tập này chưa được thêm câu hỏi.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('modals')
        <!-- Rejection Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header modal-header-danger text-white border-0">
                        <h5 class="modal-title">
                            <i class="bi bi-exclamation-triangle me-2"></i>Từ chối bài tập
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form id="rejectForm" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <p class="text-muted mb-3">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Vui lòng cho giáo viên biết lý do từ chối để họ có thể chỉnh sửa bài tập
                                </p>
                            </div>
                            <div class="mb-3">
                                <label for="admin_feedback" class="form-label fw-bold">
                                    Lý do từ chối <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="admin_feedback" name="admin_feedback" rows="5" required
                                    placeholder="Ví dụ: Nội dung câu hỏi chưa rõ ràng, cần bổ sung thêm đáp án..."></textarea>
                                <div class="form-text mt-2">Tối thiểu 10 ký tự, tối đa 1000 ký tự</div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pb-4">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i>Hủy bỏ
                            </button>
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="bi bi-send me-1"></i>Xác nhận từ chối
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Approve Confirmation Modal -->
        <div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header modal-header-success text-white border-0">
                        <h5 class="modal-title">
                            <i class="bi bi-check-circle me-2"></i>Xác nhận duyệt bài
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mb-4">
                            <div class="display-1 text-success">
                                <i class="bi bi-patch-check-fill animate__animated animate__zoomIn"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3" id="approveModalTitle">Duyệt bài tập này?</h4>
                        <p class="text-secondary mb-0">Bài tập sẽ được công khai cho học sinh và họ có thể bắt đầu làm bài ngay
                            lập tức.</p>
                    </div>
                    <div class="modal-footer justify-content-center border-0 pb-4">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>Hủy bỏ
                        </button>
                        <form id="approveForm" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success px-4 fw-bold">
                                <i class="bi bi-check-lg me-1"></i>Xác nhận duyệt
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endpush

    <style>
        .modal-header-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        }

        .modal-header-success {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%) !important;
        }

        .text-justify {
            text-align: justify;
        }
    </style>

    @push('scripts')
        <script>
            // Store modal instances to prevent multiple backdrops
            let rejectModalInstance = null;
            let approveModalInstance = null;

            function showRejectModal(id, title) {
                const form = document.getElementById('rejectForm');
                const baseUrl = "{{ route('admin.assignments.reject', ':id') }}";
                form.action = baseUrl.replace(':id', id);

                if (!rejectModalInstance) {
                    rejectModalInstance = new bootstrap.Modal(document.getElementById('rejectModal'));
                }
                rejectModalInstance.show();
            }

            function showApproveModal(id, title) {
                const form = document.getElementById('approveForm');
                const baseUrl = "{{ route('admin.assignments.approve', ':id') }}";
                form.action = baseUrl.replace(':id', id);

                document.getElementById('approveModalTitle').innerText = 'Duyệt bài: ' + title;

                if (!approveModalInstance) {
                    approveModalInstance = new bootstrap.Modal(document.getElementById('approveModal'));
                }
                approveModalInstance.show();
            }
        </script>
    @endpush
@endsection