@extends('teacher.layout')

@section('content')
    <div class="page-header mb-4">
        <h1>Soạn câu hỏi</h1>
        <p class="subtitle mb-0">Nhập nội dung cho {{ $questionCount }} câu hỏi</p>
    </div>

    <div class="content-card p-4 mx-auto" style="max-width: 900px;">
        <form action="{{ route('teacher.assignments.questions.store', $assignmentId) }}" method="POST">
            @csrf

            @for($i = 1; $i <= $questionCount; $i++)
                <div class="mb-5 pb-4 border-bottom question-block" data-question="{{ $i }}">
                    <h5 class="fw-bold mb-3 text-primary">Câu hỏi {{ $i }}</h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Loại câu hỏi</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input question-type-radio" type="radio"
                                    name="questions[{{ $i }}][type]" value="multiple_choice" id="type{{ $i }}_mc" 
                                    {{ old('questions.'.$i.'.type', 'multiple_choice') == 'multiple_choice' ? 'checked' : '' }}>
                                <label class="form-check-label" for="type{{ $i }}_mc">
                                    <i class="bi bi-list-ul me-1"></i>Trắc nghiệm
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội dung câu hỏi</label>
                        <textarea name="questions[{{ $i }}][text]" class="form-control form-input-custom" rows="2"
                            required>{{ old('questions.'.$i.'.text') }}</textarea>
                    </div>

                    <div class="mc-options-container">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">A</span>
                                    <input type="text" name="questions[{{ $i }}][options][A]"
                                        class="form-control form-input-custom mc-option">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">B</span>
                                    <input type="text" name="questions[{{ $i }}][options][B]"
                                        class="form-control form-input-custom mc-option">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">C</span>
                                    <input type="text" name="questions[{{ $i }}][options][C]"
                                        class="form-control form-input-custom mc-option">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">D</span>
                                    <input type="text" name="questions[{{ $i }}][options][D]"
                                        class="form-control form-input-custom mc-option">
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-semibold">Đáp án đúng</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input mc-correct" type="radio" name="questions[{{ $i }}][correct]"
                                        value="A" id="q{{ $i }}a">
                                    <label class="form-check-label" for="q{{ $i }}a">A</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input mc-correct" type="radio" name="questions[{{ $i }}][correct]"
                                        value="B" id="q{{ $i }}b">
                                    <label class="form-check-label" for="q{{ $i }}b">B</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input mc-correct" type="radio" name="questions[{{ $i }}][correct]"
                                        value="C" id="q{{ $i }}c">
                                    <label class="form-check-label" for="q{{ $i }}c">C</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input mc-correct" type="radio" name="questions[{{ $i }}][correct]"
                                        value="D" id="q{{ $i }}d">
                                    <label class="form-check-label" for="q{{ $i }}d">D</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor

            <div class="text-end">
                <button type="submit" class="btn btn-primary btn-primary-custom px-5 py-2">Hoàn tất & Gửi duyệt</button>
            </div>
        </form>
    </div>

    <style>
        /* CSS Fallback to enforce UI state */
        .question-block:has(.question-type-radio[value="essay"]:checked) .mc-options-container {
            display: none !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function toggleQuestionType(radio) {
                const questionBlock = radio.closest('.question-block');
                if (!questionBlock) return;
                
                const optionsContainer = questionBlock.querySelector('.mc-options-container');
                const mcOptions = questionBlock.querySelectorAll('.mc-option');
                const mcCorrects = questionBlock.querySelectorAll('.mc-correct');

                if (radio.value === 'essay') {
                    // Hide options for essay questions
                    if(optionsContainer) optionsContainer.style.display = 'none';

                    // Remove required attribute from multiple choice fields
                    mcOptions.forEach(opt => opt.removeAttribute('required'));
                    mcCorrects.forEach(opt => opt.removeAttribute('required'));
                } else {
                    // Show options for multiple choice
                    if(optionsContainer) optionsContainer.style.display = 'block';

                    // Add required attribute back
                    mcOptions.forEach(opt => opt.setAttribute('required', 'required'));
                    if (mcCorrects.length > 0) mcCorrects[0].setAttribute('required', 'required');
                }
            }

            document.querySelectorAll('.question-type-radio').forEach(radio => {
                radio.addEventListener('change', function () {
                    toggleQuestionType(this);
                });
                
                // Initialize state on load (persisted state)
                if (radio.checked) {
                    toggleQuestionType(radio);
                }
            });
        });
    </script>
@endsection