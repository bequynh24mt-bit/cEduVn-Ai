@extends('teacher.layout')

@section('content')
    <style>
        .nav-pills .nav-link {
            color: #495057;
            font-weight: 500;
            border-radius: 10px;
            padding: 0.6rem 1.25rem;
            margin-right: 0.5rem;
            transition: all 0.2s;
        }

        .nav-pills .nav-link.active {
            background-color: #4f46e5;
            color: #fff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .nav-pills .nav-link:hover:not(.active) {
            background-color: #e9ecef;
        }

        .assignment-item {
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .assignment-item:hover {
            background-color: #f8fbff;
        }

        .assignment-item.status-approved {
            border-left-color: #198754;
        }

        .assignment-item.status-pending {
            border-left-color: #ffc107;
        }

        .assignment-item.status-rejected {
            border-left-color: #dc3545;
        }

        .btn-view-reason {
            color: #dc3545;
            background: rgba(220, 53, 69, 0.1);
            border: none;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-view-reason:hover {
            background: #dc3545;
            color: #fff;
        }
    </style>

    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Quản lý bài tập</h1>
                <p class="subtitle mb-0">Theo dõi trạng thái và quản lý danh sách bài tập</p>
            </div>
            <a href="{{ route('teacher.assignments.create') }}" class="btn btn-primary btn-primary-custom">
                <i class="bi bi-plus-lg me-1"></i>Tạo bài tập mới
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Status Tabs -->
    <div class="mb-4">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ $status == 'all' ? 'active' : '' }}"
                    href="{{ route('teacher.assignments.index', ['status' => 'all']) }}">
                    Tất cả
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'approved' ? 'active' : '' }}"
                    href="{{ route('teacher.assignments.index', ['status' => 'approved']) }}">
                    Đã duyệt
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'pending' ? 'active' : '' }}"
                    href="{{ route('teacher.assignments.index', ['status' => 'pending']) }}">
                    Chờ duyệt
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'rejected' ? 'active' : '' }}"
                    href="{{ route('teacher.assignments.index', ['status' => 'rejected']) }}">
                    Từ chối
                </a>
            </li>
        </ul>
    </div>

    <div class="content-card table-card mb-4">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Tiêu đề</th>
                        <th>Môn học</th>
                        <th>Lớp</th>
                        <th>Thời gian</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                        <tr class="assignment-item status-{{ $assignment->status }}">
                            <td class="ps-4">
                                <div class="fw-semibold text-dark">{{ $assignment->title }}</div>
                                <div class="small text-muted">{{ Str::limit($assignment->description, 40) }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $assignment->subject }}</span>
                            </td>
                            <td>{{ $assignment->class_target }}</td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info">
                                    <i class="bi bi-clock me-1"></i>{{ $assignment->duration_minutes ?? 45 }} phút
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($assignment->created_at)->format('d/m/Y') }}</td>
                            <td>
                                @if($assignment->status == 'approved')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle me-1"></i>Đã duyệt
                                    </span>
                                @elseif($assignment->status == 'rejected')
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                                        <i class="bi bi-x-circle me-1"></i>Từ chối
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                        <i class="bi bi-clock me-1"></i>Chờ duyệt
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end align-items-center gap-1">
                                    @if($assignment->status == 'rejected' && $assignment->admin_feedback)
                                        <button class="btn-view-reason"
                                            onclick="showFeedback('{{ addslashes($assignment->admin_feedback) }}')">
                                            <i class="bi bi-chat-square-text me-1"></i>Xem lý do
                                        </button>
                                    @endif
                                    <a href="{{ route('teacher.assignments.show', $assignment->id) }}"
                                        class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('teacher.assignments.edit', $assignment->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Chỉnh sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa"
                                        onclick="confirmDeleteAssignment({{ $assignment->id }}, '{{ addslashes($assignment->title) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-3 opacity-25"></i>
                                    Không tìm thấy bài tập nào trong mục này.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $assignments->appends(['status' => $status])->links() }}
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
                    <p class="text-muted small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>Vui lòng chỉnh sửa bài tập theo góp ý và gửi duyệt lại, hoặc
                        tạo bài tập mới.
                    </p>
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

        function confirmDeleteAssignment(id, title) {
            document.getElementById('deleteAssignmentTitle').textContent = title;
            document.getElementById('deleteAssignmentForm').action = "{{ url('/teacher/assignments') }}/" + id;
            const modal = new bootstrap.Modal(document.getElementById('deleteAssignmentModal'));
            modal.show();
        }
    </script>

    <!-- Delete Assignment Modal -->
    <div class="modal fade" id="deleteAssignmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-trash me-2"></i>Xác nhận xóa bài tập
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0">Bạn có chắc chắn muốn xóa bài tập: <strong id="deleteAssignmentTitle"></strong>?</p>
                    <p class="text-danger small mt-2 mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>Hành động này không thể hoàn tác. Tất cả câu hỏi và bài nộp liên quan cũng sẽ bị xóa.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Hủy</button>
                    <form id="deleteAssignmentForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="bi bi-trash me-1"></i>Xóa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection