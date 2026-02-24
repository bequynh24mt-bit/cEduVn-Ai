@extends('teacher.layout')

@section('content')
    <style>
        .form-input-custom {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
        }

        .form-input-custom:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .question-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .question-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #4f46e5;
            color: white;
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>

    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.assignments.index') }}">Bài tập</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.assignments.show', $assignment->id) }}">{{ Str::limit($assignment->title, 30) }}</a></li>
                        <li class="breadcrumb-item active">Sửa câu hỏi</li>
                    </ol>
                </nav>
                <h1>Chỉnh sửa câu hỏi</h1>
                <p class="subtitle mb-0">{{ $assignment->title }}</p>
            </div>
            <a href="{{ route('teacher.assignments.show', $assignment->id) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="content-card p-4 mb-4" style="max-width: 900px;">
        <form action="{{ route('teacher.assignments.update-questions', $assignment->id) }}" method="POST">
            @csrf
            @method('PUT')

            @foreach($questions as $index => $question)
                <div class="question-card">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="question-number">{{ $index + 1 }}</span>
                        <h5 class="fw-bold mb-0 text-primary">Câu hỏi {{ $index + 1 }}</h5>
                    </div>

                    <!-- Question Text -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội dung câu hỏi <span class="text-danger">*</span></label>
                        <textarea name="questions[{{ $question->id }}][text]" class="form-control form-input-custom" rows="2"
                            required>{{ old("questions.{$question->id}.text", $question->question_text) }}</textarea>
                    </div>

                    <!-- Options -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">A</span>
                                <input type="text" name="questions[{{ $question->id }}][options][A]" 
                                    class="form-control form-input-custom"
                                    value="{{ old("questions.{$question->id}.options.A", $question->option_a) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">B</span>
                                <input type="text" name="questions[{{ $question->id }}][options][B]" 
                                    class="form-control form-input-custom"
                                    value="{{ old("questions.{$question->id}.options.B", $question->option_b) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">C</span>
                                <input type="text" name="questions[{{ $question->id }}][options][C]" 
                                    class="form-control form-input-custom"
                                    value="{{ old("questions.{$question->id}.options.C", $question->option_c) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">D</span>
                                <input type="text" name="questions[{{ $question->id }}][options][D]" 
                                    class="form-control form-input-custom"
                                    value="{{ old("questions.{$question->id}.options.D", $question->option_d) }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Correct Answer -->
                    <div>
                        <label class="form-label fw-semibold">Đáp án đúng <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            @foreach(['A', 'B', 'C', 'D'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" 
                                        name="questions[{{ $question->id }}][correct]" 
                                        value="{{ $option }}"
                                        id="q{{ $question->id }}{{ strtolower($option) }}"
                                        {{ old("questions.{$question->id}.correct", $question->correct_answer) == $option ? 'checked' : '' }}
                                        {{ $loop->first ? 'required' : '' }}>
                                    <label class="form-check-label" for="q{{ $question->id }}{{ strtolower($option) }}">{{ $option }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            @if($questions->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted opacity-50"></i>
                    <p class="text-muted mt-3">Chưa có câu hỏi nào cho bài tập này.</p>
                    <a href="{{ route('teacher.assignments.questions', ['id' => $assignment->id, 'count' => 5]) }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Thêm câu hỏi
                    </a>
                </div>
            @else
                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 pt-3 border-top">
                    <a href="{{ route('teacher.assignments.show', $assignment->id) }}" class="btn btn-outline-secondary px-4 order-2 order-sm-1">
                        <i class="bi bi-x-lg me-1"></i>Hủy
                    </a>
                    <button type="submit" class="btn btn-primary px-4 order-1 order-sm-2">
                        <i class="bi bi-check-lg me-1"></i>Lưu & Gửi duyệt
                    </button>
                </div>
            @endif
        </form>
    </div>
@endsection
