<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-bg: rgba(79, 70, 229, 0.08);
            --sidebar-bg: #f8fbff;
            --sidebar-border: rgba(79, 70, 229, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            padding-top: 64px;
            opacity: 0;
            animation: fadeIn 0.4s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        /* Navbar */
        .navbar-teacher {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.06);
            z-index: 1030;
        }

        .navbar-teacher .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: #212529;
        }

        .navbar-teacher .logo i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .navbar-teacher .search-box {
            max-width: 320px;
            border-radius: 12px;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
            padding: 0.4rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .navbar-teacher .search-box:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            background: #fff;
        }

        .navbar-teacher .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
        }

        .navbar-teacher .dropdown-toggle::after {
            display: none;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 64px;
            bottom: 0;
            width: 260px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            z-index: 1020;
            overflow-y: auto;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1.25rem;
            color: #495057;
            border-radius: 12px;
            margin: 0.25rem 0.75rem;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover {
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
        }

        .sidebar .nav-link.active {
            background: var(--primary);
            color: #fff;
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.3);
                z-index: 1015;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* Main content */
        .main-content {
            margin-left: 260px;
            padding: 1.5rem 2rem 4rem;
            min-height: calc(100vh - 64px);
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }

        /* Page header */
        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.25rem;
        }

        .page-header .subtitle {
            font-size: 0.9rem;
            color: #6c757d;
        }

        /* KPI cards */
        .kpi-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.25rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.12);
        }

        .kpi-card .icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--primary-bg);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .kpi-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #212529;
        }

        .kpi-card .label {
            font-size: 0.85rem;
            color: #6c757d;
        }

        /* Content cards */
        .content-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .content-card .card-header-custom {
            background: transparent;
            border-bottom: 1px solid #eee;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 1rem;
            color: #212529;
        }

        .content-card.highlight {
            border: 2px solid rgba(79, 70, 229, 0.2);
            box-shadow: 0 6px 25px rgba(79, 70, 229, 0.1);
        }

        .content-card .form-note {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.75rem;
        }

        /* Table */
        .table-card .table {
            margin: 0;
        }

        .table-card .table th {
            font-weight: 600;
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.9rem 1.25rem;
        }

        .table-card .table td {
            padding: 0.9rem 1.25rem;
            vertical-align: middle;
        }

        .btn-mark {
            font-size: 0.8rem;
            padding: 0.35rem 0.85rem;
        }

        .btn-primary-custom {
            background: linear-gradient(180deg, #4f46e5 0%, #4338ca 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.45);
            transform: translateY(-1px);
        }

        /* Progress card */
        .progress-item {
            margin-bottom: 1rem;
        }

        .progress-item .label-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.35rem;
            font-size: 0.9rem;
        }

        .progress-item .progress {
            height: 10px;
            border-radius: 10px;
            background: #f0f4f8;
        }

        .progress-item .progress-bar-custom {
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 10px;
        }

        .topic-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .topic-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.95rem;
        }

        .topic-list li:last-child {
            border-bottom: none;
        }

        .topic-list li .num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--primary-bg);
            color: var(--primary);
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Quick actions */
        .quick-action {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.04);
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
        }

        .quick-action:hover {
            box-shadow: 0 6px 25px rgba(79, 70, 229, 0.15);
            border-color: rgba(79, 70, 229, 0.2);
            transform: translateY(-2px);
        }

        .quick-action .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--primary-bg);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .quick-action .text {
            font-weight: 600;
            color: #212529;
        }

        .quick-action .sub {
            font-size: 0.8rem;
            color: #6c757d;
        }

        /* Footer */
        .teacher-footer {
            text-align: center;
            padding: 1rem;
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 2rem;
        }

        /* Form controls */
        .form-select-custom,
        .form-input-custom {
            border-radius: 12px;
            border: 1px solid #dee2e6;
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-select-custom:focus,
        .form-input-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            outline: none;
        }

        /* Mobile */
        .btn-sidebar-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 1.5rem;
            padding: 0.25rem;
        }

        @media (max-width: 991.98px) {
            .btn-sidebar-toggle {
                display: block;
            }

            .navbar-teacher .search-box {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Navbar -->
    <nav class="navbar-teacher navbar px-3">
        <div class="d-flex align-items-center w-100">
            <button class="btn-sidebar-toggle me-2" type="button" id="sidebarToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <a class="logo text-decoration-none me-3" href="#">
                <i class="bi bi-robot"></i>
                <span>EduVN AI — Teacher</span>
            </a>
            <div class="dropdown ms-auto">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown">
                    <div class="avatar me-2">{{ strtoupper(mb_substr(session('user_name', 'Teacher'), 0, 1)) }}</div>
                    <span class="fw-semibold text-dark d-none d-sm-inline">Xin Chào,
                        {{ session('user_name', 'Teacher') }}</span>
                    <i class="bi bi-chevron-down ms-1 small"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 py-2">
                    <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i
                                class="bi bi-person me-2"></i>Hồ sơ</a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}#change-password"><i
                                class="bi bi-key me-2"></i>Đổi mật khẩu</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"><i
                                class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <nav class="py-3">
            <a class="nav-link active" href="{{ route('teacher.dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="{{ route('teacher.my-class.index') }}">
                <i class="bi bi-collection"></i>
                <span>Lớp của tôi</span>
            </a>
            <a class="nav-link" href="{{ route('teacher.assignments.index') }}">
                <i class="bi bi-journal-plus"></i>
                <span>Giao bài tập</span>
            </a>
            <a class="nav-link" href="{{ route('teacher.submissions.index') }}">
                <i class="bi bi-send-check"></i>
                <span>Bài nộp của học sinh</span>
            </a>
            <a class="nav-link {{ request()->routeIs('teacher.scoring.*') ? 'active' : '' }}"
                href="{{ route('teacher.scoring.index') }}">
                <i class="bi bi-pencil-square"></i>
                <span>Chấm điểm & Nhận xét</span>
            </a>
            <a class="nav-link" href="{{ route('profile.show') }}">
                <i class="bi bi-person-circle"></i>
                <span>Hồ sơ</span>
            </a>
        </nav>
    </aside>

    <!-- Main content -->
    <main class="main-content">
        <div class="page-header mb-4">
            <h1>Tổng quan giáo viên</h1>
            <p class="subtitle mb-0">Quản lý bài tập – theo dõi tiến độ – chấm điểm nhanh</p>
        </div>

        <!-- KPI cards -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="value mb-0">{{ $classCount }}</p>
                            <p class="label mb-0">Số lớp đang phụ trách</p>
                        </div>
                        <div class="icon-wrap"><i class="bi bi-mortarboard-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="value mb-0">{{ $studentCount }}</p>
                            <p class="label mb-0">Tổng học sinh</p>
                        </div>
                        <div class="icon-wrap"><i class="bi bi-people-fill"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="value mb-0">{{ $assignmentsThisWeek }}</p>
                            <p class="label mb-0">Bài tập đã giao tuần này</p>
                        </div>
                        <div class="icon-wrap"><i class="bi bi-journal-text"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="value mb-0">{{ $pendingCount }}</p>
                            <p class="label mb-0">Bài cần chấm (pending)</p>
                        </div>
                        <div class="icon-wrap"><i class="bi bi-clock-history"></i></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row g-4">
            <!-- Bảng Bài nộp gần đây -->
            <div class="col-12 col-lg-8">
                <div class="content-card table-card mb-4 mb-lg-0">
                    <div class="card-header-custom">Bài nộp gần đây</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Học sinh</th>
                                    <th>Lớp</th>
                                    <th>Bài tập</th>
                                    <th>Thời gian nộp</th>
                                    <th>Trạng thái</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentSubmissions as $submission)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $submission->student->name }}</div>
                                        </td>
                                        <td><span
                                                class="badge bg-light text-dark border">{{ $submission->student->class }}</span>
                                        </td>
                                        <td>{{ Str::limit($submission->assignment->title, 30) }}</td>
                                        <td>
                                            @if($submission->submitted_at)
                                                {{ $submission->submitted_at->format('H:i d/m') }}
                                            @else
                                                <span class="text-muted small">--:--</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->status == 'graded')
                                                <span class="badge bg-success rounded-pill">Đã chấm</span>
                                            @elseif($submission->status == 'pending')
                                                <span class="badge bg-warning text-dark rounded-pill">Chờ chấm</span>
                                            @elseif($submission->status == 'abandoned')
                                                <span class="badge bg-secondary rounded-pill">Bỏ cuộc</span>
                                            @else
                                                <span
                                                    class="badge bg-info text-dark rounded-pill">{{ $submission->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->status == 'graded')
                                                <a href="{{ route('teacher.submissions.grade', $submission->id) }}"
                                                    class="btn btn-sm btn-outline-secondary btn-mark">Xem</a>
                                            @else
                                                <a href="{{ route('teacher.submissions.grade', $submission->id) }}"
                                                    class="btn btn-sm btn-primary btn-mark">Chấm ngay</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Chưa có bài nộp nào gần đây
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tiến độ lớp học -->
            <div class="col-12 col-lg-4">
                <div class="content-card mb-4">
                    <div class="card-header-custom">Tiến độ lớp học</div>
                    <div class="p-4">
                        <div class="progress-item">
                            <div class="label-row">
                                <span>% học sinh hoàn thành bài</span>
                                <span class="fw-semibold">{{ $completionRate }}%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-custom" role="progressbar"
                                    style="width: {{ $completionRate }}%">
                                </div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="label-row">
                                <span>% đúng trung bình</span>
                                <span class="fw-semibold">{{ $averageScore }}%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-custom" role="progressbar"
                                    style="width: {{ $averageScore }}%">
                                </div>
                            </div>
                        </div>
                        <p class="fw-semibold mt-4 mb-2">Top 3 chủ đề học sinh sai nhiều:</p>
                        <ul class="topic-list">
                            @forelse($weakestSubjects as $stat)
                                <li>
                                    <span class="num">{{ $loop->iteration }}</span>
                                    <span>{{ Str::limit($stat['subject'], 25) }}</span>
                                    <span class="ms-auto badge bg-light text-dark border">{{ $stat['avg_percent'] }}%</span>
                                </li>
                            @empty
                                <li class="text-muted small fst-italic py-2">Chưa đủ dữ liệu để thống kê</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="content-card">
                    <div class="card-header-custom">Hành động nhanh</div>
                    <div class="p-3 d-flex flex-column gap-2">
                        <a href="{{ route('teacher.assignments.index') }}" class="quick-action">
                            <div class="icon-box"><i class="bi bi-journal-plus"></i></div>
                            <div>
                                <div class="text">Giao bài tập mới</div>
                                <div class="sub">Tạo và giao bài cho học sinh</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <footer class="teacher-footer">
            © 2026 EduVN AI — Teacher Dashboard
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        });
        document.getElementById('sidebarOverlay').addEventListener('click', function () {
            document.getElementById('sidebar').classList.remove('show');
            this.classList.remove('show');
        });
    </script>
</body>

</html>