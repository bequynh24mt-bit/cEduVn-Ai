<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student') | EduVN AI</title>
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
            --hero-gradient: linear-gradient(135deg, rgba(79, 70, 229, 0.12) 0%, rgba(6, 182, 212, 0.06) 50%, rgba(99, 102, 241, 0.04) 100%);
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
        .navbar-student {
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

        .navbar-student .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--text-primary);
            text-decoration: none;
        }

        .navbar-student .logo i {
            font-size: 1.4rem;
            color: var(--primary);
        }

        .navbar-student .search-box {
            max-width: 340px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            padding: 0.45rem 1rem;
            font-size: 0.875rem;
            color: var(--text-primary);
            transition: all 0.25s var(--transition-smooth);
        }

        .navbar-student .search-box::placeholder {
            color: var(--text-muted);
        }

        .navbar-student .search-box:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: var(--bg-card);
        }

        .navbar-student .avatar {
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

        .navbar-student .avatar::before {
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

        .navbar-student .avatar:hover {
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

        .navbar-student .dropdown-toggle::after {
            display: none;
        }

        /* Dashboard Layout */
        .dashboard-layout {
            display: flex;
            min-height: calc(100vh - 64px);
        }

        /* Left Sidebar */
        .left-sidebar {
            width: 260px;
            min-width: 260px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            padding: 1.25rem 1rem;
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-card {
            background: var(--bg-card);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            padding: 1.25rem;
            height: calc(100vh - 64px - 2.5rem);
            display: flex;
            flex-direction: column;
        }

        .sidebar-card .menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 0.25rem;
            transition: all 0.25s var(--transition-smooth);
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            font-size: 0.95rem;
        }

        .sidebar-card .menu-item:hover {
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
            transform: translateX(3px);
        }

        .sidebar-card .menu-item.active {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        .sidebar-card .menu-item.active:hover {
            transform: none;
        }

        .sidebar-card .menu-item i {
            font-size: 1.2rem;
        }

        .sidebar-card .menu-spacer {
            flex: 1;
        }

        .sidebar-card .streak-card {
            margin-top: auto;
            padding: 1rem;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(6, 182, 212, 0.05));
            border-radius: 14px;
            border: 1px solid rgba(79, 70, 229, 0.12);
        }

        .sidebar-card .streak-card .streak-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        .sidebar-card .streak-card .streak-label {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .sidebar-card .streak-card .progress {
            height: 8px;
            border-radius: 8px;
            background: rgba(79, 70, 229, 0.12);
        }

        .sidebar-card .streak-card .progress-bar {
            background: var(--gradient-primary);
            border-radius: 8px;
        }

        /* Sidebar streak color themes */
        .sidebar-card .streak-card.streak-sidebar-orange {
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.12), rgba(247, 147, 30, 0.06));
            border-color: rgba(255, 107, 53, 0.2);
        }

        .sidebar-card .streak-card.streak-sidebar-orange .streak-value {
            color: #FF6B35;
        }

        .sidebar-card .streak-card.streak-sidebar-red {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.12), rgba(255, 82, 82, 0.06));
            border-color: rgba(220, 53, 69, 0.2);
        }

        .sidebar-card .streak-card.streak-sidebar-red .streak-value {
            color: #DC3545;
        }

        .sidebar-card .streak-card.streak-sidebar-purple {
            background: linear-gradient(135deg, rgba(123, 44, 191, 0.12), rgba(157, 78, 221, 0.06));
            border-color: rgba(123, 44, 191, 0.2);
        }

        .sidebar-card .streak-card.streak-sidebar-purple .streak-value {
            color: #7B2CBF;
        }

        .sidebar-card .streak-card.streak-sidebar-green {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(52, 211, 153, 0.06));
            border-color: rgba(16, 185, 129, 0.2);
        }

        .sidebar-card .streak-card.streak-sidebar-green .streak-value {
            color: #10B981;
        }

        .sidebar-card .streak-card.streak-sidebar-blue {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.12), rgba(99, 102, 241, 0.06));
            border-color: rgba(79, 70, 229, 0.2);
        }

        .sidebar-card .streak-card.streak-sidebar-blue .streak-value {
            color: var(--primary);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 1.5rem 2rem 4rem;
            min-height: calc(100vh - 64px);
        }

        @media (max-width: 991.98px) {
            .left-sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .sidebar-toggle {
                display: flex !important;
            }
        }

        .sidebar-toggle {
            display: none;
            font-size: 1.5rem;
        }

        /* Content Card */
        .content-card {
            background: var(--bg-card);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 1.5rem;
            transition: all 0.35s var(--transition-smooth);
        }

        .content-card:hover {
            box-shadow: var(--shadow-lg), 0 0 20px rgba(79, 70, 229, 0.06);
            border-color: rgba(79, 70, 229, 0.12);
        }

        .content-card .card-header-custom {
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }

        /* Hero Card */
        .hero-card {
            background: var(--hero-gradient);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.1);
            border: 1px solid rgba(79, 70, 229, 0.12);
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 60%;
            height: 150%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.06) 0%, transparent 60%);
            pointer-events: none;
        }

        .hero-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .hero-card .subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 1.25rem;
        }

        /* Primary Button */
        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            box-shadow: 0 4px 14px var(--primary-glow);
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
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

        /* Outline Button */
        .btn-outline-custom {
            border: 1.5px solid rgba(79, 70, 229, 0.2);
            color: var(--primary);
            background: transparent;
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s var(--transition-smooth);
        }

        .btn-outline-custom:hover {
            background: rgba(79, 70, 229, 0.08);
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
        }

        /* Feature Card */
        .feature-card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            height: 100%;
            transition: all 0.35s var(--transition-smooth);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            border-color: rgba(79, 70, 229, 0.15);
        }

        .feature-card .icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s var(--transition-smooth);
        }

        .feature-card:hover .icon-wrap {
            background: var(--gradient-primary);
            color: #fff;
            transform: scale(1.08) rotate(3deg);
        }

        /* KPI Card */
        .kpi-card {
            background: var(--bg-card);
            border-radius: 14px;
            padding: 1.25rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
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

        /* Assignment Item */
        .assignment-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            flex-wrap: wrap;
            transition: all 0.25s var(--transition-smooth);
        }

        .assignment-item:last-child {
            border-bottom: none;
        }

        .assignment-item:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        /* Subject Badges */
        .subject-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            min-width: 55px;
            text-align: center;
        }

        .subject-badge.toan {
            background: rgba(79, 70, 229, 0.12);
            color: var(--primary);
        }

        .subject-badge.van {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .subject-badge.anh {
            background: rgba(245, 158, 11, 0.2);
            color: #d97706;
        }

        .subject-badge.ly {
            background: rgba(239, 68, 68, 0.12);
            color: #dc2626;
        }

        /* AI Chat Box */
        .ai-chat-box {
            background: var(--bg-card);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            border: 1px solid var(--border-color);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 0.75rem;
        }

        .ai-chat-box.user {
            background: rgba(79, 70, 229, 0.06);
            border-color: rgba(79, 70, 229, 0.15);
        }

        .ai-chat-box .label {
            font-weight: 600;
            color: var(--primary);
        }

        .ai-chip {
            display: inline-block;
            padding: 0.4rem 1rem;
            margin: 0.25rem;
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid rgba(79, 70, 229, 0.15);
            cursor: pointer;
            transition: all 0.25s var(--transition-smooth);
        }

        .ai-chip:hover {
            background: rgba(79, 70, 229, 0.16);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.12);
        }

        /* Achievement Badge */
        .achievement-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.9rem;
            margin: 0.2rem;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(6, 182, 212, 0.06));
            color: var(--primary);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(79, 70, 229, 0.15);
        }

        /* Course Card */
        .course-card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.25rem;
            border: 1px solid var(--border-color);
            height: 100%;
            transition: all 0.35s var(--transition-smooth);
        }

        .course-card:hover {
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            border-color: rgba(79, 70, 229, 0.15);
            transform: translateY(-3px);
        }

        .course-card .progress {
            height: 8px;
            border-radius: 8px;
            background: rgba(79, 70, 229, 0.08);
        }

        .course-card .progress-bar {
            background: var(--gradient-primary);
            border-radius: 8px;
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

        /* Form Focus */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Footer */
        .student-footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar-student navbar px-3">
        <div class="d-flex align-items-center w-100">
            <button class="btn sidebar-toggle text-dark me-2 p-0 border-0 bg-transparent" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-label="Menu">
                <i class="bi bi-list fs-4"></i>
            </button>
            <a class="logo me-3" href="{{ route('student.home') }}">
                <i class="bi bi-robot"></i>
                <span>EduVN AI</span>
            </a>
            <div class="dropdown ms-auto">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown">
                    <div class="avatar me-2">{{ strtoupper(mb_substr(session('user_name', 'Student'), 0, 1)) }}</div>
                    <span class="fw-semibold text-dark d-none d-sm-inline">Xin chào,
                        {{ session('user_name', 'Học sinh') }}</span>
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

    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="sidebar-card border-0 shadow-none rounded-0" style="height: auto;">
                <a href="{{ route('student.home') }}"
                    class="menu-item {{ ($activePage ?? '') === 'home' ? 'active' : '' }}">
                    <i class="bi bi-house-fill"></i>
                    <span>Trang chủ</span>
                </a>
                <a href="{{ route('student.tasks') }}"
                    class="menu-item {{ ($activePage ?? '') === 'tasks' ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    <span>Nhiệm vụ</span>
                </a>
                <a href="{{ route('student.achievements') }}"
                    class="menu-item {{ ($activePage ?? '') === 'achievements' ? 'active' : '' }}">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Thành tích</span>
                </a>
                <a href="{{ route('student.ai') }}"
                    class="menu-item {{ ($activePage ?? '') === 'ai' ? 'active' : '' }}">
                    <i class="bi bi-robot"></i>
                    <span>AI</span>
                </a>
                <a href="{{ route('profile.show') }}" class="menu-item">
                    <i class="bi bi-person-circle"></i>
                    <span>Hồ sơ</span>
                </a>
                <div class="menu-spacer"></div>
            </div>
        </div>
    </div>

    <div class="dashboard-layout">
        <aside class="left-sidebar d-none d-lg-block">
            <div class="sidebar-card">
                <a href="{{ route('student.home') }}"
                    class="menu-item {{ ($activePage ?? '') === 'home' ? 'active' : '' }}">
                    <i class="bi bi-house-fill"></i>
                    <span>Trang chủ</span>
                </a>
                <a href="{{ route('student.tasks') }}"
                    class="menu-item {{ ($activePage ?? '') === 'tasks' ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    <span>Nhiệm vụ</span>
                </a>
                <a href="{{ route('student.achievements') }}"
                    class="menu-item {{ ($activePage ?? '') === 'achievements' ? 'active' : '' }}">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Thành tích</span>
                </a>
                <a href="{{ route('student.ai') }}"
                    class="menu-item {{ ($activePage ?? '') === 'ai' ? 'active' : '' }}">
                    <i class="bi bi-robot"></i>
                    <span>AI</span>
                </a>
                <a href="{{ route('profile.show') }}" class="menu-item">
                    <i class="bi bi-person-circle"></i>
                    <span>Hồ sơ</span>
                </a>
                <div class="menu-spacer"></div>
                @php
                    $sidebarStreak = session('streak', 0);
                    if ($sidebarStreak >= 21) {
                        $sidebarStreakClass = 'streak-sidebar-blue';
                    } elseif ($sidebarStreak >= 11) {
                        $sidebarStreakClass = 'streak-sidebar-green';
                    } elseif ($sidebarStreak >= 6) {
                        $sidebarStreakClass = 'streak-sidebar-purple';
                    } elseif ($sidebarStreak >= 4) {
                        $sidebarStreakClass = 'streak-sidebar-red';
                    } else {
                        $sidebarStreakClass = 'streak-sidebar-orange';
                    }
                    $progressPercent = min($sidebarStreak * 5, 100);
                @endphp
                <div class="streak-card {{ $sidebarStreakClass }}">
                    <p class="streak-value mb-0">{{ $sidebarStreak }} ngày 🔥</p>
                    <p class="streak-label mb-2">Streak học tập</p>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>
            </div>
        </aside>

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>