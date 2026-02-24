@extends('teacher.layout')

@section('content')
    <div class="page-header mb-4">
        <h1>Soạn câu hỏi tự luận</h1>
        <p class="subtitle mb-0">Nhập nội dung cho {{ $questionCount }} câu hỏi</p>
    </div>

    <div class="content-card p-4 mx-auto" style="max-width: 900px;">
        <form action="{{ route('teacher.assignments.essay-questions.store', $assignmentId) }}" method="POST">
            @csrf

            @for($i = 1; $i <= $questionCount; $i++)
                <div class="mb-5 pb-4 border-bottom question-block">
                    <h5 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Câu hỏi {{ $i }}
                    </h5>

                    <input type="hidden" name="questions[{{ $i }}][type]" value="essay">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội dung câu hỏi</label>
                        <textarea name="questions[{{ $i }}][text]" class="form-control form-input-custom" rows="4"
                              placeholder="Nhập câu hỏi tự luận..." required>{{ old('questions.' . $i . '.text') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Điểm tối đa cho câu này</label>
                        <div class="input-group" style="max-width: 200px;">
                            <input type="number" name="questions[{{ $i }}][max_score]" class="form-control"
                                value="{{ old('questions.' . $i . '.max_score', 10 / $questionCount) }}" min="0" step="0.5"
                                required>
                            <span class="input-group-text">điểm</span>
                        </div>
                    </div>
                </div>
            @endfor

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('teacher.assignments.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Hủy
                </a>
                <button type="submit" class="btn btn-primary btn-primary-custom px-5 py-2">
                    <i class="bi bi-check-circle me-2"></i>Hoàn tất & Gửi duyệt
                </button>
            </div>
        </form>
    </div>

    <style>
        .question-block {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }

        .question-block:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        textarea.form-input-custom {
            min-height: 120px;
            resize: vertical;
        }
    </style>
@endsection