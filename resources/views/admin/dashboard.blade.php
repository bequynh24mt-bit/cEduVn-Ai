@extends('admin.layout')

@section('content')
    <div class="page-title mb-4 reveal">
        <h1>Bảng điều khiển Admin</h1>
        <p class="subtitle mb-0">Quản lý học sinh – bài tập – chấm điểm – báo cáo tổng quan</p>
    </div>

    <!-- KPI cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card reveal stagger-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ number_format($studentCount ?? 0) }}</p>
                        <p class="label mb-0">Số người dùng</p>
                    </div>
                    <div class="icon-wrap"><i class="bi bi-people-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card reveal stagger-2">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ number_format($totalAssignments) }}</p>
                        <p class="label mb-0">Tổng bài tập đã giao</p>
                    </div>
                    <div class="icon-wrap"><i class="bi bi-journal-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card reveal stagger-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ number_format($totalSubmissions) }}</p>
                        <p class="label mb-0">Tổng bài đã nộp</p>
                    </div>
                    <div class="icon-wrap"><i class="bi bi-send-check-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card reveal stagger-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ $completionRate }}%</p>
                        <p class="label mb-0">Tỷ lệ hoàn thành</p>
                    </div>
                    <div class="icon-wrap"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Weekly Activity Chart — Premium SaaS Style -->
        <div class="col-12 col-lg-8">
            <div class="activity-card reveal stagger-5">
                <div class="activity-card-header">
                    <div class="activity-header-left">
                        <div class="activity-icon-wrap">
                            <i class="bi bi-activity"></i>
                        </div>
                        <div>
                            <h3 class="activity-title">Lượt hoạt động trong 7 ngày gần đây</h3>
                            <p class="activity-subtitle">Tổng quan hoạt động hệ thống</p>
                        </div>
                    </div>
                    @php
                        $weeklyActivity = $weeklyActivity ?? ['Mon' => 0, 'Tue' => 0, 'Wed' => 0, 'Thu' => 0, 'Fri' => 0, 'Sat' => 0, 'Sun' => 0];
                        $maxActivity = max(1, max($weeklyActivity));
                        $totalWeekly = array_sum($weeklyActivity);
                    @endphp
                    <div class="activity-badge">
                        <span class="activity-badge-value" data-count="{{ $totalWeekly }}">0</span>
                        <span class="activity-badge-label">Tổng</span>
                    </div>
                </div>
                <div class="activity-body">
                    @php
                        $dayNames = [
                            'Mon' => 'Thứ 2',
                            'Tue' => 'Thứ 3',
                            'Wed' => 'Thứ 4',
                            'Thu' => 'Thứ 5',
                            'Fri' => 'Thứ 6',
                            'Sat' => 'Thứ 7',
                            'Sun' => 'CN'
                        ];
                    @endphp
                    @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $index => $day)
                        <div class="activity-row" style="--row-delay: {{ $index * 0.08 }}s">
                            <div class="activity-day">
                                <span class="activity-day-short">{{ $day }}</span>
                                <span class="activity-day-full">{{ $dayNames[$day] }}</span>
                            </div>
                            <div class="activity-progress-track">
                                <div class="activity-progress-fill"
                                    data-width="{{ $maxActivity > 0 ? round(($weeklyActivity[$day] / $maxActivity) * 100) : 0 }}">
                                </div>
                            </div>
                            <div class="activity-count" data-count="{{ $weeklyActivity[$day] }}">0</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="col-12 col-lg-4">
            <div class="content-card mb-0 reveal stagger-6">
                <div class="card-header">Hành động nhanh</div>
                <div class="p-3 d-flex flex-column gap-2">
                    <a href="{{ route('admin.assignments.index') }}" class="quick-action">
                        <div class="icon-box"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <div class="text">Duyệt bài tập</div>
                            <div class="sub">Phê duyệt bài từ giáo viên</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="quick-action">
                        <div class="icon-box"><i class="bi bi-person-plus"></i></div>
                        <div>
                            <div class="text">Thêm người dùng</div>
                            <div class="sub">Học sinh hoặc giáo viên</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.statistics.index') }}" class="quick-action">
                        <div class="icon-box"><i class="bi bi-file-earmark-pdf"></i></div>
                        <div>
                            <div class="text">Xuất báo cáo PDF</div>    
                            <div class="sub">Tổng hợp kết quả</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection