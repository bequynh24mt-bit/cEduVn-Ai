@extends('teacher.layout')

@section('title', 'Bài nộp của học sinh')

@section('custom_styles')
    <style>
        /* Card Styling */
        .content-card,
        .table-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.03);
            background: white;
            overflow: hidden;
        }

        /* Tabs Styling */
        .nav-pills .nav-link {
            color: #64748b;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .nav-pills .nav-link:hover {
            background-color: #f1f5f9;
            color: #334155;
        }

        .nav-pills .nav-link.active {
            background-color: var(--primary);
            /* Uses layout's primary color */
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        /* Search Input */
        .search-group {
            position: relative;
        }

        .search-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .search-input {
            padding-left: 42px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            height: 46px;
            transition: all 0.2s;
        }

        .search-input:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        /* Table Styling */
        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr {
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Badges */
        .status-badge {
            padding: 0.5em 1em;
            border-radius: 50rem;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-pending {
            background-color: #fff7ed;
            color: #c2410c;
            border: 1px solid #ffedd5;
        }

        .status-graded {
            background-color: #f0fdf4;
            color: #15803d;
            border: 1px solid #dcfce7;
        }

        /* Avatar */
        .avatar-md {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e0f2fe, #bae6fd);
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Buttons */
        .btn-action {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
            border: none;
        }

        .btn-grade {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .btn-grade:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
            color: white;
        }

        .btn-view {
            background: #f1f5f9;
            color: #64748b;
        }

        .btn-view:hover {
            background: #e2e8f0;
            color: #334155;
            transform: translateY(-2px);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Bài nộp của học sinh</h2>
                <p class="text-muted mb-0">Quản lý và chấm điểm bài tập của học sinh</p>
            </div>

            <form action="{{ route('teacher.submissions.index') }}" method="GET" class="d-flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="search-group">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control search-input" style="min-width: 280px;"
                        placeholder="Tìm học sinh, bài tập..." value="{{ $search }}">
                </div>
            </form>
        </div>

        <div class="content-card">
            <!-- Filter Tabs -->
            <div class="px-4 pt-4 pb-0 border-bottom border-light">
                <ul class="nav nav-pills gap-2 mb-3">
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'all' ? 'active' : '' }}"
                            href="{{ route('teacher.submissions.index', ['status' => 'all']) }}">
                            <i class="bi bi-list-ul me-1"></i>Tất cả
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'graded' ? 'active' : '' }}"
                            href="{{ route('teacher.submissions.index', ['status' => 'graded']) }}">
                            <i class="bi bi-check2-circle me-1"></i>Đã chấm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'pending' ? 'active' : '' }}"
                            href="{{ route('teacher.submissions.index', ['status' => 'pending']) }}">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-hourglass-split"></i>
                                Chờ chấm
                                @if($status != 'pending' && isset($pendingCount) && $pendingCount > 0)
                                    <span class="badge bg-danger rounded-pill">{{ $pendingCount }}</span>
                                @endif
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Submissions Table -->
            <div class="table-responsive">
                @if($submissions->count() > 0)
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 30%">Học sinh</th>
                                <th style="width: 25%">Bài tập</th>
                                <th style="width: 15%">Thời gian nộp</th>
                                <th style="width: 15%">Trạng thái</th>
                                <th style="width: 10%">Điểm số</th>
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
                                        <div class="fw-medium text-dark">{{ $submission->submitted_at ? $submission->submitted_at->format('H:i') : '--:--' }}</div>
                                        <div class="small text-muted">{{ $submission->submitted_at ? $submission->submitted_at->format('d/m/Y') : '' }}</div>
                                    </td>
                                    <td>
                                        @if($submission->status == 'pending')
                                            <span class="status-badge status-pending">
                                                <i class="bi bi-hourglass-split"></i>Chờ chấm
                                            </span>
                                        @else
                                            <span class="status-badge status-graded">
                                                <i class="bi bi-check-circle-fill"></i>Đã chấm
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission->status == 'graded')
                                            <div class="d-flex align-items-baseline gap-1">
                                                <span
                                                    class="fs-5 fw-bold {{ $submission->total_score >= 8 ? 'text-success' : ($submission->total_score >= 5 ? 'text-warning' : 'text-danger') }}">
                                                    {{ number_format($submission->total_score, 1) }}
                                                </span>
                                                <span class="text-muted small">/ {{ $submission->assignment->max_score }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fw-medium">--</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        @if($submission->status == 'pending')
                                            <a href="{{ route('teacher.submissions.grade', $submission->id) }}"
                                                class="btn-action btn-grade" data-bs-toggle="tooltip" title="Chấm bài này"
                                                target="_blank">
                                                <i class="bi bi-pen-fill"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('teacher.submissions.grade', $submission->id) }}"
                                                class="btn-action btn-view" data-bs-toggle="tooltip" title="Xem chi tiết">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
                            </div>
                        </div>
                        <h5 class="text-muted fw-semibold">Không tìm thấy bài nộp nào</h5>
                        <p class="text-muted small">Thử thay đổi bộ lọc hoặc tìm kiếm lại</p>
                    </div>
                @endif
            </div>

            @if($submissions->hasPages())
                <div class="px-4 py-3 border-top border-light">
                    {{ $submissions->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@section('custom_scripts')
    <script>
        // Enable Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
@endsection