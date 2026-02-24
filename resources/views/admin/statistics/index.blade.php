@extends('admin.layout')

@section('content')
    <div class="page-title mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>Thống kê & Báo cáo</h1>
            <p class="subtitle mb-0">Tổng quan hiệu suất hệ thống và phân tích dữ liệu</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.statistics.export', 'excel') }}"
                class="btn btn-outline-success btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-excel"></i> Xuất Excel
            </a>
            <a href="{{ route('admin.statistics.export', 'pdf') }}"
                class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf"></i> Xuất PDF
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ number_format($totalStudents) }}</p>
                        <p class="label mb-0">Học sinh</p>
                    </div>
                    <div class="icon-wrap bg-primary bg-opacity-10 text-primary"><i class="bi bi-mortarboard-fill"></i>
                    </div>
                </div>
                <div class="mt-3 text-muted small">
                    <i class="bi bi-person-video3 me-1"></i> {{ number_format($totalTeachers) }} Giáo viên
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ number_format($totalAssignments) }}</p>
                        <p class="label mb-0">Bài tập</p>
                    </div>
                    <div class="icon-wrap bg-success bg-opacity-10 text-success"><i class="bi bi-journal-text"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ number_format($totalSubmissions) }}</p>
                        <p class="label mb-0">Lượt làm bài</p>
                    </div>
                    <div class="icon-wrap bg-warning bg-opacity-10 text-warning"><i class="bi bi-send-check-fill"></i></div>
                </div>
                <div class="mt-3 text-muted small">
                    {{ $completionRate }}% Tỷ lệ hoàn thành
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="value mb-0">{{ $avgScore }}</p>
                        <p class="label mb-0">Điểm trung bình</p>
                    </div>
                    <div class="icon-wrap bg-info bg-opacity-10 text-info"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Submissions Trend -->
        <div class="col-12 col-lg-8">
            <div class="content-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Số lượt làm bài (30 ngày gần nhất)</span>
                    <i class="bi bi-bar-chart text-muted"></i>
                </div>
                <div class="p-4" style="height: 300px;">
                    <canvas id="submissionsChart"></canvas>
                </div>
            </div>
        </div>
        <!-- Subject Distribution -->
        <div class="col-12 col-lg-4">
            <div class="content-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Phân bố môn học</span>
                    <i class="bi bi-pie-chart text-muted"></i>
                </div>
                <div class="p-4" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                    <canvas id="subjectsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- User Growth -->
        <div class="col-12 col-lg-6">
            <div class="content-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Tăng trưởng người dùng (30 ngày gần nhất)</span>
                    <i class="bi bi-people text-muted"></i>
                </div>
                <div class="p-4" style="height: 250px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>
        <!-- Heatmap (Activity by Hour) -->
        <div class="col-12 col-lg-6">
            <div class="content-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Tần suất học theo giờ (Hôm nay)</span>
                    <i class="bi bi-clock text-muted"></i>
                </div>
                <div class="p-4" style="height: 250px;">
                    <canvas id="heatmapChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Tables -->
    <div class="content-card">
        <div class="card-header border-bottom-0 pb-0">
            <ul class="nav nav-tabs card-header-tabs" id="statsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="students-tab" data-bs-toggle="tab" data-bs-target="#students"
                        type="button" role="tab" aria-selected="true">Top Học Sinh</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers" type="button"
                        role="tab" aria-selected="false">Top Giáo Viên</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments"
                        type="button" role="tab" aria-selected="false">Bài Tập Khó</button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content" id="statsTabsContent">
                <!-- Top Students -->
                <div class="tab-pane fade show active" id="students" role="tabpanel" aria-labelledby="students-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Học sinh</th>
                                    <th>Lớp</th>
                                    <th>Số bài nộp</th>
                                    <th>Điểm TB</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topStudents as $student)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle" style="width:32px;height:32px;font-size:0.8rem;">
                                                    {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $student->name }}</div>
                                                    <div class="small text-muted">{{ $student->username }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $student->class }}</td>
                                        <td>{{ $student->submissions_count }}</td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success">
                                                {{ number_format($student->avg_score, 1) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Teachers -->
                <div class="tab-pane fade" id="teachers" role="tabpanel" aria-labelledby="teachers-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Giáo viên</th>
                                    <th>Trường</th>
                                    <th>Số bài đã tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topTeachers as $teacher)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle"
                                                    style="width:32px;height:32px;font-size:0.8rem;background:linear-gradient(135deg, #6fd386, #4caf50);">
                                                    {{ strtoupper(mb_substr($teacher->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $teacher->name }}</div>
                                                    <div class="small text-muted">{{ $teacher->username }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $teacher->school ?? '—' }}</td>
                                        <td>{{ $teacher->assignments_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Chưa có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Hardest Assignments -->
                <div class="tab-pane fade" id="assignments" role="tabpanel" aria-labelledby="assignments-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Tên bài tập</th>
                                    <th>Môn học</th>
                                    <th>Số lượt làm</th>
                                    <th>Điểm TB</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hardestAssignments as $assignment)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold text-truncate" style="max-width: 250px;">
                                                {{ $assignment->title }}
                                            </div>
                                            <div class="small text-muted">GV: {{ $assignment->teacher->name ?? 'N/A' }}</div>
                                        </td>
                                        <td><span
                                                class="badge bg-secondary bg-opacity-10 text-secondary">{{ $assignment->subject }}</span>
                                        </td>
                                        <td>{{ $assignment->submissions_count }}</td>
                                        <td>
                                            <span class="badge bg-danger bg-opacity-10 text-danger">
                                                {{ number_format($assignment->avg_score, 1) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Colors
            const primaryColor = '#0d6efd';
            const primaryLight = '#cfe2ff';
            const successColor = '#198754';
            const warningColor = '#ffc107';
            const infoColor = '#0dcaf0';

            // 1. Submissions Chart (Bar)
            const ctxSubmissions = document.getElementById('submissionsChart').getContext('2d');
            const chartSubmissions = new Chart(ctxSubmissions, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartDataSubmissions['labels']) !!},
                    datasets: [{
                        label: 'Số lượt nộp bài',
                        data: {!! json_encode($chartDataSubmissions['data']) !!},
                        backgroundColor: primaryColor,
                        borderRadius: 4,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 2] } },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // 2. Subjects Chart (Pie)
            const ctxSubjects = document.getElementById('subjectsChart').getContext('2d');
            const chartSubjects = new Chart(ctxSubjects, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($chartDataSubjects['labels']) !!},
                    datasets: [{
                        data: {!! json_encode($chartDataSubjects['data']) !!},
                        backgroundColor: [primaryColor, successColor, warningColor, infoColor, '#6610f2', '#fd7e14', '#20c997'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }
                    },
                    cutout: '70%'
                }
            });

            // 3. User Growth Chart (Line)
            const ctxGrowth = document.getElementById('growthChart').getContext('2d');
            const chartGrowth = new Chart(ctxGrowth, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartDataGrowth['labels']) !!},
                    datasets: [{
                        label: 'Người dùng mới',
                        data: {!! json_encode($chartDataGrowth['data']) !!},
                        borderColor: successColor,
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 2] } },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // 4. Heatmap (Bar representing hours)
            const ctxHeatmap = document.getElementById('heatmapChart').getContext('2d');
            // Simple bar chart for hours distribution
            const hoursData = {!! json_encode($submissionsByHour) !!};
            const hourLabels = Array.from({ length: 24 }, (_, i) => i + ':00');
            const hourValues = Array(24).fill(0);

            hoursData.forEach(item => {
                if (item.hour >= 0 && item.hour < 24) {
                    hourValues[item.hour] = item.count;
                }
            });

            const chartHeatmap = new Chart(ctxHeatmap, {
                type: 'bar',
                data: {
                    labels: hourLabels,
                    datasets: [{
                        label: 'Hoạt động',
                        data: hourValues,
                        backgroundColor: 'rgba(13, 202, 240, 0.6)',
                        hoverBackgroundColor: infoColor,
                        borderRadius: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, display: false },
                        x: { grid: { display: false }, ticks: { maxTicksLimit: 12 } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>

    <style>
        .avatar-circle {
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
    </style>
@endsection