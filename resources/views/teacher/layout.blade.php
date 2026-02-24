<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-lighter: #818cf8;
            --primary-dark: #4338ca;
            --primary-glow: rgba(79, 70, 229, 0.35);
            --accent: #06b6d4;
            --accent-light: #22d3ee;
            --gradient-primary: linear-gradient(135deg, #4f46e5 0%, #6366f1 50%, #06b6d4 100%);
            --gradient-card: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --bg-card-hover: #f1f5f9;
            --bg-sidebar: #ffffff;
            --bg-navbar: rgba(255, 255, 255, 0.95);
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: rgba(148, 163, 184, 0.12);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(79, 70, 229, 0.08), 0 4px 6px -2px rgba(79, 70, 229, 0.04);
            --shadow-glow: 0 0 20px rgba(79, 70, 229, 0.2);
            --transition-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-main);
            min-height: 100vh;
            padding-top: 64px;
            color: var(--text-primary);
            overflow-x: hidden;
            opacity: 0;
            animation: fadeIn 0.4s ease forwards;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(ellipse 60% 40% at 20% 0%, rgba(79, 70, 229, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse 50% 30% at 80% 100%, rgba(6, 182, 212, 0.04) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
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
            background: var(--bg-navbar);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            z-index: 1030;
        }

        .navbar-teacher .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        .navbar-teacher .logo i {
            font-size: 1.4rem;
            color: var(--primary);
        }

        .navbar-teacher .search-box {
            max-width: 300px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            padding: 0.45rem 1rem;
            font-size: 0.875rem;
            color: var(--text-primary);
            transition: all 0.25s var(--transition-smooth);
        }

        .navbar-teacher .search-box::placeholder {
            color: var(--text-muted);
        }

        .navbar-teacher .search-box:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: var(--bg-card);
        }

        .navbar-teacher .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 25%, #06b6d4 50%, #6366f1 75%, #4f46e5 100%);
            background-size: 300% 300%;
            animation: avatarFloat 4s ease-in-out infinite, avatarGradient 6s ease infinite, avatarGlow 3s ease-in-out infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 0 12px var(--primary-glow);
            transition: box-shadow 0.3s var(--transition-smooth);
            position: relative;
            cursor: pointer;
        }

        .navbar-teacher .avatar::before {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4, #818cf8, #4f46e5);
            background-size: 400% 400%;
            animation: avatarRingRotate 5s linear infinite;
            z-index: -1;
            opacity: 0.4;
            filter: blur(3px);
        }

        .navbar-teacher .avatar:hover {
            animation-play-state: paused;
            transform: scale(1.12);
            box-shadow: 0 0 28px var(--primary-glow), 0 0 50px rgba(6, 182, 212, 0.2);
        }

        @keyframes avatarFloat {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            25% {
                transform: translateY(-3px) rotate(1.5deg);
            }

            50% {
                transform: translateY(0) rotate(0deg);
            }

            75% {
                transform: translateY(2px) rotate(-1deg);
            }
        }

        @keyframes avatarGradient {

            0%,
            100% {
                background-position: 0% 50%;
            }

            33% {
                background-position: 50% 100%;
            }

            66% {
                background-position: 100% 0%;
            }
        }

        @keyframes avatarGlow {

            0%,
            100% {
                box-shadow: 0 0 10px rgba(79, 70, 229, 0.25), 0 0 20px rgba(79, 70, 229, 0.1);
            }

            50% {
                box-shadow: 0 0 18px rgba(79, 70, 229, 0.4), 0 0 35px rgba(6, 182, 212, 0.15);
            }
        }

        @keyframes avatarRingRotate {
            0% {
                background-position: 0% 0%;
            }

            50% {
                background-position: 100% 100%;
            }

            100% {
                background-position: 0% 0%;
            }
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
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            z-index: 1020;
            overflow-y: auto;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1.25rem;
            color: var(--text-secondary);
            border-radius: 10px;
            margin: 0.25rem 0.75rem;
            transition: all 0.25s var(--transition-smooth);
            position: relative;
        }

        .sidebar .nav-link:hover {
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        .sidebar .nav-link.active:hover {
            transform: none;
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s var(--transition-smooth);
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
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .page-header .subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        /* KPI cards */
        .kpi-card {
            background: var(--bg-card);
            border-radius: 14px;
            padding: 1.25rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.35s var(--transition-smooth);
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            border-color: rgba(79, 70, 229, 0.12);
        }

        .kpi-card .icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s var(--transition-smooth);
        }

        .kpi-card:hover .icon-wrap {
            background: var(--gradient-primary);
            color: #fff;
            transform: scale(1.08) rotate(3deg);
        }

        .kpi-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .kpi-card .label {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Content cards */
        .content-card {
            background: var(--bg-card);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: all 0.35s var(--transition-smooth);
        }

        .content-card:hover {
            box-shadow: var(--shadow-lg), 0 0 20px rgba(79, 70, 229, 0.06);
            border-color: rgba(79, 70, 229, 0.12);
        }

        .content-card .card-header-custom {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 1rem;
            color: var(--text-primary);
        }

        .content-card.highlight {
            border: 2px solid rgba(79, 70, 229, 0.2);
            box-shadow: 0 6px 25px rgba(79, 70, 229, 0.1);
        }

        .content-card .form-note {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 0.75rem;
        }

        /* Table */
        .table-card .table {
            margin: 0;
        }

        .table-card .table th {
            font-weight: 600;
            font-size: 0.78rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 0.9rem 1.25rem;
            background: rgba(79, 70, 229, 0.02);
        }

        .table-card .table td {
            padding: 0.9rem 1.25rem;
            vertical-align: middle;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }

        .table-card .table tbody tr {
            transition: all 0.25s var(--transition-smooth);
        }

        .table-card .table tbody tr:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        .btn-mark {
            font-size: 0.8rem;
            padding: 0.35rem 0.85rem;
        }

        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            box-shadow: 0 4px 14px var(--primary-glow);
            transition: all 0.35s var(--transition-smooth);
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px var(--primary-glow), 0 0 30px rgba(79, 70, 229, 0.15);
            color: #fff;
        }

        .btn-primary-custom:active {
            transform: translateY(0) scale(0.98);
        }

        /* Footer */
        .teacher-footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 2rem;
        }

        /* Form controls */
        .form-select-custom,
        .form-input-custom {
            border-radius: 10px;
            border: 1.5px solid var(--border-color);
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            color: var(--text-primary);
            transition: all 0.3s var(--transition-smooth);
        }

        .form-select-custom:focus,
        .form-input-custom:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Dropdown */
        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg), 0 0 20px rgba(79, 70, 229, 0.06);
        }

        .dropdown-item:hover {
            background: rgba(79, 70, 229, 0.06);
            color: var(--primary);
        }

        /* Mobile */
        .btn-sidebar-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 1.4rem;
            padding: 0.25rem;
            color: var(--text-primary);
            transition: all 0.25s ease;
        }

        .btn-sidebar-toggle:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        @media (max-width: 991.98px) {
            .btn-sidebar-toggle {
                display: block;
            }

            .navbar-teacher .search-box {
                display: none;
            }
        }

        /* Scroll Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: all 0.5s var(--transition-smooth);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    @yield('custom_styles')
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Navbar -->
    <nav class="navbar-teacher navbar px-3">
        <div class="d-flex align-items-center w-100">
            <button class="btn-sidebar-toggle me-2" type="button" id="sidebarToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <a class="logo text-decoration-none me-3" href="{{ route('teacher.dashboard') }}">
                <i class="bi bi-robot"></i>
                <span>EduVN AI — Teacher</span>
            </a>
            <div class="dropdown ms-auto">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown">
                    <div class="avatar me-2">{{ strtoupper(mb_substr(session('user_name', 'Teacher'), 0, 1)) }}</div>
                    <span class="fw-semibold text-dark d-none d-sm-inline">Xin chào,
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
            <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"
                href="{{ route('teacher.dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link {{ request()->routeIs('teacher.my-class.*') ? 'active' : '' }}"
                href="{{ route('teacher.my-class.index') }}">
                <i class="bi bi-collection"></i>
                <span>Lớp của tôi</span>
            </a>
            <a class="nav-link {{ request()->routeIs('teacher.assignments.*') ? 'active' : '' }}"
                href="{{ route('teacher.assignments.index') }}">
                <i class="bi bi-journal-plus"></i>
                <span>Giao bài tập</span>
            </a>
            <a class="nav-link {{ request()->routeIs('teacher.submissions.*') ? 'active' : '' }}"
                href="{{ route('teacher.submissions.index', ['status' => 'all']) }}">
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
        @yield('content')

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
    @yield('custom_scripts')
</body>

</html>