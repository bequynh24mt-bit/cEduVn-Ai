<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           CSS VARIABLES - White × Blue AI Dashboard
           ============================================ */
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-lighter: #818cf8;
            --primary-dark: #4338ca;
            --primary-glow: rgba(79, 70, 229, 0.35);
            --accent: #06b6d4;
            --accent-light: #22d3ee;
            --accent-glow: rgba(6, 182, 212, 0.3);
            --gradient-primary: linear-gradient(135deg, #4f46e5 0%, #6366f1 50%, #06b6d4 100%);
            --gradient-card: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            --gradient-bar: linear-gradient(90deg, #4f46e5 0%, #06b6d4 100%);
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --bg-card-hover: #f1f5f9;
            --bg-sidebar: #ffffff;
            --bg-navbar: rgba(255, 255, 255, 0.95);
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: rgba(148, 163, 184, 0.12);
            --glass-bg: rgba(255, 255, 255, 0.9);
            --glass-border: rgba(79, 70, 229, 0.08);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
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

        /* Page Loader */
        .page-loader {
            position: fixed;
            inset: 0;
            background: #ffffff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 15px var(--primary-glow), 0 0 30px rgba(79, 70, 229, 0.15);
                transform: scale(1);
            }

            50% {
                box-shadow: 0 0 25px var(--primary-glow), 0 0 50px rgba(79, 70, 229, 0.25);
                transform: scale(1.05);
            }
        }

        /* Page Content Animation */
        .page-content-animate {
            opacity: 0;
            transform: translateY(15px) scale(0.98);
            animation: pageEnter 0.5s var(--transition-smooth) forwards;
        }

        @keyframes pageEnter {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .stagger-1 {
            animation-delay: 0.08s;
        }

        .stagger-2 {
            animation-delay: 0.16s;
        }

        .stagger-3 {
            animation-delay: 0.24s;
        }

        .stagger-4 {
            animation-delay: 0.32s;
        }

        .stagger-5 {
            animation-delay: 0.40s;
        }

        .stagger-6 {
            animation-delay: 0.48s;
        }

        /* Navbar */
        .navbar-admin {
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

        .navbar-admin .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        .navbar-admin .logo i {
            font-size: 1.4rem;
            color: var(--primary);
        }

        .navbar-admin .search-box {
            max-width: 300px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            padding: 0.45rem 1rem;
            font-size: 0.875rem;
            color: var(--text-primary);
            transition: all 0.25s var(--transition-smooth);
        }

        .navbar-admin .search-box::placeholder {
            color: var(--text-muted);
        }

        .navbar-admin .search-box:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: var(--bg-card);
        }

        .navbar-admin .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 25%, #06b6d4 50%, #6366f1 75%, #4f46e5 100%);
            background-size: 300% 300%;
            animation:
                avatarFloat 4s ease-in-out infinite,
                avatarGradient 6s ease infinite,
                avatarGlow 3s ease-in-out infinite;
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

        .navbar-admin .avatar::before {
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

        .navbar-admin .avatar::after {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            background-size: 200% 200%;
            animation: avatarRingRotate 4s linear infinite reverse;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .navbar-admin .avatar:hover::after {
            opacity: 0.5;
            filter: blur(5px);
        }

        .navbar-admin .avatar:hover {
            animation-play-state: paused;
            transform: scale(1.12) rotate(0deg);
            box-shadow: 0 0 28px var(--primary-glow), 0 0 50px rgba(6, 182, 212, 0.2);
        }

        /* Avatar — Slow floating up/down drift */
        @keyframes avatarFloat {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            25% {
                transform: translateY(-3px) rotate(1.5deg);
            }

            50% {
                transform: translateY(0px) rotate(0deg);
            }

            75% {
                transform: translateY(2px) rotate(-1deg);
            }
        }

        /* Avatar — Gradient color shift */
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

        /* Avatar — Glow pulse */
        @keyframes avatarGlow {

            0%,
            100% {
                box-shadow: 0 0 10px rgba(79, 70, 229, 0.25), 0 0 20px rgba(79, 70, 229, 0.1);
            }

            50% {
                box-shadow: 0 0 18px rgba(79, 70, 229, 0.4), 0 0 35px rgba(6, 182, 212, 0.15);
            }
        }

        /* Avatar — Ring rotation */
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

        .navbar-admin .dropdown-toggle::after {
            display: none;
        }

        /* Greeting Text */
        .greeting-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            transition: all 0.3s var(--transition-smooth);
        }

        .greeting-text.typing {
            animation: gradient-shift 3s ease infinite;
            background-size: 200% 200%;
        }

        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .greeting-text.glow {
            text-shadow: 0 0 20px var(--primary-glow);
        }

        .greeting-text:hover {
            transform: scale(1.02);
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
            color: white;
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        .sidebar .nav-link i {
            font-size: 1.15rem;
            opacity: 0.9;
            transition: transform 0.25s var(--transition-smooth);
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s var(--transition-smooth);
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 4px 0 25px rgba(0, 0, 0, 0.15);
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(2px);
                z-index: 1015;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .sidebar-overlay.show {
                display: block;
                opacity: 1;
            }
        }

        /* Main Content */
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

        /* Page Title */
        .page-title {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .page-title h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .page-title .subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        /* KPI Cards */
        .kpi-card {
            background: var(--bg-card);
            border-radius: 14px;
            padding: 1.25rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.35s var(--transition-smooth);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(15px);
        }

        .kpi-card.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg), 0 0 25px var(--primary-glow);
            border-color: rgba(79, 70, 229, 0.2);
        }

        .kpi-card:hover::before {
            opacity: 1;
        }

        .kpi-card .icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            transition: all 0.3s var(--transition-smooth);
        }

        .kpi-card:hover .icon-wrap {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 0 18px var(--primary-glow);
            transform: scale(1.05) rotate(2deg);
        }

        .kpi-card .value {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            font-feature-settings: 'tnum';
            transition: all 0.3s ease;
        }

        .kpi-card:hover .value {
            color: var(--primary);
        }

        .kpi-card .label {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Content Cards */
        .content-card {
            background: var(--bg-card);
            border-radius: 14px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: all 0.35s var(--transition-smooth);
            opacity: 0;
            transform: translateY(15px);
        }

        .content-card.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .content-card:hover {
            box-shadow: var(--shadow-lg), 0 0 20px rgba(79, 70, 229, 0.08);
            border-color: rgba(79, 70, 229, 0.15);
            transform: translateY(-2px);
        }

        .content-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-primary);
        }

        /* ============================================
           ACTIVITY CARD — Premium SaaS Style
           ============================================ */
        .activity-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8faff 40%, #f0f4ff 100%);
            border-radius: 20px;
            border: 1px solid rgba(79, 70, 229, 0.08);
            box-shadow:
                0 1px 3px rgba(79, 70, 229, 0.04),
                0 4px 12px rgba(79, 70, 229, 0.06),
                0 12px 28px rgba(79, 70, 229, 0.08);
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .activity-card.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .activity-card:hover {
            box-shadow:
                0 2px 6px rgba(79, 70, 229, 0.06),
                0 8px 20px rgba(79, 70, 229, 0.1),
                0 20px 40px rgba(79, 70, 229, 0.12);
            border-color: rgba(79, 70, 229, 0.15);
            transform: translateY(-3px);
        }

        /* Card Header */
        .activity-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 1.75rem 1.25rem;
            border-bottom: 1px solid rgba(79, 70, 229, 0.06);
            gap: 1rem;
        }

        .activity-header-left {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }

        .activity-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.12) 0%, rgba(6, 182, 212, 0.1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--primary);
            flex-shrink: 0;
            transition: all 0.3s var(--transition-smooth);
        }

        .activity-card:hover .activity-icon-wrap {
            background: var(--gradient-primary);
            color: #fff;
            box-shadow: 0 4px 14px var(--primary-glow);
            transform: scale(1.05) rotate(3deg);
        }

        .activity-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 0.15rem;
            letter-spacing: -0.01em;
        }

        .activity-subtitle {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin: 0;
            font-weight: 500;
        }

        /* Total Badge */
        .activity-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(6, 182, 212, 0.06) 100%);
            border-radius: 14px;
            padding: 0.6rem 1.1rem;
            min-width: 56px;
            flex-shrink: 0;
            transition: all 0.3s var(--transition-smooth);
        }

        .activity-card:hover .activity-badge {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.14) 0%, rgba(6, 182, 212, 0.1) 100%);
        }

        .activity-badge-value {
            font-size: 1.35rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            font-feature-settings: 'tnum';
        }

        .activity-badge-label {
            font-size: 0.65rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Card Body */
        .activity-body {
            padding: 0.75rem 1.75rem 1.5rem;
        }

        /* Each Day Row */
        .activity-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.55rem 0.75rem;
            border-radius: 10px;
            transition: all 0.25s var(--transition-smooth);
            opacity: 0;
            transform: translateX(-12px);
        }

        .activity-row.animate-in {
            opacity: 1;
            transform: translateX(0);
        }

        .activity-row:hover {
            background: rgba(79, 70, 229, 0.04);
        }

        /* Day label — dual display */
        .activity-day {
            width: 50px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .activity-day-short {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1;
        }

        .activity-day-full {
            font-size: 0.65rem;
            color: var(--text-muted);
            font-weight: 500;
            line-height: 1.4;
        }

        /* Progress track */
        .activity-progress-track {
            flex: 1;
            height: 13px;
            background: rgba(79, 70, 229, 0.06);
            border-radius: 999px;
            overflow: hidden;
            position: relative;
        }

        /* Progress fill — animated gradient */
        .activity-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #4f46e5 0%, #6366f1 30%, #06b6d4 70%, #22d3ee 100%);
            background-size: 200% 100%;
            border-radius: 999px;
            transition: width 1.2s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
        }

        .activity-progress-fill.animated {
            animation: progressGradientShift 3s ease infinite;
        }

        @keyframes progressGradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Shimmer overlay */
        .activity-progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg,
                    transparent 0%,
                    rgba(255, 255, 255, 0.35) 40%,
                    rgba(255, 255, 255, 0.5) 50%,
                    rgba(255, 255, 255, 0.35) 60%,
                    transparent 100%);
            animation: activityShimmer 2.5s ease-in-out infinite;
            border-radius: inherit;
        }

        @keyframes activityShimmer {
            0% {
                transform: translateX(-150%);
            }

            100% {
                transform: translateX(150%);
            }
        }

        /* Hover glow on progress */
        .activity-row:hover .activity-progress-fill {
            filter: brightness(1.12);
            box-shadow: 0 0 10px rgba(79, 70, 229, 0.25), 0 0 20px rgba(6, 182, 212, 0.15);
        }

        .activity-row:hover .activity-progress-track {
            background: rgba(79, 70, 229, 0.1);
        }

        /* Count value */
        .activity-count {
            width: 44px;
            text-align: right;
            font-size: 0.9rem;
            font-weight: 600;
            font-feature-settings: 'tnum';
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .activity-row:hover .activity-count {
            transform: scale(1.1);
        }

        /* Responsive tweaks */
        @media (max-width: 767.98px) {
            .activity-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
                padding: 1.25rem 1.25rem 1rem;
            }

            .activity-badge {
                flex-direction: row;
                gap: 0.5rem;
                padding: 0.4rem 0.9rem;
            }

            .activity-body {
                padding: 0.5rem 1.25rem 1.25rem;
            }

            .activity-row {
                gap: 0.65rem;
                padding: 0.45rem 0.5rem;
            }

            .activity-day {
                width: 42px;
            }

            .activity-count {
                width: 36px;
                font-size: 0.8rem;
            }

            .activity-progress-track {
                height: 11px;
            }
        }

        /* Quick Actions */
        .quick-action {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            background: var(--bg-card);
            border-radius: 14px;
            border: 1px solid var(--border-color);
            text-decoration: none;
            color: inherit;
            transition: all 0.35s var(--transition-smooth);
            position: relative;
            opacity: 0;
            transform: translateY(15px);
        }

        .quick-action.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .quick-action:hover {
            background: var(--bg-card-hover);
            border-color: rgba(79, 70, 229, 0.2);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg), 0 0 20px var(--primary-glow);
        }

        .quick-action .icon-box {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            transition: all 0.3s var(--transition-smooth);
            flex-shrink: 0;
        }

        .quick-action:hover .icon-box {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 0 18px var(--primary-glow);
            transform: scale(1.08) rotate(4deg);
        }

        .quick-action .text {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: color 0.25s ease;
        }

        .quick-action:hover .text {
            color: var(--primary);
        }

        .quick-action .sub {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Buttons */
        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            box-shadow: 0 4px 12px var(--primary-glow);
            transition: all 0.3s var(--transition-smooth);
        }

        .btn-primary-custom:hover {
            box-shadow: 0 6px 20px var(--primary-glow);
            transform: translateY(-2px);
        }

        .btn-primary-custom:active {
            transform: translateY(0) scale(0.98);
        }

        /* Footer */
        .admin-footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 2rem;
        }

        /* Mobile Menu */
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

            .navbar-admin .search-box {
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

        /* Dropdown */
        .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
            border-radius: 10px;
            padding: 0.5rem;
        }

        .dropdown-item {
            color: var(--text-secondary);
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: rgba(79, 70, 229, 0.08);
            color: var(--primary);
        }

        .dropdown-item.text-danger:hover {
            background: rgba(239, 68, 68, 0.08);
            color: #dc2626;
        }
    </style>
</head>

<body>
    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-logo"><i class="bi bi-robot"></i></div>
    </div>

    <!-- Sidebar overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Top Navbar -->
    <nav class="navbar-admin navbar px-3">
        <div class="d-flex align-items-center w-100">
            <button class="btn-sidebar-toggle me-2" type="button" id="sidebarToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <a class="logo text-decoration-none me-3" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-robot"></i>
                <span>EduVN AI — Admin</span>
            </a>
            <div class="dropdown ms-auto">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown">
                    <div class="avatar me-2">
                        {{ strtoupper(mb_substr(session('user_name', 'Admin'), 0, 1)) }}
                    </div>
                    <span class="fw-semibold text-dark d-none d-sm-inline greeting-text" id="greetingText">
                        Xin chào, {{ session('user_name', 'Admin') }}</span>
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
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                href="{{ route('admin.users.index') }}">
                <i class="bi bi-people-fill"></i><span>Quản lý người dùng</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}"
                href="{{ route('admin.assignments.index') }}">
                <i class="bi bi-journal-check"></i><span>Duyệt bài tập</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.statistics.*') ? 'active' : '' }}"
                href="{{ route('admin.statistics.index') }}">
                <i class="bi bi-graph-up"></i><span>Thống kê & Báo cáo</span>
            </a>
            <a class="nav-link" href="{{ route('profile.show') }}">
                <i class="bi bi-person-circle"></i><span>Hồ sơ</span>
            </a>
        </nav>
    </aside>

    <!-- Main content -->
    <main class="main-content page-content-animate">
        @yield('content')
        <footer class="admin-footer">© 2026 EduVN AI — Admin Dashboard</footer>
    </main>

    <!-- Modals Stack -->
    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts Stack -->
    @stack('scripts')

    <script>
        // ============================================
        // PAGE LOAD ANIMATIONS
        // ============================================
        document.addEventListener('DOMContentLoaded', function () {
            // Hide page loader
            const loader = document.getElementById('pageLoader');
            setTimeout(() => {
                loader.classList.add('hidden');
            }, 600);

            // Initialize animations after loader
            setTimeout(() => {
                initCardAnimations();
                initGreetingAnimation();
                initActivityAnimation();
                initScrollReveal();
            }, 700);
        });

        // ============================================
        // CARD STAGGER ANIMATION ON LOAD
        // ============================================
        function initCardAnimations() {
            const cards = document.querySelectorAll('.kpi-card, .content-card, .quick-action, .activity-card');

            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-in');
                }, 100 + (index * 80));
            });
        }

        // ============================================
        // GREETING ANIMATION (SPECIAL EFFECTS)
        // ============================================
        function initGreetingAnimation() {
            const greetingText = document.getElementById('greetingText');
            if (!greetingText) return;

            const originalText = greetingText.textContent;
            const userName = originalText.replace('Xin chào, ', '').trim();

            let charIndex = 0;
            greetingText.textContent = '';
            greetingText.classList.add('typing');

            function typeText() {
                if (charIndex < userName.length) {
                    greetingText.textContent += userName.charAt(charIndex);
                    charIndex++;
                    setTimeout(typeText, 60);
                } else {
                    setTimeout(() => {
                        greetingText.classList.add('glow');
                    }, 400);
                }
            }

            setTimeout(typeText, 500);
        }

        // ============================================
        // ACTIVITY CARD ANIMATION — Premium SaaS
        // ============================================
        function initActivityAnimation() {
            // Animate rows with stagger
            const rows = document.querySelectorAll('.activity-row');
            rows.forEach((row, index) => {
                setTimeout(() => {
                    row.classList.add('animate-in');
                }, 900 + (index * 100));
            });

            // Animate progress bars from 0 → target
            const progressBars = document.querySelectorAll('.activity-progress-fill');
            progressBars.forEach((bar, index) => {
                const targetWidth = bar.getAttribute('data-width');
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = targetWidth + '%';
                    // Add gradient shift animation after fill completes
                    setTimeout(() => {
                        bar.classList.add('animated');
                    }, 1200);
                }, 1000 + (index * 120));
            });

            // Count-up animation for individual counts
            const countElements = document.querySelectorAll('.activity-count');
            countElements.forEach((el, index) => {
                const target = parseInt(el.getAttribute('data-count')) || 0;
                setTimeout(() => {
                    animateCountUp(el, target, 800);
                }, 1100 + (index * 120));
            });

            // Count-up animation for the total badge
            const badgeValue = document.querySelector('.activity-badge-value');
            if (badgeValue) {
                const badgeTarget = parseInt(badgeValue.getAttribute('data-count')) || 0;
                setTimeout(() => {
                    animateCountUp(badgeValue, badgeTarget, 1200);
                }, 1200);
            }
        }

        // Smooth count-up helper with ease-out cubic
        function animateCountUp(element, target, duration) {
            if (target === 0) { element.textContent = '0'; return; }
            const startTime = performance.now();
            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(eased * target);
                element.textContent = current;
                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    element.textContent = target;
                }
            }
            requestAnimationFrame(update);
        }

        // ============================================
        // SCROLL REVEAL ANIMATION
        // ============================================
        function initScrollReveal() {
            const reveals = document.querySelectorAll('.reveal');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -30px 0px'
            });

            reveals.forEach(el => observer.observe(el));
        }

        // ============================================
        // SIDEBAR TOGGLE
        // ============================================
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        });

        document.getElementById('sidebarOverlay').addEventListener('click', function () {
            document.getElementById('sidebar').classList.remove('show');
            this.classList.remove('show');
        });

        // Password Toggle
        document.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetSelector = this.getAttribute('data-target');
                const input = document.querySelector(targetSelector);
                if (!input) return;
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); }
                } else {
                    input.type = 'password';
                    if (icon) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); }
                }
            });
        });
    </script>
</body>


</html>