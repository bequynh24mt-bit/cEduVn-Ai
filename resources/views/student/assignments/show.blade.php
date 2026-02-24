<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $assignment->title }} - Làm bài tập | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-bg: rgba(79, 70, 229, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #ffffff 100%);
            min-height: 100vh;
            padding-top: 70px;
            padding-bottom: 2rem;
        }

        .navbar-simple {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.06);
            z-index: 1030;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
        }

        .navbar-simple .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.15rem;
            color: #212529;
            text-decoration: none;
        }

        .navbar-simple .logo i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .container-assignment {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .assignment-header-card {
            background: linear-gradient(135deg, #1976d2 0%, #2196f3 100%);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 30px rgba(25, 118, 210, 0.25);
            border: none;
            color: white;
        }

        .timer-display {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .question-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(25, 118, 210, 0.1);
            border: 1px solid rgba(25, 118, 210, 0.1);
            transition: all 0.3s ease;
        }

        .question-card:hover {
            box-shadow: 0 8px 30px rgba(25, 118, 210, 0.15);
            transform: translateY(-2px);
        }

        .question-number {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .option-item {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .option-item:hover {
            background: rgba(79, 70, 229, 0.05);
            border-color: var(--primary);
        }

        .option-item input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .option-item:has(input:checked) {
            background: var(--primary-bg);
            border-color: var(--primary);
            border-width: 2px;
        }

        .content-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(25, 118, 210, 0.1);
            border: 1px solid rgba(25, 118, 210, 0.1);
            overflow: hidden;
        }

        .card-header-custom {
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 1.05rem;
            color: #212529;
            border-bottom: 1px solid #eee;
        }

        .nav-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .nav-btn {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 2px solid #dee2e6;
            background: white;
            color: #6c757d;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
        }

        .nav-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-bg);
        }

        .nav-btn.answered {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border-color: var(--primary);
        }

        .progress-info {
            background: var(--primary-bg);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(79, 70, 229, 0.2);
        }

        .sticky-sidebar {
            position: sticky;
            top: 80px;
        }

        .btn-primary-custom {
            background: linear-gradient(180deg, #4f46e5 0%, #4338ca 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.2s;
            color: white;
        }

        .btn-primary-custom:hover {
            box-shadow: 0 6px 22px rgba(79, 70, 229, 0.45);
            transform: translateY(-2px);
        }

        .subject-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            min-width: 55px;
            text-align: center;
            background: rgba(255, 255, 255, 0.25);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-back {
            border: 1px solid var(--primary);
            color: var(--primary);
            background: transparent;
            border-radius: 12px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            background: var(--primary-bg);
            color: var(--primary);
        }
    </style>
</head>

<body>
    <nav class="navbar-simple">
        <a class="logo" href="{{ route('student.home') }}">
            <i class="bi bi-robot"></i>
            <span>EduVN AI</span>
        </a>
    </nav>

    <div class="container-assignment">
        <div class="assignment-header-card">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div class="flex-grow-1">
                    <h2 class="fw-bold mb-2" style="color: white;">{{ $assignment->title }}</h2>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <span class="subject-badge">{{ $assignment->subject }}</span>
                        <span class="small" style="color: rgba(255, 255, 255, 0.9);">
                            <i class="bi bi-calendar-check me-1"></i>
                            Hạn nộp:
                            {{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y, H:i') : 'Không có' }}
                        </span>
                    </div>
                </div>
                <div class="timer-display">
                    <i class="bi bi-stopwatch me-1"></i>
                    <span id="timer">45:00</span>
                </div>
            </div>
        </div>

        <form action="{{ route('student.assignments.submit', $assignment->id) }}" method="POST" id="assignmentForm">
            @csrf
            <input type="hidden" name="started_at" id="started_at_input">
            <div class="row g-4">
                <div class="col-lg-8">
                    @forelse($questions as $index => $question)
                        <div class="question-card" id="question-{{ $question->id }}">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="question-number">Câu {{ $index + 1 }}</span>
                                <span class="badge bg-light text-dark border">{{ $question->score ?? 1 }} điểm</span>
                            </div>

                            <p class="fw-semibold mb-3 fs-5" style="color: #212529;">
                                {!! nl2br(e($question->question_text)) !!}
                            </p>

                            @php
                                $isEssay = ($question->type === 'essay') || ($assignment->type === 'essay') || (empty($question->option_a) && empty($question->option_b));
                            @endphp
                            @if($isEssay)
                                {{-- Essay Question: Text Area --}}
                                <div class="essay-container">
                                    <textarea name="answers[{{ $question->id }}]" class="form-control essay-answer-input"
                                        rows="6" placeholder="Nhập câu trả lời của bạn..." data-question="{{ $question->id }}"
                                        style="min-height: 150px; font-size: 1rem; padding: 1rem; border: 2px solid #e0e0e0; border-radius: 12px; resize: vertical;"></textarea>
                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-info-circle me-1"></i>Câu tự luận - Giáo viên sẽ chấm điểm thủ công
                                    </div>
                                </div>
                            @else
                                {{-- Multiple Choice: Radio Buttons --}}
                                <div class="options-container">
                                    <label class="option-item">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="A"
                                            data-question="{{ $question->id }}">
                                        <span><strong>A.</strong> {{ $question->option_a }}</span>
                                    </label>

                                    <label class="option-item">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="B"
                                            data-question="{{ $question->id }}">
                                        <span><strong>B.</strong> {{ $question->option_b }}</span>
                                    </label>

                                    <label class="option-item">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="C"
                                            data-question="{{ $question->id }}">
                                        <span><strong>C.</strong> {{ $question->option_c }}</span>
                                    </label>

                                    <label class="option-item">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="D"
                                            data-question="{{ $question->id }}">
                                        <span><strong>D.</strong> {{ $question->option_d }}</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Bài tập này chưa có câu hỏi nào.
                        </div>
                    @endforelse
                </div>

                <div class="col-lg-4">
                    <div class="content-card sticky-sidebar">
                        <div class="card-header-custom">
                            <i class="bi bi-list-check me-2"></i>Danh sách câu hỏi
                        </div>

                        <div class="p-3">
                            <div class="progress-info">
                                <div class="text-center mb-2">
                                    <strong style="font-size: 1.25rem; color: var(--primary);"
                                        id="answered-count">0</strong>
                                    <span class="text-muted">/ {{ $questions->count() }} câu</span>
                                </div>
                                <div class="progress"
                                    style="height: 8px; border-radius: 8px; background: rgba(79, 70, 229, 0.15);">
                                    <div class="progress-bar" id="progress-fill" style="width: 0%"></div>
                                </div>
                            </div>

                            <div class="nav-grid">
                                @foreach($questions as $index => $question)
                                    <a href="#question-{{ $question->id }}" id="nav-btn-{{ $question->id }}"
                                        class="nav-btn">
                                        {{ $index + 1 }}
                                    </a>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-primary-custom w-100" data-bs-toggle="modal"
                                data-bs-target="#submitModal">
                                <i class="bi bi-send-check me-2"></i>Nộp bài
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Submit Confirmation Modal -->
    <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #1976d2, #2196f3); color: white; border: none;">
                    <h5 class="modal-title fw-bold" id="submitModalLabel">
                        <i class="bi bi-exclamation-circle me-2"></i>Xác nhận nộp bài
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3 fs-5">Bạn có chắc chắn muốn nộp bài?</p>
                    <div class="alert alert-info mb-0" style="border-radius: 12px;">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Sau khi nộp, bài làm sẽ được chấm điểm ngay lập tức. Nếu làm lại, hệ thống sẽ giữ điểm
                            cao nhất.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        style="border-radius: 12px; padding: 0.6rem 1.5rem;">
                        <i class="bi bi-x-circle me-2"></i>Hủy
                    </button>
                    <button type="button" class="btn btn-primary"
                        onclick="document.getElementById('assignmentForm').submit();"
                        style="background: linear-gradient(135deg, #1976d2, #2196f3); border: none; border-radius: 12px; padding: 0.6rem 1.5rem;">
                        <i class="bi bi-check-circle me-2"></i>Đồng ý nộp
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Timer - use assignment duration from database with persistence across refreshes
        const assignmentId = {{ $assignment->id }};
        const userId = {{ session('user_id') }};
        const attempt = {{ $currentAttempt }};
        const totalDuration = {{ ($assignment->duration_minutes ?? 45) * 60 }}; // in seconds
        const timerElement = document.getElementById('timer');
        const storageKey = `assignment_${assignmentId}_user_${userId}_attempt_${attempt}_start_time`;

        // Get or set start time
        let startTime = localStorage.getItem(storageKey);
        if (!startTime) {
            startTime = Date.now();
            localStorage.setItem(storageKey, startTime);
        } else {
            startTime = parseInt(startTime);
        }

        function updateTimer() {
            const elapsed = Math.floor((Date.now() - startTime) / 1000); // seconds elapsed
            let time = totalDuration - elapsed;

            if (time < 0) time = 0;

            const minutes = Math.floor(time / 60);
            let seconds = time % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            timerElement.textContent = `${minutes}:${seconds}`;

            if (time > 0) {
                // Warning at 5 minutes
                if (time === 300) {
                    alert('⚠️ Còn 5 phút nữa là hết giờ!');
                }
            } else {
                clearInterval(timerInterval);
                localStorage.removeItem(storageKey); // Clean up
                alert('Hết giờ! Bài thi sẽ được nộp tự động.');
                document.getElementById('assignmentForm').submit();
            }
        }

        // Update immediately and then every second
        updateTimer();
        const timerInterval = setInterval(updateTimer, 1000);

        // Track answered questions
        const totalQuestions = {{ $questions->count() }};
        let answeredQuestions = new Set();
        const answeredCountElem = document.getElementById('answered-count');
        const progressFillElem = document.getElementById('progress-fill');

        function updateProgress() {
            const count = answeredQuestions.size;
            const percentage = (count / totalQuestions) * 100;
            answeredCountElem.textContent = count;
            progressFillElem.style.width = percentage + '%';
        }

        // Handle Radio Buttons (Multiple Choice)
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function () {
                const questionId = this.getAttribute('data-question');
                const navBtn = document.getElementById('nav-btn-' + questionId);

                answeredQuestions.add(questionId);
                if (navBtn) navBtn.classList.add('answered');

                updateProgress();
            });

            // Check initial state
            if (radio.checked) {
                const questionId = radio.getAttribute('data-question');
                const navBtn = document.getElementById('nav-btn-' + questionId);
                answeredQuestions.add(questionId);
                if (navBtn) navBtn.classList.add('answered');
            }
        });

        // Handle Textareas (Essay)
        document.querySelectorAll('.essay-answer-input').forEach(textarea => {
            textarea.addEventListener('input', function () {
                const questionId = this.getAttribute('data-question');
                const navBtn = document.getElementById('nav-btn-' + questionId);

                if (this.value.trim().length > 0) {
                    answeredQuestions.add(questionId);
                    if (navBtn) navBtn.classList.add('answered');
                } else {
                    answeredQuestions.delete(questionId);
                    if (navBtn) navBtn.classList.remove('answered');
                }

                updateProgress();
            });

            // Check initial state
            if (textarea.value.trim().length > 0) {
                const questionId = textarea.getAttribute('data-question');
                const navBtn = document.getElementById('nav-btn-' + questionId);
                answeredQuestions.add(questionId);
                if (navBtn) navBtn.classList.add('answered');
            }
        });

        // Initial progress update
        updateProgress();

        // Smooth scroll
        document.querySelectorAll('a[href^="#question"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });

        // Track attempt when navigating away
        const attemptTrackingKey = `assignment_${assignmentId}_attempt_recorded`;
        let formSubmitted = false;

        // Mark form as submitted when user actually submits
        document.getElementById('assignmentForm').addEventListener('submit', function () {
            // Set started_at from localStorage
            const startTime = localStorage.getItem(storageKey);
            if (startTime) {
                // Convert timestamp (ms) to Y-m-d H:i:s format for PHP
                const date = new Date(parseInt(startTime));

                // Format: YYYY-MM-DD HH:mm:ss
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                const seconds = String(date.getSeconds()).padStart(2, '0');

                document.getElementById('started_at_input').value = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
            }

            formSubmitted = true;
            localStorage.removeItem(storageKey); // Clean up timer
            localStorage.removeItem(attemptTrackingKey); // Clean up tracking
        });

        // Record attempt when leaving without submitting
        window.addEventListener('beforeunload', function (e) {
            if (!formSubmitted && !localStorage.getItem(attemptTrackingKey)) {
                // Mark as recorded so we don't double-count
                localStorage.setItem(attemptTrackingKey, 'true');

                // Send beacon (non-blocking, guaranteed to send)
                const url = "{{ route('student.assignments.recordAttempt', $assignment->id) }}";
                const data = new URLSearchParams({ _token: "{{ csrf_token() }}" });
                navigator.sendBeacon(url, data);
            }
        });

        // Also record on back button click (more reliable than beforeunload)
        document.getElementById('backButton').addEventListener('click', function (e) {
            if (!formSubmitted && !localStorage.getItem(attemptTrackingKey)) {
                e.preventDefault(); // Prevent immediate navigation

                // Mark as recorded
                localStorage.setItem(attemptTrackingKey, 'true');

                // Send synchronous request
                const url = "{{ route('student.assignments.recordAttempt', $assignment->id) }}";
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: new URLSearchParams({ _token: "{{ csrf_token() }}" })
                }).finally(() => {
                    // Navigate after request completes (or fails)
                    window.location.href = this.href;
                });
            }
        });
    </script>
</body>

</html>