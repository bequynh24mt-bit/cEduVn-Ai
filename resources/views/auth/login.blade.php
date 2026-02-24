<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ============================================
           COLOR PALETTE - SaaS AI Premium
           ============================================ */
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --primary-light: #60a5fa;
            --accent-cyan: #06b6d4;
            --accent-violet: #8b5cf6;
            --accent-emerald: #10b981;
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(59, 130, 246, 0.2);
        }

        * { 
            box-sizing: border-box; 
            margin: 0;
            padding: 0;
        }

        html {
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 30%, #bfdbfe 60%, #93c5fd 100%);
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        /* ============================================
           BACKGROUND EFFECTS - Grid Pattern
           ============================================ */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(59, 130, 246, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.04) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 0;
        }

        /* ============================================
           FLOATING PARTICLES - Enhanced Visibility
           ============================================ */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            background: linear-gradient(135deg, var(--primary), var(--accent-cyan), var(--accent-violet));
            border-radius: 50%;
            opacity: 0.5;
            animation: particleFloat 16s infinite ease-in-out;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
        }

        .particle:nth-child(1) { 
            left: 8%; top: 15%; 
            width: 12px; height: 12px;
            animation-delay: 0s; 
            animation-duration: 18s;
        }
        .particle:nth-child(2) { 
            left: 20%; top: 75%; 
            width: 16px; height: 16px;
            animation-delay: -3s; 
            animation-duration: 22s;
            background: linear-gradient(135deg, var(--accent-violet), var(--accent-cyan));
        }
        .particle:nth-child(3) { 
            left: 35%; top: 30%; 
            width: 10px; height: 10px;
            animation-delay: -6s; 
            animation-duration: 20s;
        }
        .particle:nth-child(4) { 
            left: 55%; top: 60%; 
            width: 8px; height: 8px;
            animation-delay: -9s; 
            animation-duration: 24s;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-emerald));
        }
        .particle:nth-child(5) { 
            left: 70%; top: 20%; 
            width: 14px; height: 14px;
            animation-delay: -12s; 
            animation-duration: 19s;
            background: linear-gradient(135deg, var(--primary), var(--accent-violet));
        }
        .particle:nth-child(6) { 
            left: 82%; top: 70%; 
            width: 11px; height: 11px;
            animation-delay: -2s; 
            animation-duration: 21s;
        }
        .particle:nth-child(7) { 
            left: 3%; top: 45%; 
            width: 9px; height: 9px;
            animation-delay: -5s; 
            animation-duration: 23s;
            background: linear-gradient(135deg, var(--accent-emerald), var(--primary-light));
        }
        .particle:nth-child(8) { 
            left: 88%; top: 35%; 
            width: 13px; height: 13px;
            animation-delay: -8s; 
            animation-duration: 17s;
            background: linear-gradient(135deg, var(--accent-violet), var(--primary));
        }

        @keyframes particleFloat {
            0%, 100% { 
                transform: translate(0, 0) rotate(0deg) scale(1); 
                opacity: 0.5;
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
            }
            20% { 
                transform: translate(40px, -40px) rotate(72deg) scale(1.3); 
                opacity: 0.7;
                box-shadow: 0 0 35px rgba(59, 130, 246, 0.6);
            }
            40% { 
                transform: translate(-30px, 30px) rotate(144deg) scale(0.9); 
                opacity: 0.3;
                box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
            }
            60% { 
                transform: translate(50px, 15px) rotate(216deg) scale(1.2); 
                opacity: 0.6;
                box-shadow: 0 0 30px rgba(59, 130, 246, 0.5);
            }
            80% { 
                transform: translate(-20px, -25px) rotate(288deg) scale(1.1); 
                opacity: 0.4;
                box-shadow: 0 0 25px rgba(59, 130, 246, 0.4);
            }
        }

        /* ============================================
           BLOB GLOW EFFECTS - BIGGER & MORE VISIBLE
           ============================================ */
        .blob-glow {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(35px);
            animation: blobPulse 10s ease-in-out infinite;
        }

        .blob-glow-1 {
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.4) 0%, rgba(59, 130, 246, 0.25) 30%, rgba(59, 130, 246, 0.1) 50%, transparent 70%);
            top: -25%;
            left: -20%;
            animation-delay: 0s;
        }

        .blob-glow-2 {
            width: 750px;
            height: 750px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.35) 0%, rgba(139, 92, 246, 0.2) 30%, rgba(139, 92, 246, 0.08) 50%, transparent 70%);
            bottom: -15%;
            right: -20%;
            animation-delay: -4s;
        }

        .blob-glow-3 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.35) 0%, rgba(6, 182, 212, 0.2) 30%, rgba(6, 182, 212, 0.08) 50%, transparent 70%);
            top: 30%;
            left: 35%;
            animation-delay: -8s;
        }

        .blob-glow-4 {
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.3) 0%, rgba(16, 185, 129, 0.18) 30%, rgba(16, 185, 129, 0.08) 50%, transparent 70%);
            bottom: 15%;
            left: -5%;
            animation-delay: -6s;
        }

        .blob-glow-5 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.3) 0%, rgba(59, 130, 246, 0.18) 30%, rgba(59, 130, 246, 0.08) 50%, transparent 70%);
            top: 0%;
            right: 5%;
            animation-delay: -10s;
        }

        @keyframes blobPulse {
            0%, 100% { 
                transform: scale(1) translate(0, 0) rotate(0deg); 
                opacity: 0.85;
            }
            25% { 
                transform: scale(1.2) translate(35px, -35px) rotate(90deg); 
                opacity: 1;
            }
            50% { 
                transform: scale(0.85) translate(-30px, 30px) rotate(180deg); 
                opacity: 0.65;
            }
            75% { 
                transform: scale(1.15) translate(25px, -20px) rotate(270deg); 
                opacity: 0.95;
            }
        }

        /* ============================================
           AUTH WRAPPER
           ============================================ */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            z-index: 1;
        }

        /* ============================================
           AUTH CARD - Enhanced Glassmorphism
           ============================================ */
        .auth-card {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: 
                0 30px 60px -12px rgba(59, 130, 246, 0.2),
                0 0 0 1px rgba(255,255,255,0.6) inset,
                0 12px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 960px;
            width: 100%;
            
            /* Enhanced Animation */
            opacity: 0;
            transform: translateY(40px) scale(0.95);
            animation: cardEntrance 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            animation-delay: 0.15s;
        }

        @keyframes cardEntrance {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ============================================
           AUTH LEFT PANEL
           ============================================ */
        .auth-left {
            background: linear-gradient(165deg, #3b82f6 0%, #1d4ed8 50%, #1e40af 100%);
            padding: 2.5rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        /* Animated gradient overlay */
        .auth-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.15) 0%, transparent 30%),
                radial-gradient(circle at 80% 80%, rgba(6, 182, 212, 0.1) 0%, transparent 25%);
            pointer-events: none;
            animation: leftPanelShine 8s ease-in-out infinite;
        }

        @keyframes leftPanelShine {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(10%, 10%); }
        }

        .auth-left .brand {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
            position: relative;
            /* Brand animation */
            opacity: 0;
            transform: translateX(-20px);
            animation: slideInLeft 0.5s ease forwards;
            animation-delay: 0.5s;
        }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .auth-left .brand-sub {
            font-size: 0.9rem;
            opacity: 0.9;
            position: relative;
            opacity: 0;
            animation: fadeIn 0.5s ease forwards;
            animation-delay: 0.6s;
        }

        @keyframes fadeIn {
            to { opacity: 0.9; }
        }

        .auth-left .desc {
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 1.5rem 0;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeInUp 0.5s ease forwards;
            animation-delay: 0.7s;
            position: relative;
        }

        @keyframes fadeInUp {
            to {
                opacity: 0.95;
                transform: translateY(0);
            }
        }

        .auth-left .benefits {
            list-style: none;
            padding: 0;
            margin: 0;
            position: relative;
        }

        .auth-left .benefits li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
            opacity: 0;
            transform: translateX(-15px);
            animation: slideInLeft 0.4s ease forwards;
        }

        .auth-left .benefits li:nth-child(1) { animation-delay: 0.8s; }
        .auth-left .benefits li:nth-child(2) { animation-delay: 0.9s; }
        .auth-left .benefits li:nth-child(3) { animation-delay: 1s; }

        .auth-left .benefits li i {
            color: #93c5fd;
            font-size: 1.1rem;
            animation: iconPop 0.4s ease forwards;
            animation-delay: 1.1s;
            opacity: 0;
            transform: scale(0);
        }

        @keyframes iconPop {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .illustration-box {
            width: 120px;
            height: 120px;
            margin-top: 1.5rem;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,0.2);
            position: relative;
            
            /* Enhanced animation */
            opacity: 0;
            transform: translateY(20px) scale(0.8);
            animation: illustrationEntrance 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            animation-delay: 1.2s;
        }

        @keyframes illustrationEntrance {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .illustration-box:hover {
            transform: scale(1.08) rotate(5deg);
            background: rgba(255,255,255,0.2);
        }

        .illustration-box i {
            font-size: 3rem;
            opacity: 0.9;
            animation: robotFloat 3s ease-in-out infinite;
            animation-delay: 1.8s;
        }

        @keyframes robotFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* ============================================
           AUTH RIGHT PANEL
           ============================================ */
        .auth-right {
            padding: 2.5rem;
            position: relative;
        }

        .auth-right h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 0.25rem;
            opacity: 0;
            transform: translateY(15px);
            animation: fadeInUp 0.5s ease forwards;
            animation-delay: 0.6s;
        }

        .auth-right .subtitle {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: translateY(15px);
            animation: fadeInUp 0.5s ease forwards;
            animation-delay: 0.7s;
        }

        /* Form entrance animation */
        .auth-right form {
            opacity: 0;
            transform: translateY(25px);
            animation: formEntrance 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            animation-delay: 0.8s;
        }

        @keyframes formEntrance {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Input field animations */
        .auth-right form .mb-3 {
            opacity: 0;
            transform: translateX(-10px);
            animation: fieldEntrance 0.4s ease forwards;
        }

        .auth-right form .mb-3:nth-child(1) { animation-delay: 0.95s; }
        .auth-right form .mb-3:nth-child(2) { animation-delay: 1.05s; }
        .auth-right form .mb-3:nth-child(3) { animation-delay: 1.15s; }

        @keyframes fieldEntrance {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Button animation */
        .auth-right form .d-grid {
            opacity: 0;
            transform: translateY(10px);
            animation: fadeInUp 0.4s ease forwards;
            animation-delay: 1.25s;
        }

        .auth-right form p {
            opacity: 0;
            animation: fadeIn 0.4s ease forwards;
            animation-delay: 1.35s;
        }

        .btn-home {
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            position: relative;
            opacity: 0;
            transform: translateX(-10px);
            animation: slideInLeft 0.4s ease forwards;
            animation-delay: 0.4s;
        }

        .btn-home:hover { 
            color: var(--primary-light); 
            transform: translateX(5px);
        }

        /* ============================================
           FORM ELEMENTS
           ============================================ */
        .form-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 14px;
            padding: 0.75rem 1.1rem;
            border: 1.5px solid #e5e7eb;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 5px rgba(59, 130, 246, 0.2), 0 4px 15px rgba(59, 130, 246, 0.15);
            background: #fff;
            transform: translateY(-2px);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        /* ============================================
           BUTTONS - Enhanced
           ============================================ */
        .btn-primary-custom {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
            border: none;
            border-radius: 14px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 6px 20px rgba(59, 130, 246, 0.4),
                inset 0 1px 0 rgba(255,255,255,0.2);
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: skewX(-25deg);
            transition: left 0.5s ease;
            pointer-events: none;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 
                0 12px 30px rgba(59, 130, 246, 0.5),
                inset 0 1px 0 rgba(255,255,255,0.25);
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 50%, #2563eb 100%);
        }

        .btn-primary-custom:hover::before {
            left: 150%;
        }

        .btn-primary-custom:active {
            transform: translateY(-1px) scale(1);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-primary-custom::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-primary-custom:hover::after {
            opacity: 1;
        }

        /* ============================================
           ALERTS - Enhanced
           ============================================ */
        .alert {
            opacity: 0;
            transform: translateY(-10px);
            animation: alertSlide 0.4s ease forwards;
        }

        @keyframes alertSlide {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: 1px solid #6ee7b7;
            border-radius: 14px;
            color: #065f46;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.15);
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 1px solid #fca5a5;
            border-radius: 14px;
            color: #991b1b;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.15);
        }

        /* ============================================
           AUTH FOOTER
           ============================================ */
        .auth-footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            color: #6b7280;
            position: relative;
            z-index: 1;
            opacity: 0;
            animation: fadeIn 0.5s ease forwards;
            animation-delay: 1.5s;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
            position: relative;
        }

        .auth-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .auth-footer a:hover {
            color: var(--primary-dark);
        }

        .auth-footer a:hover::after {
            width: 100%;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 767.98px) {
            .auth-left { 
                display: none; 
            }
            .auth-right { 
                padding: 2rem 1.5rem; 
            }
            .auth-card {
                border-radius: 24px;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .particle,
            .blob-glow,
            .auth-card,
            .auth-right form,
            .auth-right h2,
            .auth-right .subtitle,
            .auth-left .brand,
            .auth-left .brand-sub,
            .auth-left .desc,
            .auth-left .benefits li,
            .auth-left .benefits li i,
            .illustration-box,
            .btn-home,
            .auth-right form .mb-3,
            .auth-right form .d-grid,
            .auth-right form p,
            .auth-footer,
            .alert,
            .illustration-box i {
                animation: none !important;
                transition: opacity 0.3s ease !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }

        /* Password Toggle */
        .input-group-text {
            background: rgba(255, 255, 255, 0.9);
            border-left: none;
        }

        .input-group .form-control {
            border-radius: 14px 0 0 14px;
        }

        .toggle-password-btn {
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            padding: 0;
            transition: all 0.25s ease;
        }

        .toggle-password-btn:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary);
            background: rgba(59, 130, 246, 0.1);
        }
    </style>
</head>
<body>
    <!-- Floating Particles - Enhanced -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Blob Glow Effects - BIGGER & MORE VISIBLE -->
    <div class="blob-glow blob-glow-1"></div>
    <div class="blob-glow blob-glow-2"></div>
    <div class="blob-glow blob-glow-3"></div>
    <div class="blob-glow blob-glow-4"></div>
    <div class="blob-glow blob-glow-5"></div>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="row g-0">
                <div class="col-lg-5 auth-left">
                    <a href="{{ url('/') }}" class="btn-home">
                        <i class="bi bi-arrow-left"></i> Trang chủ
                    </a>
                    <div class="brand">EduVN AI</div>
                    <div class="brand-sub">Nền tảng học tập thông minh</div>
                    <p class="desc">Đăng nhập để truy cập khoá học, bài tập và công cụ AI hỗ trợ học tập hiệu quả.</p>
                    <ul class="benefits">
                        <li><i class="bi bi-check-circle-fill"></i> Học mọi lúc, mọi nơi</li>
                        <li><i class="bi bi-check-circle-fill"></i> Bài tập cá nhân hoá</li>
                        <li><i class="bi bi-check-circle-fill"></i> Theo dõi tiến độ chi tiết</li>
                    </ul>
                    <div class="illustration-box">
                        <i class="bi bi-robot"></i>
                    </div>
                </div>
                <div class="col-lg-7 auth-right">
                    <a href="{{ url('/') }}" class="btn-home d-lg-none" style="color: #6c757d;">
                        <i class="bi bi-arrow-left"></i> Trang chủ
                    </a>
                    <h2>Đăng nhập</h2>
                    <p class="subtitle">Chào mừng trở lại</p>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if($errors->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $errors->first('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @elseif($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Nhập tên đăng nhập" autofocus>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mật khẩu</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Nhập mật khẩu">
                                <span class="input-group-text">
                                    <button type="button" class="toggle-password-btn" data-target="#password">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                </span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-primary-custom">Đăng nhập</button>
                        </div>
                        <p class="text-center mb-0">
                            <span class="text-muted">Chưa có tài khoản?</span>
                            <a href="{{ route('register') }}">Đăng ký</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-password-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const targetSelector = this.getAttribute('data-target');
                const input = document.querySelector(targetSelector);
                if (!input) return;
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) {
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                } else {
                    input.type = 'password';
                    if (icon) {
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    }
                }
            });
        });
    </script>
</body>
</html>
