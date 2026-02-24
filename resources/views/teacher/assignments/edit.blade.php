@extends('teacher.layout')

@section('content')
    <style>
        /* Form input styles */
        .form-input-custom {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
        }

        .form-input-custom:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .form-select-custom {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.4rem;
            }

            .btn-back-mobile {
                margin-top: 0.5rem;
            }
        }
    </style>

    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.assignments.index') }}">Bài tập</a></li>
                        <li class="breadcrumb-item active">Chỉnh sửa</li>
                    </ol>
                </nav>
                <h1>Chỉnh sửa bài tập</h1>
                <p class="subtitle mb-0">Cập nhật thông tin bài tập</p>
            </div>
            <a href="{{ route('teacher.assignments.show', $assignment->id) }}"
                class="btn btn-outline-secondary btn-back-mobile">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger mb-4" style="border-radius: 12px;">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="content-card p-4 mb-4">
        <form action="{{ route('teacher.assignments.update', $assignment->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Title -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Tiêu đề bài tập <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-input-custom"
                        value="{{ old('title', $assignment->title) }}" required>
                </div>

                <!-- Subject -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Môn học <span class="text-danger">*</span></label>
                    <select name="subject" class="form-select form-select-custom" required>
                        <option value="">Chọn môn học</option>
                        @foreach (['Toán', 'Ngữ Văn', 'Tiếng Anh', 'Vật Lý', 'Hóa Học', 'Sinh Học', 'Lịch Sử', 'Địa Lý', 'GDCD', 'Tin Học', 'Công Nghệ', 'Âm Nhạc', 'Mỹ Thuật', 'Thể Dục'] as $subject)
                            <option value="{{ $subject }}" {{ old('subject', $assignment->subject) == $subject ? 'selected' : '' }}>{{ $subject }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class Target -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Giao cho <span class="text-danger">*</span></label>
                    @php
                        $currentTarget = $assignment->class_target;
                        $gradeValue = in_array($currentTarget, ['all', '6', '7', '8', '9']) ? $currentTarget : '';
                        $specificClass = (!in_array($currentTarget, ['all', '6', '7', '8', '9', null, '']) && !empty($currentTarget)) ? $currentTarget : '';

                        if (!empty($specificClass) && preg_match('/^(\d+)\//', $specificClass, $matches)) {
                            $gradeValue = $matches[1];
                        }
                    @endphp
                    <select name="class_target" id="classTarget" class="form-select form-select-custom" required>
                        <option value="all" {{ $currentTarget == 'all' ? 'selected' : '' }}>Tất cả học sinh (Khối 6-9)
                        </option>
                        <option value="6" {{ $gradeValue == '6' ? 'selected' : '' }}>Khối 6</option>
                        <option value="7" {{ $gradeValue == '7' ? 'selected' : '' }}>Khối 7</option>
                        <option value="8" {{ $gradeValue == '8' ? 'selected' : '' }}>Khối 8</option>
                        <option value="9" {{ $gradeValue == '9' ? 'selected' : '' }}>Khối 9</option>
                    </select>
                    <small class="text-muted">Chọn khối lớp hoặc tất cả học sinh</small>
                </div>

                <!-- Specific Class (conditional) -->
                <div class="col-md-6" id="specificClassWrapper"
                    style="{{ !empty($specificClass) ? '' : 'display: none;' }}">
                    <label class="form-label fw-semibold">Lớp cụ thể (tùy chọn)</label>
                    <input type="text" name="specific_class" id="specificClass" class="form-control form-input-custom"
                        placeholder="Ví dụ: 7/4, 8/2" value="{{ old('specific_class', $specificClass) }}">
                    <small class="text-muted">Để trống nếu muốn giao cho tất cả lớp trong khối</small>
                </div>

                <!-- Max Score -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Điểm tối đa <span class="text-danger">*</span></label>
                    <input type="number" name="max_score" class="form-control form-input-custom"
                        value="{{ old('max_score', $assignment->max_score) }}" required>
                </div>

                <!-- Deadline -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hạn nộp</label>
                    <input type="date" name="deadline" class="form-control form-input-custom"
                        value="{{ old('deadline', $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('Y-m-d') : '') }}">
                </div>

                <!-- Duration -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thời gian làm bài <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="duration_minutes" class="form-control form-input-custom" min="5"
                            max="180" value="{{ old('duration_minutes', $assignment->duration_minutes) }}" required>
                        <span class="input-group-text">phút</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Số lần nộp bài <span class="text-danger">*</span></label>
                    <select name="max_attempts" class="form-select form-select-custom" required>
                        <option value="1" {{ old('max_attempts', $assignment->max_attempts) == '1' ? 'selected' : '' }}>1 lần
                        </option>
                        <option value="2" {{ old('max_attempts', $assignment->max_attempts) == '2' ? 'selected' : '' }}>2 lần
                        </option>
                        <option value="3" {{ old('max_attempts', $assignment->max_attempts) == '3' ? 'selected' : '' }}>3 lần
                        </option>
                        <option value="5" {{ old('max_attempts', $assignment->max_attempts) == '5' ? 'selected' : '' }}>5 lần
                        </option>
                        <option value="0" {{ old('max_attempts', $assignment->max_attempts) == '0' ? 'selected' : '' }}>Không
                            giới hạn</option>
                    </select>
                    <small class="text-muted">Số lần tối đa học sinh được làm bài</small>
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Mô tả / Yêu cầu chi tiết</label>
                    <textarea name="description" class="form-control form-input-custom" rows="4"
                        placeholder="Nhập mô tả, hướng dẫn hoặc yêu cầu chi tiết cho bài tập...">{{ old('description', $assignment->description) }}</textarea>
                </div>

                <!-- Action Buttons -->
                <div class="col-12">
                    <hr class="my-3">
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                        <a href="{{ route('teacher.assignments.show', $assignment->id) }}"
                            class="btn btn-outline-secondary px-4 order-2 order-sm-1">
                            <i class="bi bi-x-lg me-1"></i>Hủy
                        </a>
                        <button type="submit" class="btn btn-primary px-4 order-1 order-sm-2">
                            <i class="bi bi-check-lg me-1"></i>Lưu thay đổi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('classTarget').addEventListener('change', function () {
            const wrapper = document.getElementById('specificClassWrapper');
            if (this.value !== 'all') {
                wrapper.style.display = 'block';
            } else {
                wrapper.style.display = 'none';
                document.getElementById('specificClass').value = '';
            }
        });
    </script>
@endsection