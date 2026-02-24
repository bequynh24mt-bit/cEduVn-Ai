@extends('student.layout')

@section('title', 'Nhiệm vụ')

@section('content')
    <style>
        .task-card {
            display: flex;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #f0fdf4;
            margin-bottom: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
            border-color: #dcfce7;
        }

        /* Left Strip Styles */
        .task-strip {
            width: 160px;
            min-width: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .strip-bg-1 {
            background: linear-gradient(135deg, #a7f3d0 0%, #6ee7b7 100%);
            color: #065f46;
        }

        /* Green */
        .strip-bg-2 {
            background: linear-gradient(135deg, #bae6fd 0%, #7dd3fc 100%);
            color: #0c4a6e;
        }

        /* Blue */
        .strip-bg-3 {
            background: linear-gradient(135deg, #fde68a 0%, #fcd34d 100%);
            color: #78350f;
        }

        /* Yellow */
        .strip-bg-4 {
            background: linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%);
            color: #4c1d95;
        }

        /* Purple */
        .strip-bg-5 {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
            color: #991b1b;
        }

        /* Red */
        .strip-default {
            background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
            color: #374151;
        }

        .subject-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            backdrop-filter: blur(4px);
        }

        .subject-name {
            font-weight: 700;
            line-height: 1.3;
            font-size: 1.1rem;
        }

        /* Middle Content */
        .task-body {
            flex-grow: 1;
            padding: 24px;
            border-right: 1px solid #f3f4f6;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .task-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 16px;
        }

        .task-meta {
            display: flex;
            gap: 24px;
            align-items: center;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            color: #4b5563;
            font-size: 0.95rem;
        }

        .meta-icon {
            margin-right: 8px;
            color: #9ca3af;
        }

        /* Status Pills */
        .status-pill {
            padding: 6px 16px;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .status-pending {
            background-color: #f3f4f6;
            color: #4b5563;
        }

        .status-active {
            background-color: #eff6ff;
            color: #2563eb;
        }

        .status-submitted {
            background-color: #ecfdf5;
            color: #059669;
        }

        .status-expired {
            background-color: #fef2f2;
            color: #dc2626;
        }

        /* Right Section */
        .task-actions {
            width: 300px;
            min-width: 300px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #fff;
        }

        .time-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }

        .time-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 4px;
        }

        .time-value {
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
        }

        .btn-detail {
            background-color: #0ea5e9;
            /* Sky 500 */
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            transition: background 0.2s;
            border: none;
            width: 100%;
            text-align: center;
        }

        .btn-detail:hover {
            background-color: #0284c7;
            /* Sky 600 */
            color: white;
        }

        @media (max-width: 900px) {
            .task-card {
                flex-direction: column;
            }

            .task-strip {
                width: 100%;
                flex-direction: row;
                justify-content: flex-start;
                padding: 16px 24px;
                text-align: left;
                min-width: unset;
            }

            .subject-icon-box {
                margin-bottom: 0;
                margin-right: 16px;
            }

            .task-body {
                border-right: none;
                border-bottom: 1px solid #f3f4f6;
            }

            .task-actions {
                width: 100%;
                min-width: unset;
                flex-direction: row;
                gap: 16px;
                align-items: center;
            }

            .time-box {
                margin-bottom: 0;
                flex-grow: 1;
            }

            .btn-detail {
                width: auto;
                white-space: nowrap;
                padding: 12px 24px;
            }
        }

        @media (max-width: 600px) {
            .task-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-detail {
                width: 100%;
            }
        }
    </style>

    <div class="content-card bg-transparent shadow-none border-0 p-0">
        <!-- Header & Filters -->
        <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2 class="h4 fw-bold mb-0 text-gray-800">
                <i class="fas fa-tasks me-2 text-primary"></i>Danh sách nhiệm vụ
            </h2>

            <form method="GET" action="{{ route('student.tasks') }}" class="d-flex gap-2">
                <select name="subject" class="form-select border-0 shadow-sm" style="min-width: 150px;"
                    onchange="this.form.submit()">
                    <option value="all">Tất cả môn học</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}" {{ request('subject') == $subject ? 'selected' : '' }}>
                            {{ $subject }}
                        </option>
                    @endforeach
                </select>
                <select name="status" class="form-select border-0 shadow-sm" style="min-width: 170px;"
                    onchange="this.form.submit()">
                    <option value="all">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chưa làm</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                </select>
            </form>
        </div>

        <!-- Task List -->
        <div class="task-list">
            @forelse($assignments as $assignment)
                @php
                    // Color Mapping
                    $colors = [
                        'toan' => 'strip-bg-2', // Blue
                        'toán' => 'strip-bg-2',
                        'van' => 'strip-bg-3', // Yellow
                        'ngữ văn' => 'strip-bg-3',
                        'anh' => 'strip-bg-4', // Purple
                        'tiếng anh' => 'strip-bg-4',
                        'ly' => 'strip-bg-1', // Green
                        'vật lý' => 'strip-bg-1',
                        'hoa' => 'strip-bg-5', // Red
                        'hóa học' => 'strip-bg-5',
                    ];
                    $subSlug = Str::slug($assignment->subject);
                    $stripClass = 'strip-default';
                    foreach ($colors as $key => $class) {
                        if (str_contains($subSlug, Str::slug($key))) {
                            $stripClass = $class;
                            break;
                        }
                    }
                    if ($stripClass === 'strip-default') {
                        // Randomish deterministic fallback
                        $opts = ['strip-bg-1', 'strip-bg-2', 'strip-bg-3', 'strip-bg-4', 'strip-bg-5'];
                        $idx = crc32($subSlug) % 5;
                        $stripClass = $opts[$idx];
                    }

                    // Status Logic
                    $now = now();
                    $deadline = $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline) : null;
                    $status = 'pending';
                    $statusLabel = 'Chưa làm';
                    $statusClass = 'status-pending';
                    $btnLabel = 'Xem chi tiết';

                    $submission = $assignment->submissions->first();
                    $hasSubmission = $submission ? true : false;
                    $submissionCount = $hasSubmission ? $submission->attempt_count : 0;

                    if ($hasSubmission) {
                        $status = 'submitted';
                        $statusLabel = 'Đã nộp bài';
                        $statusClass = 'status-submitted';

                        // Default label if submitted
                        $btnLabel = 'Xem kết quả';

                        // Check attempts
                        if ($assignment->max_attempts == 0) {
                            $btnLabel = 'Làm bài (∞ lần)';
                        } elseif ($submissionCount < $assignment->max_attempts) {
                            $remaining = $assignment->max_attempts - $submissionCount;
                            $btnLabel = "Làm bài ({$remaining} lần còn lại)";
                        } else {
                            $btnLabel = 'Xem kết quả';
                        }
                    }

                    if ($deadline && $now->gt($deadline)) {
                        $status = 'expired';
                        $statusLabel = 'Đã kết thúc';
                        $statusClass = 'status-expired';
                        // If expired, maybe disable button or show "Expired"
                        $btnLabel = 'Đã kết thúc';
                    }
                @endphp

                <div class="task-card">
                    <!-- Left Strip -->
                    <div class="task-strip {{ $stripClass }}">
                        <div class="subject-icon-box">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="subject-name">{{ $assignment->subject }}</div>
                    </div>
                    <!-- Middle Content -->
                    <div class="task-body">
                        <h5 class="task-title">{{ $assignment->title }}</h5>
                        <div class="task-meta">
                            <div class="meta-item"></div>
                            <div class="meta-item">
                                <i class="fas fa-info-circle meta-icon"></i>
                                <span class="me-2">Trạng thái:</span>
                                <span class="status-pill {{ $statusClass }}">
                                    @if($status == 'expired') <i class="fas fa-times-circle me-1"></i>
                                    @elseif($status == 'submitted') <i class="fas fa-check-circle me-1"></i>
                                    @else <i class="fas fa-circle-notch me-1"></i> @endif
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Action -->
                    <div class="task-actions">
                        <div class="time-box">
                            <div class="time-label">Thời gian thi</div>
                            @if($assignment->created_at && $assignment->deadline)
                                <div class="time-value">
                                    Từ: {{ \Carbon\Carbon::parse($assignment->created_at)->format('H:i d/m/Y') }}<br>
                                    Đến: {{ \Carbon\Carbon::parse($assignment->deadline)->format('H:i d/m/Y') }}
                                </div>
                            @else
                                <div class="time-value">Không giới hạn</div>
                            @endif
                        </div>
                        <button type="button" class="btn-detail" onclick="openTaskModal(this)" data-id="{{ $assignment->id }}"
                            data-title="{{ $assignment->title }}" data-subject="{{ $assignment->subject }}"
                            data-deadline="{{ $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline)->format('H:i d/m/Y') : 'Không giới hạn' }}"
                            data-start="{{ $assignment->created_at ? \Carbon\Carbon::parse($assignment->created_at)->format('H:i d/m/Y') : 'Tự do' }}"
                            data-duration="{{ $assignment->duration_minutes ?? 0 }}" data-attempts="{{ $submissionCount }}"
                            data-max-attempts="{{ $assignment->max_attempts }}"
                            data-class-target="{{ $assignment->class_target }}"
                            data-has-submission="{{ $hasSubmission ? 'true' : 'false' }}"
                            data-submission-id="{{ $hasSubmission ? $submission->id : '' }}" data-status="{{ $status }}"
                            data-can-attempt="{{ ($status != 'expired') ? 'true' : 'false' }}">
                            {{ $btnLabel }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-center p-5 bg-white rounded-4 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486777.png" alt="Empty"
                        style="width: 100px; opacity: 0.5;">
                    <h5 class="mt-3 text-muted">Chưa có nhiệm vụ nào</h5>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="taskDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary">THÔNG TIN CUỘC THI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <i class="fas fa-graduation-cap text-primary fa-2x me-3"></i>
                        <h4 class="mb-0 fw-bold" id="modalTaskTitle">Task Title</h4>
                    </div>

                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 d-flex align-items-center mb-4"
                        role="alert">
                        <i class="fas fa-exclamation-circle text-warning fs-4 me-3"></i>
                        <div>
                            Bạn đã làm bài thi này <strong id="modalAttempts">0</strong> lần.
                            <span id="modalLimitInfo"></span>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="me-3 mt-1 text-primary"><i class="fas fa-clock fa-lg"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Thời gian làm bài</div>
                                    <div class="text-muted" id="modalDuration">15 phút</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="me-3 mt-1 text-primary"><i class="fas fa-calendar-alt fa-lg"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Thời gian diễn ra</div>
                                    <div class="text-muted" id="modalTimeRange">From - To</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <div class="me-3 mt-1 text-danger"><i class="fas fa-lock fa-lg"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Điều kiện tham gia</div>
                                    <div class="text-muted" id="modalCondition">Nằm trong danh sách thí sinh: Học sinh khối
                                        9</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-center mt-4">
                        <a href="#" id="btnHistory" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-semibold">
                            <i class="fas fa-history me-2"></i>Lịch sử làm bài
                        </a>
                        <a href="#" id="btnStart" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold">
                            Tham gia vòng thi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openTaskModal(btn) {
            const data = btn.dataset;

            document.getElementById('modalTaskTitle').textContent = data.title;
            document.getElementById('modalAttempts').textContent = data.attempts;

            const duration = data.duration > 0 ? data.duration + ' phút' : 'Không giới hạn';
            document.getElementById('modalDuration').textContent = duration;

            document.getElementById('modalTimeRange').textContent = `${data.start} - ${data.deadline}`;

            // Condition Logic
            let conditionText = 'Tất cả học sinh';
            if (data.classTarget && data.classTarget !== 'all' && data.classTarget !== '0') {
                // Check if it looks like a specific class (e.g. 7/4) or just a grade (e.g. 9)
                if (data.classTarget.includes('/')) {
                    conditionText = `Học sinh lớp ${data.classTarget}`;
                } else {
                    conditionText = `Học sinh khối ${data.classTarget}`;
                }
            }
            document.getElementById('modalCondition').textContent = `Nằm trong danh sách thí sinh: ${conditionText}`;

            // Logic buttons
            const btnStart = document.getElementById('btnStart');
            const btnHistory = document.getElementById('btnHistory');
            const baseUrl = "{{ url('/') }}";

            // 1. Reset Start Button to default active state
            btnStart.href = `${baseUrl}/assignments/${data.id}`;
            btnStart.classList.remove('disabled');
            btnStart.style.pointerEvents = 'auto';
            btnStart.style.opacity = '1';
            btnStart.innerHTML = 'Tham gia vòng thi'; // Use innerHTML to allow icon if needed, or textContent

            // 2. Max Attempts Logic
            const maxAttempts = parseInt(data.maxAttempts) || 0;
            const attempts = parseInt(data.attempts) || 0;
            const limitInfo = document.getElementById('modalLimitInfo');

            if (maxAttempts === 0) {
                limitInfo.textContent = '(Không giới hạn số lần làm bài)';
            } else {
                limitInfo.textContent = `(Bạn được phép làm bài ${maxAttempts} lần)`;

                // Disable if limit reached
                if (attempts >= maxAttempts) {
                    btnStart.classList.add('disabled');
                    btnStart.style.pointerEvents = 'none';
                    btnStart.style.opacity = '0.5';
                    btnStart.textContent = 'Đã hết lượt làm bài';
                    btnStart.removeAttribute('href');
                }
            }

            // 3. History Button (Always enabled)
            btnHistory.href = `${baseUrl}/assignments/${data.id}/history`;
            btnHistory.classList.remove('disabled');

            // 4. Expired Check (Overrides Max Attempts)
            if (data.status === 'expired') {
                btnStart.classList.add('disabled');
                btnStart.style.pointerEvents = 'none';
                btnStart.style.opacity = '0.5';
                btnStart.innerHTML = 'Đã kết thúc';
                btnStart.removeAttribute('href');
            }

            // 5. Show Modal
            // Check if bootstrap is available
            if (typeof bootstrap !== 'undefined') {
                const modalEl = document.getElementById('taskDetailModal');
                let modal = bootstrap.Modal.getInstance(modalEl);
                if (!modal) {
                    modal = new bootstrap.Modal(modalEl);
                }
                modal.show();
            } else {
                console.error('Bootstrap 5 not loaded');
                // Fallback or alert?
            }
        }
    </script>
@endsection