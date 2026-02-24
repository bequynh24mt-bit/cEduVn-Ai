@extends('admin.layout')

@section('content')
    <style>
        .assignment-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .assignment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(13, 110, 253, 0.12);
            border-color: rgba(13, 110, 253, 0.2);
        }

        .assignment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .assignment-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.35rem;
        }

        .assignment-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #f0f0f0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .meta-item i {
            font-size: 1rem;
            color: #0d6efd;
        }

        .meta-label {
            font-weight: 500;
            color: #495057;
        }

        .assignment-description {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.5;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .btn-approve {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }

        .btn-approve:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
            color: white;
        }

        .btn-reject {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: none;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        }

        .btn-reject:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.35);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #f8fbff 0%, #f0f9ff 100%);
            border-radius: 16px;
            border: 2px dashed #cbd5e1;
        }

        .empty-state-icon {
            font-size: 4rem;
            color: #10b981;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .empty-state-text {
            color: #64748b;
            font-size: 1rem;
        }

        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 12px;
            font-weight: 600;
            color: #0369a1;
        }

        /* Modern Modal Styling */
        .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .modal-header-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        }

        .modal-header-success {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%) !important;
        }

        /* Page Header Enhancement */
        .page-title h1 {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @media (max-width: 768px) {
            .assignment-meta {
                flex-direction: column;
                gap: 0.75rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>

    <div class="page-title mb-4">
        <h1>Duyệt bài tập</h1>
        <p class="subtitle mb-0">Danh sách các bài tập chờ phê duyệt từ giáo viên</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert"
            style="border-radius: 12px; border-left: 4px solid #10b981;">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-4">
        <span class="stats-badge">
            <i class="bi bi-hourglass-split"></i>
            <span>{{ $pendingAssignments->total() }} bài tập chờ duyệt</span>
        </span>
    </div>

    @forelse($pendingAssignments as $assignment)
        <div class="assignment-card">
            <div class="assignment-header">
                <div style="flex: 1;">
                    <div class="assignment-title">{{ $assignment->title }}</div>
                    @if($assignment->description)
                        <div class="assignment-description">{{ Str::limit($assignment->description, 120) }}</div>
                    @endif
                </div>
            </div>

            <div class="assignment-meta">
                <div class="meta-item">
                    <i class="bi bi-person-circle"></i>
                    <div>
                        <div class="meta-label">Giáo viên</div>
                        <div>{{ $assignment->teacher->name ?? 'Unknown' }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <i class="bi bi-book"></i>
                    <div>
                        <div class="meta-label">Môn học</div>
                        <div>{{ $assignment->subject }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <i class="bi bi-people"></i>
                    <div>
                        <div class="meta-label">Lớp</div>
                        <div>{{ $assignment->class_target }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <i class="bi bi-calendar-check"></i>
                    <div>
                        <div class="meta-label">Ngày tạo</div>
                        <div>{{ \Carbon\Carbon::parse($assignment->created_at)->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                @if($assignment->deadline)
                    <div class="meta-item">
                        <i class="bi bi-clock-history"></i>
                        <div>
                            <div class="meta-label">Hạn nộp</div>
                            <div>{{ \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="action-buttons">
                <a href="{{ route('admin.assignments.show', $assignment->id) }}" class="btn btn-info text-white">
                    <i class="bi bi-eye me-1"></i>Xem chi tiết
                </a>
                <button type="button" class="btn btn-approve"
                    onclick="showApproveModal('{{ $assignment->id }}', '{{ addslashes($assignment->title) }}')">
                    <i class="bi bi-check-lg me-1"></i>Duyệt bài tập
                </button>
                <button type="button" class="btn btn-reject"
                    onclick="showRejectModal('{{ $assignment->id }}', '{{ addslashes($assignment->title) }}')">
                    <i class="bi bi-x-lg me-1"></i>Từ chối
                </button>
            </div>
        </div>

    @empty
        <div class="empty-state">
            <i class="bi bi-check-circle empty-state-icon"></i>
            <div class="empty-state-title">Tất cả bài tập đã được xử lý!</div>
            <div class="empty-state-text">Không có bài tập nào đang chờ phê duyệt</div>
        </div>
    @endforelse

    @if($pendingAssignments->hasPages())
        <div class="mt-4">
            {{ $pendingAssignments->links() }}
        </div>
    @endif

    @push('modals')
        <!-- Rejection Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header modal-header-danger text-white border-0 py-3 px-4">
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
                            <button type="submit" class="btn btn-danger px-4 fw-bold">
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
                    <div class="modal-header modal-header-success text-white border-0 py-3 px-4">
                        <h5 class="modal-title">
                            <i class="bi bi-check-circle me-2"></i>Xác nhận duyệt bài
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mb-4">
                            <div class="display-1 text-success">
                                <i class="bi bi-patch-check-fill"></i>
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

    @push('scripts')
        <script>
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

            // Clear form when modal is hidden
            document.getElementById('rejectModal').addEventListener('hidden.bs.modal', function () {
                document.getElementById('admin_feedback').value = '';
            });
        </script>
    @endpush
@endsection