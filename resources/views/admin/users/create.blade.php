@extends('admin.layout')

@section('content')
    <style>
        /* ============================================
               USER FORM — Dashboard-matched Styles
               ============================================ */
        .page-header-row {
            margin-bottom: 1.5rem;
        }

        .page-header-row h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .page-header-row .subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Back Button */
        .btn-back {
            background: rgba(79, 70, 229, 0.06);
            color: var(--primary);
            border: 1px solid rgba(79, 70, 229, 0.12);
            padding: 0.35rem 0.9rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            margin-bottom: 0.75rem;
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

        /* Form Card */
        .form-card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: all 0.35s var(--transition-smooth);
        }

        .form-card:hover {
            box-shadow: var(--shadow-lg), 0 0 20px rgba(79, 70, 229, 0.06);
            border-color: rgba(79, 70, 229, 0.12);
        }

        .form-card .card-header-custom {
            padding: 1rem 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            background: transparent;
        }

        /* Form Controls */
        .form-card .form-label {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .form-card .form-control,
        .form-card .form-select {
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            color: var(--text-primary);
            background: var(--bg-card);
            transition: all 0.3s var(--transition-smooth);
        }

        .form-card .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-card .form-control:focus,
        .form-card .form-select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .form-card .form-text {
            color: var(--text-muted);
        }

        /* Submit Button */
        .btn-submit {
            background: var(--gradient-primary);
            border: none;
            color: #fff;
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 14px var(--primary-glow);
            transition: all 0.35s var(--transition-smooth);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px var(--primary-glow), 0 0 30px rgba(79, 70, 229, 0.15);
            color: #fff;
        }

        .btn-submit:active {
            transform: translateY(0) scale(0.98);
        }

        .btn-submit i {
            transition: transform 0.3s var(--transition-smooth);
        }

        .btn-submit:hover i {
            transform: scale(1.15);
        }

        /* Cancel Button */
        .btn-cancel {
            background: transparent;
            color: var(--text-secondary);
            border: 1.5px solid var(--border-color);
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-cancel:hover {
            background: rgba(79, 70, 229, 0.06);
            color: var(--primary);
            border-color: rgba(79, 70, 229, 0.2);
            transform: translateY(-2px);
        }

        /* Alert */
        .alert-custom-danger {
            border-radius: 12px;
            border: none;
            border-left: 4px solid #ef4444;
            background: rgba(239, 68, 68, 0.06);
            color: #991b1b;
            font-weight: 500;
        }

        /* Password Toggle */
        .input-group-text {
            background: var(--bg-card);
            border-left: none;
        }

        .input-group .form-control {
            border-radius: 10px 0 0 10px;
        }

        .toggle-password-btn {
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0;
            transition: all 0.25s ease;
        }

        .toggle-password-btn:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary-light);
            background: rgba(79, 70, 229, 0.08);
        }
    </style>

    <div class="page-header-row reveal">
        <a href="{{ route('admin.users.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
        <h1>Thêm người dùng mới</h1>
        <p class="subtitle">Tạo tài khoản Teacher hoặc Student</p>
    </div>

    @if($errors->any())
        <div class="alert alert-custom-danger alert-dismissible fade show" role="alert">
            @foreach($errors->all() as $err) <div><i class="bi bi-exclamation-circle me-1"></i>{{ $err }}</div> @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="form-card reveal stagger-2">
        <div class="card-header-custom">Thông tin người dùng mới</div>
        <div class="p-4">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Tên đăng nhập</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username') }}" required>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Mật khẩu</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" required>
                            <span class="input-group-text">
                                <button type="button" class="toggle-password-btn" data-target="#password">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </span>
                        </div>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Xác nhận mật khẩu</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
                            <span class="input-group-text">
                                <button type="button" class="toggle-password-btn" data-target="#password_confirmation">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Lớp</label>
                        <input type="text" name="class" class="form-control @error('class') is-invalid @enderror"
                            value="{{ old('class') }}" required>
                        @error('class') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Trường</label>
                        <input type="text" name="school" class="form-control @error('school') is-invalid @enderror"
                            value="{{ old('school') }}" required placeholder="VD: THCS Định Hoà">
                        @error('school') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text small">Tên trường sẽ được tự động chuẩn hóa</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Quyền</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                            <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-plus-lg"></i> Tạo người dùng
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn-cancel">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection