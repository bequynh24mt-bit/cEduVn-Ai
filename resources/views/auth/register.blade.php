<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ============================================
           COLOR PALETTE - Premium SaaS AI
           ============================================ */
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --primary-light: #60a5fa;
            --accent-cyan: #06b6d4;
            --accent-violet: #8b5cf6;
            --accent-emerald: #10b981;
            --accent-indigo: #4f46e5;
            --glass-bg: rgba(255, 255, 255, 0.72);
            --glass-border: rgba(255, 255, 255, 0.5);
            --glass-shadow: rgba(59, 130, 246, 0.12);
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
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 25%, #bae6fd 50%, #7dd3fc 100%);
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        /* ============================================
           BACKGROUND EFFECTS
           ============================================ */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(59, 130, 246, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* Gradient background animation */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(ellipse at 20% 20%, rgba(59, 130, 246, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(139, 92, 246, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(6, 182, 212, 0.04) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
            animation: bgShift 20s ease-in-out infinite alternate;
        }

        @keyframes bgShift {
            0% { opacity: 0.8; transform: scale(1); }
            100% { opacity: 1; transform: scale(1.05); }
        }

        /* ============================================
           FLOATING PARTICLES - Subtle & Elegant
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-cyan) 100%);
            border-radius: 50%;
            opacity: 0;
            animation: particleDrift 25s infinite ease-in-out;
        }

        .particle:nth-child(1) { left: 10%; top: 20%; width: 6px; height: 6px; animation-delay: 0s; }
        .particle:nth-child(2) { left: 25%; top: 70%; width: 8px; height: 8px; animation-delay: -5s; }
        .particle:nth-child(3) { left: 40%; top: 35%; width: 5px; height: 5px; animation-delay: -10s; }
        .particle:nth-child(4) { left: 60%; top: 55%; width: 7px; height: 7px; animation-delay: -15s; }
        .particle:nth-child(5) { left: 75%; top: 25%; width: 6px; height: 6px; animation-delay: -8s; }
        .particle:nth-child(6) { left: 85%; top: 65%; width: 5px; height: 5px; animation-delay: -3s; }

        @keyframes particleDrift {
            0%, 100% { 
                transform: translate(0, 0) scale(1); 
                opacity: 0;
            }
            10% { opacity: 0.4; }
            50% { 
                transform: translate(30px, -20px) scale(1.5); 
                opacity: 0.6;
            }
            90% { opacity: 0.4; }
        }

        /* ============================================
           BLOB GLOW EFFECTS - Premium & Subtle
           ============================================ */
        .blob-glow {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(60px);
            animation: blobFloat 20s ease-in-out infinite;
        }

        .blob-glow-1 {
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0.1) 40%, transparent 70%);
            top: -20%;
            left: -15%;
            animation-delay: 0s;
        }

        .blob-glow-2 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, rgba(139, 92, 246, 0.08) 40%, transparent 70%);
            bottom: -10%;
            right: -10%;
            animation-delay: -7s;
        }

        .blob-glow-3 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.12) 0%, rgba(6, 182, 212, 0.06) 40%, transparent 70%);
            top: 40%;
            left: 45%;
            animation-delay: -14s;
        }

        .blob-glow-4 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 40%, transparent 70%);
            bottom: 20%;
            left: 5%;
            animation-delay: -10s;
        }

        .blob-glow-5 {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.12) 0%, rgba(79, 70, 229, 0.05) 40%, transparent 70%);
            top: 5%;
            right: 20%;
            animation-delay: -5s;
        }

        @keyframes blobFloat {
            0%, 100% { 
                transform: translate(0, 0) scale(1) rotate(0deg); 
                opacity: 0.7;
            }
            33% { 
                transform: translate(20px, -15px) scale(1.05) rotate(3deg); 
                opacity: 0.9;
            }
            66% { 
                transform: translate(-15px, 10px) scale(0.95) rotate(-3deg); 
                opacity: 0.6;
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
           AUTH CARD - Premium Glassmorphism
           ============================================ */
        .auth-card {
            background: var(--glass-bg);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            box-shadow: 
                0 40px 80px -20px var(--glass-shadow),
                0 0 0 1px rgba(255,255,255,0.4) inset,
                0 2px 4px rgba(0, 0, 0, 0.02),
                0 8px 24px rgba(59, 130, 246, 0.08);
            overflow: hidden;
            max-width: 980px;
            width: 100%;
            
            /* Premium entrance animation */
            opacity: 0;
            transform: translateY(50px) scale(0.98);
            animation: cardReveal 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: 0.2s;
        }

        @keyframes cardReveal {
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        /* ============================================
           AUTH LEFT PANEL
           ============================================ */
        .auth-left {
            background: linear-gradient(145deg, #2563eb 0%, #1d4ed8 40%, #1e40af 100%);
            padding: 3rem 2.5rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(ellipse at 0% 0%, rgba(255,255,255,0.12) 0%, transparent 50%),
                radial-gradient(ellipse at 100% 100%, rgba(6, 182, 212, 0.15) 0%, transparent 40%),
                radial-gradient(ellipse at 50% 50%, rgba(139, 92, 246, 0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 150px;
            background: linear-gradient(to top, rgba(0,0,0,0.15), transparent);
            pointer-events: none;
        }

        .auth-left > * {
            position: relative;
            z-index: 1;
        }

        .auth-left .brand {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            margin-bottom: 0.5rem;
            opacity: 0;
            transform: translateX(-25px);
            animation: elementSlide 0.7s ease forwards;
            animation-delay: 0.6s;
        }

        @keyframes elementSlide {
            to { opacity: 1; transform: translateX(0); }
        }

        .auth-left .brand-sub {
            font-size: 0.95rem;
            opacity: 0;
            animation: elementFade 0.6s ease forwards;
            animation-delay: 0.7s;
        }

        @keyframes elementFade {
            to { opacity: 0.9; }
        }

        .auth-left .desc {
            font-size: 1rem;
            line-height: 1.7;
            margin: 2rem 0;
            opacity: 0;
            transform: translateY(15px);
            animation: elementRise 0.6s ease forwards;
            animation-delay: 0.8s;
        }

        @keyframes elementRise {
            to { opacity: 0.95; transform: translateY(0); }
        }

        .auth-left .benefits {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .auth-left .benefits li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            opacity: 0;
            transform: translateX(-20px);
            animation: elementSlide 0.5s ease forwards;
        }

        .auth-left .benefits li:nth-child(1) { animation-delay: 0.9s; }
        .auth-left .benefits li:nth-child(2) { animation-delay: 1s; }
        .auth-left .benefits li:nth-child(3) { animation-delay: 1.1s; }

        .auth-left .benefits li i {
            color: #bfdbfe;
            font-size: 1.1rem;
        }

        .illustration-box {
            width: 140px;
            height: 140px;
            margin-top: 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
            opacity: 0;
            transform: translateY(30px) scale(0.9);
            animation: elementPop 0.8s cubic-bezier(0.34, 1.5, 0.64, 1) forwards;
            animation-delay: 1.3s;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes elementPop {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .illustration-box:hover {
            transform: translateY(-5px) scale(1.03);
            background: rgba(255, 255, 255, 0.15);
        }

        .illustration-box i {
            font-size: 3.5rem;
            opacity: 0.95;
        }

        /* ============================================
           AUTH RIGHT PANEL
           ============================================ */
        .auth-right {
            padding: 3rem 2.5rem;
            position: relative;
            background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 100%);
        }

        .auth-right h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 0.3rem;
            opacity: 0;
            transform: translateY(20px);
            animation: elementRise 0.5s ease forwards;
            animation-delay: 0.7s;
        }

        .auth-right .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(20px);
            animation: elementRise 0.5s ease forwards;
            animation-delay: 0.8s;
        }

        .auth-right form {
            opacity: 0;
            transform: translateY(30px);
            animation: formReveal 0.7s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            animation-delay: 0.9s;
        }

        @keyframes formReveal {
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-right form .mb-3 {
            opacity: 0;
            transform: translateX(-15px);
            animation: fieldReveal 0.4s ease forwards;
        }

        .auth-right form .mb-3:nth-child(1) { animation-delay: 1s; }
        .auth-right form .mb-3:nth-child(2) { animation-delay: 1.05s; }
        .auth-right form .mb-3:nth-child(3) { animation-delay: 1.1s; }
        .auth-right form .mb-3:nth-child(4) { animation-delay: 1.15s; }
        .auth-right form .mb-3:nth-child(5) { animation-delay: 1.2s; }
        .auth-right form .mb-3:nth-child(6) { animation-delay: 1.25s; }
        .auth-right form .mb-3:nth-child(7) { animation-delay: 1.3s; }

        @keyframes fieldReveal {
            to { opacity: 1; transform: translateX(0); }
        }

        .auth-right form .d-grid {
            opacity: 0;
            transform: translateY(15px);
            animation: elementRise 0.4s ease forwards;
            animation-delay: 1.4s;
        }

        .auth-right form > p {
            opacity: 0;
            animation: elementFade 0.4s ease forwards;
            animation-delay: 1.5s;
        }

        .btn-home {
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            opacity: 0;
            transform: translateX(-15px);
            animation: elementSlide 0.4s ease forwards;
            animation-delay: 0.5s;
        }

        .btn-home:hover { 
            color: #bfdbfe; 
            transform: translateX(3px);
        }

        /* ============================================
           FORM ELEMENTS - Premium
           ============================================ */
        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 0.875rem;
            display: block;
            margin-bottom: 0.5rem;
            letter-spacing: 0.01em;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.8rem 1rem;
            border: 1.5px solid rgba(203, 213, 225, 0.6);
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12), 0 4px 12px rgba(59, 130, 246, 0.08);
            background: #fff;
            transform: translateY(-1px);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        /* ============================================
           BUTTONS - Premium
           ============================================ */
        .btn-primary-custom {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
            border: none;
            border-radius: 14px;
            padding: 0.9rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 4px 16px rgba(59, 130, 246, 0.3),
                inset 0 1px 0 rgba(255,255,255,0.15);
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 8px 25px rgba(59, 130, 246, 0.4),
                inset 0 1px 0 rgba(255,255,255,0.2);
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        /* ============================================
           ALERTS
           ============================================ */
        .alert {
            opacity: 0;
            transform: translateY(-10px);
            animation: alertReveal 0.4s ease forwards;
        }

        @keyframes alertReveal {
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-danger {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            border: 1px solid #fecaca;
            border-radius: 14px;
            color: #b91c1c;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.1);
        }

        /* ============================================
           AUTH FOOTER
           ============================================ */
        .auth-footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            color: #64748b;
            position: relative;
            z-index: 1;
            opacity: 0;
            animation: elementFade 0.5s ease forwards;
            animation-delay: 1.6s;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            color: var(--primary-dark);
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 767.98px) {
            .auth-left { display: none; }
            .auth-right { padding: 2rem 1.5rem; }
            .auth-card { border-radius: 24px; }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .particle, .blob-glow, body::after, .auth-card, .auth-right form, 
            .auth-right h2, .auth-right .subtitle, .auth-left .brand, 
            .auth-left .brand-sub, .auth-left .desc, .auth-left .benefits li, 
            .illustration-box, .btn-home, .auth-right form .mb-3, 
            .auth-right form .d-grid, .auth-right form > p, .auth-footer, 
            .alert {
                animation: none !important;
                transition: opacity 0.3s ease !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }

        /* Password Toggle */
        .input-group-text {
            background: rgba(255, 255, 255, 0.8);
            border-left: none;
        }

        .input-group .form-control {
            border-radius: 12px 0 0 12px;
        }

        .toggle-password-btn {
            border: none;
            background: transparent;
            color: #64748b;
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
    <!-- Floating Particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Blob Glow Effects -->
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
                    <p class="desc">Đăng ký tài khoản để bắt đầu hành trình học tập cùng AI và truy cập kho tài liệu phong phú.</p>
                    <ul class="benefits">
                        <li><i class="bi bi-check-circle-fill"></i> Tạo tài khoản miễn phí</li>
                        <li><i class="bi bi-check-circle-fill"></i> Tham gia lớp học nhanh chóng</li>
                        <li><i class="bi bi-check-circle-fill"></i> Hỗ trợ học tập 24/7</li>
                    </ul>
                    <div class="illustration-box">
                        <i class="bi bi-person-plus"></i>
                    </div>
                </div>
                <div class="col-lg-7 auth-right">
                    <a href="{{ url('/') }}" class="btn-home d-lg-none" style="color: #64748b;">
                        <i class="bi bi-arrow-left"></i> Trang chủ
                    </a>
                    <h2>Đăng ký</h2>
                    <p class="subtitle">Tạo tài khoản mới</p>

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Họ và tên</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nhập họ và tên">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Nhập tên đăng nhập">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="school" class="form-label">Trường</label>
                            <input type="text" class="form-control @error('school') is-invalid @enderror" id="school" name="school" value="{{ old('school') }}" placeholder="VD: THCS Định Hoà">
                            @error('school')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="class" class="form-label">Lớp</label>
                            <input type="text" class="form-control @error('class') is-invalid @enderror" id="class" name="class" value="{{ old('class') }}" placeholder="VD: 10A1">
                            @error('class')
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
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu">
                                <span class="input-group-text">
                                    <button type="button" class="toggle-password-btn" data-target="#password_confirmation">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" {{ old('terms') ? 'checked' : '' }}>
                                <label class="form-check-label" for="terms">Tôi đồng ý <a href="{{ route('terms') }}" rel="noopener">điều khoản sử dụng</a></label>
                                @error('terms')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-primary-custom">Tạo tài khoản</button>
                        </div>
                        <p class="text-center mb-0">
                            <span class="text-muted">Đã có tài khoản?</span>
                            <a href="{{ route('login') }}">Đăng nhập</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="auth-footer">
        © 2026 EduVN AI — Tin học trẻ
    </footer>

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
