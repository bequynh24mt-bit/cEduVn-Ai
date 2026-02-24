@extends('teacher.layout')

@section('content')
    <div class="page-header mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('teacher.my-class.index') }}" class="btn btn-light border me-3">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
            <div>
                <h1>Chỉnh sửa thông tin học sinh</h1>
                <p class="subtitle mb-0">Cập nhật thông tin cho học sinh <strong>{{ $student->name }}</strong></p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="content-card">
                <div class="card-header-custom">Thông tin học sinh</div>
                <div class="p-4">
                    <form action="{{ route('teacher.my-class.update', $student->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if($errors->any())
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Họ và tên</label>
                                <input type="text" name="name" class="form-input-custom w-100"
                                    value="{{ old('name', $student->name) }}" required placeholder="Nhập họ tên học sinh">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tên đăng nhập</label>
                                <input type="text" name="username" class="form-input-custom w-100"
                                    value="{{ old('username', $student->username) }}" required
                                    placeholder="Nhập tên đăng nhập">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mật khẩu mới</label>
                                <input type="password" name="password" class="form-input-custom w-100"
                                    placeholder="Để trống nếu không đổi mật khẩu">
                                <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Chỉ nhập mật khẩu nếu
                                    muốn thay đổi.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Xác nhận mật khẩu mới</label>
                                <input type="password" name="password_confirmation" class="form-input-custom w-100"
                                    placeholder="Nhập lại mật khẩu mới">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Lớp</label>
                                <input type="text" class="form-input-custom w-100 bg-light" value="{{ $student->class }}"
                                    readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Quyền</label>
                                <select class="form-select-custom w-100 bg-light" disabled>
                                    <option selected>Student</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-primary-custom px-4">
                                <i class="bi bi-check-lg me-1"></i> Lưu thay đổi
                            </button>
                            <a href="{{ route('teacher.my-class.index') }}" class="btn btn-light border px-4">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection