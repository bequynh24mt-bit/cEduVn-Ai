@extends('teacher.layout')

@section('content')
    <div class="page-header mb-4">
        <h1>Tạo bài tập mới</h1>
        <p class="subtitle mb-0">Điền thông tin bài tập để gửi cho quản trị viên phê duyệt</p>
    </div>

    <div class="content-card p-4 mx-auto" style="max-width: 800px;">
        <form action="{{ route('teacher.assignments.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Tiêu đề bài tập <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-input-custom" value="{{ old('title') }}"
                        required>
                    @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Môn học <span class="text-danger">*</span></label>
                    <select name="subject" class="form-select form-select-custom" required>
                        <option value="">Chọn môn học</option>
                        @foreach (['Toán', 'Ngữ Văn', 'Tiếng Anh', 'Vật Lý', 'Hóa Học', 'Sinh Học', 'Lịch Sử', 'Địa Lý', 'GDCD', 'Tin Học', 'Công Nghệ', 'Âm Nhạc', 'Mỹ Thuật', 'Thể Dục'] as $subject)
                            <option value="{{ $subject }}" {{ old('subject') == $subject ? 'selected' : '' }}>{{ $subject }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Giao cho <span class="text-danger">*</span></label>
                    <select name="class_target" id="classTargetSelect" class="form-select form-select-custom" required>
                        <option value="all" {{ old('class_target') == 'all' ? 'selected' : '' }}>Tất cả học sinh (Khối 6-9)
                        </option>
                        <option value="6" {{ old('class_target') == '6' ? 'selected' : '' }}>Khối 6</option>
                        <option value="7" {{ old('class_target') == '7' ? 'selected' : '' }}>Khối 7</option>
                        <option value="8" {{ old('class_target') == '8' ? 'selected' : '' }}>Khối 8</option>
                        <option value="9" {{ old('class_target') == '9' ? 'selected' : '' }}>Khối 9</option>
                    </select>
                    <small class="text-muted">Chọn khối lớp hoặc tất cả học sinh</small>
                </div>

                <div class="col-md-6" id="specificClassWrapper" style="display: none;">
                    <label class="form-label fw-semibold">Lớp cụ thể <span class="text-muted">(tùy chọn)</span></label>
                    <input type="text" name="specific_class" id="specificClassInput" class="form-control form-input-custom"
                        placeholder="VD: 7/1, 7/4... Để trống = tất cả lớp trong khối" value="{{ old('specific_class') }}">
                    <small class="text-muted">Để trống nếu muốn giao cho tất cả lớp trong khối</small>
                </div>

                <input type="hidden" name="grade_level" value="0">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Số lượng câu hỏi <span class="text-danger">*</span></label>
                    <input type="number" name="question_count" class="form-control form-input-custom" min="1" max="50"
                        value="{{ old('question_count', 10) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Loại bài tập <span class="text-danger">*</span></label>
                    <select name="type" class="form-select form-select-custom" required>
                        <option value="quiz" {{ old('type') == 'quiz' ? 'selected' : '' }}>Trắc nghiệm (Quiz)</option>
                        <option value="essay" {{ old('type') == 'essay' ? 'selected' : '' }}>Tự luận (Essay)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Chế độ chấm <span class="text-danger">*</span></label>
                    <select name="grading_type" class="form-select form-select-custom" required>
                        <option value="auto" {{ old('grading_type') == 'auto' ? 'selected' : '' }}>Tự động chấm</option>
                        <option value="teacher" {{ old('grading_type') == 'teacher' ? 'selected' : '' }}>Giáo viên chấm
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Điểm tối đa <span class="text-danger">*</span></label>
                    <input type="number" name="max_score" class="form-control form-input-custom" value="10" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hạn nộp</label>
                    <input type="date" name="deadline" class="form-control form-input-custom" value="{{ old('deadline') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thời gian làm bài <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="duration_minutes" class="form-control form-input-custom" min="5"
                            max="180" value="{{ old('duration_minutes', 45) }}" required>
                        <span class="input-group-text">phút</span>
                    </div>
                    <small class="text-muted">Thời gian học sinh có để hoàn thành bài tập</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Số lần nộp bài <span class="text-danger">*</span></label>
                    <select name="max_attempts" class="form-select form-select-custom" required>
                        <option value="1" {{ old('max_attempts') == '1' ? 'selected' : '' }}>1 lần</option>
                        <option value="2" {{ old('max_attempts') == '2' ? 'selected' : '' }}>2 lần</option>
                        <option value="3" {{ old('max_attempts', '3') == '3' ? 'selected' : '' }}>3 lần</option>
                        <option value="5" {{ old('max_attempts') == '5' ? 'selected' : '' }}>5 lần</option>
                        <option value="0" {{ old('max_attempts') == '0' ? 'selected' : '' }}>Không giới hạn</option>
                    </select>
                    <small class="text-muted">Số lần tối đa học sinh được làm bài</small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Mô tả / Yêu cầu chi tiết</label>
                    <textarea name="description" class="form-control form-input-custom"
                        rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="col-12 mt-4 text-end">
                    <a href="{{ route('teacher.assignments.index') }}" class="btn btn-secondary me-2">Hủy bỏ</a>
                    <button type="submit" class="btn btn-primary btn-primary-custom px-4">Tạo bài tập</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const classTargetSelect = document.getElementById('classTargetSelect');
            const specificClassWrapper = document.getElementById('specificClassWrapper');
            const specificClassInput = document.getElementById('specificClassInput');

            function toggleSpecificClass() {
                const selectedValue = classTargetSelect.value;

                if (selectedValue !== 'all') {
                    // Show specific class input when a grade is selected
                    specificClassWrapper.style.display = 'block';
                    // Update placeholder to show selected grade
                    specificClassInput.placeholder = `VD: ${selectedValue}/1, ${selectedValue}/4... Để trống = tất cả lớp khối ${selectedValue}`;
                } else {
                    // Hide when "all" is selected
                    specificClassWrapper.style.display = 'none';
                    specificClassInput.value = '';
                }
            }

            // Initial check
            toggleSpecificClass();

            // Listen for changes
            classTargetSelect.addEventListener('change', toggleSpecificClass);

            // Auto-select grading type based on assignment type
            const typeSelect = document.querySelector('select[name="type"]');
            const gradingSelect = document.querySelector('select[name="grading_type"]');

            function checkAssignmentType() {
                if (typeSelect.value === 'essay') {
                    gradingSelect.value = 'teacher';
                    // Optional: disable auto grading for essay to prevent error
                    // But for now just auto-selecting is enough as per request
                }
            }

            typeSelect.addEventListener('change', checkAssignmentType);
        });
    </script>
@endsection