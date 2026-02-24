@extends('teacher.layout')

@section('custom_styles')
    <style>
        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #212529;
        }

        .page-subtitle {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .search-group {
            position: relative;
        }

        .search-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .search-input {
            padding-left: 2.75rem;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            transition: all 0.2s;
        }

        .search-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            padding: 1rem 1.25rem;
        }

        .table tbody tr {
            transition: all 0.15s;
        }

        .table tbody tr:hover {
            background: rgba(79, 70, 229, 0.03);
        }

        .table tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f5;
        }

        .avatar-md {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-grade {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #fff;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .btn-grade:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
            color: white;
        }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: #94a3b8;
        }

        .empty-state-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
        }

        .empty-state-text {
            color: #64748b;
            max-width: 300px;
            margin: 0 auto;
        }

        .pending-count {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="page-title mb-1">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>Chấm điểm & Nhận xét
                </h2>
                <p class="page-subtitle mb-0">Danh sách bài tập chờ chấm của học sinh</p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="pending-count">
                    <i class="bi bi-hourglass-split"></i>
                    {{ $submissions->total() }} bài chờ chấm
                </div>

                <form action="{{ route('teacher.scoring.index') }}" method="GET" class="d-flex gap-2">
                    <div class="search-group">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control search-input" style="min-width: 280px;"
                            placeholder="Tìm học sinh, bài tập..." value="{{ $search }}">
                    </div>
                </form>
            </div>
        </div>

        <div class="content-card">
            <div class="table-responsive">
                @if($submissions->count() > 0)
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 30%">Học sinh</th>
                                <th style="width: 30%">Bài tập</th>
                                <th style="width: 20%">Thời gian nộp</th>
                                <th style="width: 15%">Trạng thái</th>
                                <th style="width: 5%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submissions as $submission)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-md">
                                                {{ strtoupper(substr($submission->student->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $submission->student->name ?? 'Unknown' }}</div>
                                                <div class="small text-muted">{{ $submission->student->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $submission->assignment->title ?? 'Unknown' }}</div>
                                        <div class="small text-muted d-flex align-items-center gap-1">
                                            <i class="bi bi-book"></i> {{ $submission->assignment->subject ?? '' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-dark">{{ $submission->submitted_at->format('H:i') }}</div>
                                        <div class="small text-muted">{{ $submission->submitted_at->format('d/m/Y') }}</div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-pending">
                                            <i class="bi bi-hourglass-split"></i>Chờ chấm
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('teacher.submissions.grade', $submission->id) }}"
                                            class="btn-action btn-grade" data-bs-toggle="tooltip" title="Chấm bài này">
                                            <i class="bi bi-pen-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($submissions->hasPages())
                        <div class="px-4 py-3 border-top">
                            {{ $submissions->links() }}
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-check2-all"></i>
                        </div>
                        <h5 class="empty-state-title">Không có bài nào chờ chấm</h5>
                        <p class="empty-state-text">Tuyệt vời! Bạn đã chấm hết tất cả bài nộp của học sinh.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('custom_scripts')
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
@endsection