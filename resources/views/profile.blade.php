<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ cá nhân | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           PROFILE PAGE — Indigo × Cyan AI Design
           ============================================ */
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
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: rgba(148, 163, 184, 0.12);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 10px 15px -3px rgba(79, 70, 229, 0.08), 0 4px 6px -2px rgba(79, 70, 229, 0.04);
            --shadow-glow: 0 0 20px rgba(79, 70, 229, 0.2);
            --transition-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-main);
            min-height: 100vh;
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

        /* Top Bar */
        .top-bar {
            height: 64px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: var(--shadow-sm);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo-text {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        .avatar-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 0 12px var(--primary-glow);
            transition: all 0.3s var(--transition-smooth);
        }

        .avatar-circle:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px var(--primary-glow);
        }

        /* Page Wrapper */
        .page-wrap {
            max-width: 1120px;
            margin: 1.5rem auto 2.5rem;
            padding: 0 1rem;
        }

        .page-header h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .page-header p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        /* Profile Card */
        .card-profile {
            border-radius: 20px;
            background: var(--bg-card);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: all 0.35s var(--transition-smooth);
        }

        .card-profile:hover {
            box-shadow: var(--shadow-lg), 0 0 25px rgba(79, 70, 229, 0.06);
            border-color: rgba(79, 70, 229, 0.12);
        }

        .profile-left {
            border-right: 1px solid var(--border-color);
            background: linear-gradient(180deg, rgba(79, 70, 229, 0.02) 0%, transparent 100%);
        }

        @media (max-width: 991.98px) {
            .profile-left {
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }
        }

        /* Role Badges */
        .role-badge {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.3rem 0.85rem;
            border-radius: 20px;
            letter-spacing: 0.3px;
        }

        .role-admin {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(79, 70, 229, 0.08) 100%);
            color: var(--primary);
            border: 1px solid rgba(79, 70, 229, 0.2);
        }

        .role-teacher {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(6, 182, 212, 0.08) 100%);
            color: #0891b2;
            border: 1px solid rgba(6, 182, 212, 0.2);
        }

        .role-student {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0.08) 100%);
            color: #6366f1;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        /* Section Title */
        .section-title {
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--border-color) 0%, transparent 100%);
        }

        /* Info Labels */
        .info-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.15rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        /* Form Controls */
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-primary);
        }

        .form-control,
        .form-select {
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            color: var(--text-primary);
            background: var(--bg-card);
            transition: all 0.3s var(--transition-smooth);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .form-control:disabled {
            background: rgba(79, 70, 229, 0.03);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .form-text {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Primary Gradient Button */
        .btn-primary-gradient {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            box-shadow: 0 4px 14px var(--primary-glow);
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.35s var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-primary-gradient:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px var(--primary-glow), 0 0 30px rgba(79, 70, 229, 0.15);
            color: #fff;
        }

        .btn-primary-gradient:active {
            transform: translateY(0) scale(0.98);
        }

        .btn-primary-gradient i {
            transition: transform 0.3s var(--transition-smooth);
        }

        .btn-primary-gradient:hover i {
            transform: scale(1.15);
        }

        /* Outline Password Button */
        .btn-change-password {
            background: transparent;
            color: var(--primary);
            border: 1.5px solid rgba(79, 70, 229, 0.2);
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.35s var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-change-password:hover {
            background: rgba(79, 70, 229, 0.08);
            border-color: var(--primary-light);
            color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
        }

        .btn-change-password:active {
            transform: translateY(0);
        }

        .btn-change-password i {
            transition: transform 0.3s var(--transition-smooth);
        }

        .btn-change-password:hover i {
            transform: scale(1.1) rotate(-5deg);
        }

        /* Back & Logout Buttons */
        .btn-back {
            background: rgba(79, 70, 229, 0.06);
            color: var(--primary);
            border: 1px solid rgba(79, 70, 229, 0.12);
            padding: 0.4rem 1rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-back:hover {
            background: rgba(79, 70, 229, 0.12);
            color: var(--primary-dark);
            transform: translateX(-3px);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.12);
        }

        .btn-back i {
            transition: transform 0.3s var(--transition-smooth);
        }

        .btn-back:hover i {
            transform: translateX(-2px);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.06);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.12);
            padding: 0.4rem 1rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
        }

        .btn-logout i {
            transition: transform 0.3s var(--transition-smooth);
        }

        .btn-logout:hover i {
            transform: translateX(2px);
        }

        /* Toggle Password */
        .input-group-text {
            background: rgba(79, 70, 229, 0.04);
            border: 1.5px solid var(--border-color);
            border-left: none;
            border-radius: 0 10px 10px 0;
            transition: all 0.3s ease;
        }

        .toggle-password-btn {
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.25s var(--transition-smooth);
        }

        .toggle-password-btn:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        .input-group .form-control {
            border-radius: 10px 0 0 10px;
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary-light);
            background: rgba(79, 70, 229, 0.08);
        }

        /* Alerts */
        .alert-custom {
            border-radius: 12px;
            border: none;
            border-left: 4px solid #10b981;
            background: rgba(16, 185, 129, 0.08);
            color: #065f46;
            font-weight: 500;
        }

        /* Divider */
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--border-color) 20%, var(--border-color) 80%, transparent 100%);
            margin: 1.25rem 0;
        }

        /* Footer */
        .footer {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.8rem;
            margin-top: 1.5rem;
        }

        /* Page load animation */
        .page-animate {
            opacity: 0;
            transform: translateY(15px);
            animation: fadeSlideIn 0.5s var(--transition-smooth) forwards;
        }

        .page-animate.delay-1 {
            animation-delay: 0.1s;
        }

        .page-animate.delay-2 {
            animation-delay: 0.2s;
        }

        .page-animate.delay-3 {
            animation-delay: 0.3s;
        }

        @keyframes fadeSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <header class="top-bar">
        <div class="container-fluid h-100">
            <div class="d-flex align-items-center justify-content-between h-100 px-3 px-md-4">
                <div class="d-flex align-items-center gap-2">
                    @php
                        $role = strtolower($user->role ?? 'student');
                        if ($role === 'student') {
                            $homeUrl = url('/student/home');
                        } elseif ($role === 'teacher') {
                            $homeUrl = url('/teacher');
                        } else {
                            $homeUrl = url('/admin');
                        }
                    @endphp
                    <a href="{{ $homeUrl }}" class="text-decoration-none d-flex align-items-center gap-2">
                        <span class="avatar-circle" style="width:32px;height:32px;font-size:.9rem;">
                            <i class="bi bi-robot"></i>
                        </span>
                        <span class="logo-text d-none d-sm-inline">EduVN AI</span>
                    </a>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="d-none d-sm-inline text-muted small">Xin chào,
                        {{ session('user_name', $user->name) }}</span>
                    <div class="avatar-circle">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="page-wrap">
        <div class="page-header mb-4 page-animate">
            <h1>Hồ sơ cá nhân</h1>
            <p>Quản lý thông tin tài khoản và bảo mật của bạn.</p>
        </div>

        <div class="card card-profile mb-3 page-animate delay-1">
            <div class="row g-0">
                <!-- Left column -->
                <div class="col-12 col-lg-4 profile-left">
                    <div class="p-4">
                        <div class="d-flex flex-column align-items-center text-center mb-3">
                            <div class="avatar-circle mb-2" style="width:80px;height:80px;font-size:2rem;">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                            <h2 class="h5 mb-1 fw-bold">
                                {{ $user->name }}
                            </h2>
                            <div class="text-muted small mb-2">{{ '@' . $user->username }}</div>
                            @php
                                $role = strtolower($user->role ?? 'student');
                                $roleLabel = $role === 'admin' ? 'Admin' : ($role === 'teacher' ? 'Teacher' : 'Student');
                                $roleClass = $role === 'admin' ? 'role-admin' : ($role === 'teacher' ? 'role-teacher' : 'role-student');
                            @endphp
                            <span class="role-badge {{ $roleClass }}">{{ $roleLabel }}</span>
                        </div>

                        <div class="mb-3">
                            <div class="section-title">Thông tin cơ bản</div>
                            <div class="info-label">Họ tên</div>
                            <div class="info-value">{{ $user->name }}</div>
                            <div class="info-label">Tên đăng nhập</div>
                            <div class="info-value">{{ $user->username }}</div>
                            @if(in_array($role, ['teacher', 'student']))
                                <div class="info-label">Lớp</div>
                                <div class="info-value">{{ $user->class ?? '—' }}</div>
                            @endif
                            <div class="info-label">Trường</div>
                            <div class="info-value">{{ $user->school ?? '—' }}</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            @php
                                if ($role === 'student') {
                                    $backUrl = url('/student/home');
                                } elseif ($role === 'teacher') {
                                    $backUrl = url('/teacher');
                                } else {
                                    $backUrl = url('/admin');
                                }
                            @endphp
                            <a href="{{ $backUrl }}" class="btn-back">
                                <i class="bi bi-arrow-left"></i> Quay lại
                            </a>
                            <a href="{{ route('logout') }}" class="btn-logout">
                                <i class="bi bi-box-arrow-right"></i> Đăng xuất
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right column -->
                <div class="col-12 col-lg-8">
                    <div class="p-4 p-lg-4">
                        {{-- Thông báo thành công --}}
                        @if(session('profile_success'))
                            <div class="alert alert-custom alert-dismissible fade show mb-3" role="alert">
                                <i class="bi bi-check-circle me-1"></i>{{ session('profile_success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if(session('password_success'))
                            <div class="alert alert-custom alert-dismissible fade show mb-3" role="alert">
                                <i class="bi bi-check-circle me-1"></i>{{ session('password_success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row g-4">
                            <!-- Update info -->
                            <div class="col-12">
                                <div class="mb-3">
                                    <div class="section-title">Cập nhật thông tin</div>
                                </div>
                                <form action="{{ route('profile.update') }}" method="POST" class="mb-4">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Họ và tên</label>
                                        <input type="text" name="name"
                                            class="form-control @error('name', 'profileUpdate') is-invalid @enderror"
                                            value="{{ old('name', $user->name) }}" required>
                                        @error('name', 'profileUpdate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Lớp</label>
                                        <input type="text" name="class"
                                            class="form-control @error('class', 'profileUpdate') is-invalid @enderror"
                                            value="{{ old('class', $user->class) }}" maxlength="10">
                                        @error('class', 'profileUpdate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tên đăng nhập</label>
                                        <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                                        <div class="form-text">Không thể thay đổi tên đăng nhập.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Trường</label>
                                        <input type="text" class="form-control" value="{{ $user->school ?? '' }}"
                                            disabled>
                                        <div class="form-text">Trường học không thể tự thay đổi. Vui lòng liên hệ admin
                                            nếu cần cập nhật.</div>
                                    </div>
                                    <button type="submit" class="btn-primary-gradient">
                                        <i class="bi bi-check-lg"></i> Lưu thay đổi
                                    </button>
                                </form>
                            </div>

                            <!-- Divider -->
                            <div class="col-12">
                                <div class="section-divider"></div>
                            </div>

                            <!-- Change password -->
                            <div class="col-12" id="change-password">
                                <div class="mb-3">
                                    <div class="section-title">Đổi mật khẩu</div>
                                </div>
                                <form action="{{ route('profile.change-password') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Mật khẩu hiện tại</label>
                                        <div class="input-group">
                                            <input type="password" name="current_password"
                                                class="form-control @error('current_password', 'passwordChange') is-invalid @enderror"
                                                id="currentPasswordInput">
                                            <span class="input-group-text">
                                                <button class="toggle-password-btn" type="button"
                                                    data-target="#currentPasswordInput">
                                                    <i class="bi bi-eye-slash"></i>
                                                </button>
                                            </span>
                                            @error('current_password', 'passwordChange')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mật khẩu mới</label>
                                        <div class="input-group">
                                            <input type="password" name="new_password"
                                                class="form-control @error('new_password', 'passwordChange') is-invalid @enderror"
                                                id="newPasswordInput">
                                            <span class="input-group-text">
                                                <button class="toggle-password-btn" type="button"
                                                    data-target="#newPasswordInput">
                                                    <i class="bi bi-eye-slash"></i>
                                                </button>
                                            </span>
                                            @error('new_password', 'passwordChange')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nhập lại mật khẩu mới</label>
                                        <div class="input-group">
                                            <input type="password" name="confirm_password"
                                                class="form-control @error('confirm_password', 'passwordChange') is-invalid @enderror"
                                                id="confirmPasswordInput">
                                            <span class="input-group-text">
                                                <button class="toggle-password-btn" type="button"
                                                    data-target="#confirmPasswordInput">
                                                    <i class="bi bi-eye-slash"></i>
                                                </button>
                                            </span>
                                            @error('confirm_password', 'passwordChange')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-text">Mật khẩu mới tối thiểu 6 ký tự.</div>
                                    </div>
                                    <button type="submit" class="btn-change-password">
                                        <i class="bi bi-shield-lock"></i> Đổi mật khẩu
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer page-animate delay-3">
            © 2026 EduVN AI — Hồ sơ cá nhân
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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