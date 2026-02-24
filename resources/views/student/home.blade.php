@extends('student.layout')

@section('title', 'Trang chủ')

@section('content')
    <div class="hero-card">
        <h2>Chào mừng đến với EduVN AI 👋</h2>
        <p class="subtitle">Nền tảng giao bài – chấm điểm tự động – gợi ý luyện tập thông minh cho học sinh Việt Nam.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('student.tasks') }}" class="btn btn-primary btn-primary-custom">Xem nhiệm vụ</a>
            <a href="{{ route('student.ai') }}" class="btn btn-outline-custom">Hỏi AI ngay</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="feature-card">
                <div class="icon-wrap"><i class="bi bi-lightning-charge-fill"></i></div>
                <h6 class="fw-semibold mb-2">Giao bài nhanh</h6>
                <p class="text-muted small mb-0">Giáo viên giao bài tập trực tuyến, học sinh nhận ngay và làm bài mọi lúc
                    mọi nơi.</p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="feature-card">
                <div class="icon-wrap"><i class="bi bi-check2-all"></i></div>
                <h6 class="fw-semibold mb-2">Chấm điểm tự động</h6>
                <p class="text-muted small mb-0">Hệ thống chấm bài trắc nghiệm và gợi ý chấm tự luận, tiết kiệm thời gian.
                </p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="feature-card">
                <div class="icon-wrap"><i class="bi bi-robot"></i></div>
                <h6 class="fw-semibold mb-2">AI gợi ý luyện tập</h6>
                <p class="text-muted small mb-0">Dựa trên lỗi sai, AI đề xuất bài luyện tập phù hợp để bạn tiến bộ nhanh
                    hơn.</p>
            </div>
        </div>
    </div>

    <div class="content-card shadow-lg rounded-3 overflow-hidden bg-white">
        <div class="card-header-custom bg-gradient-primary text-white py-3 px-4 d-flex align-items-center">
            <i class="bi bi-graph-up me-2 fs-5"></i>
            <h5 class="mb-0 fw-semibold">Demo EduVN AI Dashboard</h5>
        </div>
        <div class="p-4">
            <!-- Dashboard with Real Data -->
            <div class="demo-dashboard">
                <div class="mb-5">
                    <h5 class="fw-bold text-secondary mb-4">Thống kê nhanh</h5>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                                <div class="card-body p-4 text-center">
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <i class="bi bi-star-fill text-primary fs-3"></i>
                                    </div>
                                    <h2 class="fw-bold text-primary mb-1">{{ $avgScore }}</h2>
                                    <p class="text-muted mb-0">Điểm trung bình</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                                <div class="card-body p-4 text-center">
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <i class="bi bi-check-circle-fill text-success fs-3"></i>
                                    </div>
                                    <h2 class="fw-bold text-primary mb-1">{{ $completedCount }}</h2>
                                    <p class="text-muted mb-0">Bài đã hoàn thành</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                                <div class="card-body p-4 text-center">
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <i class="bi bi-bar-chart-fill text-info fs-3"></i>
                                    </div>
                                    <h2 class="fw-bold text-primary mb-1">{{ $correctRate }}%</h2>
                                    <p class="text-muted mb-0">Tỉ lệ đúng</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h5 class="fw-bold text-secondary mb-4">Tiến độ theo môn</h5>
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3 ps-4">Môn</th>
                                        <th class="py-3">Số bài</th>
                                        <th class="py-3">Điểm TB</th>
                                        <th class="py-3 pe-4">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subjectStats as $subject => $stat)
                                        <tr class="border-bottom">
                                            <td class="ps-4 fw-semibold">{{ $subject }}</td>
                                            <td>{{ $stat['count'] }}</td>
                                            <td class="fw-bold text-dark">
                                                {{ $stat['avg_score'] > 0 ? $stat['avg_score'] : '--' }}
                                            </td>
                                            <td class="pe-4">
                                                @if($stat['avg_score'] >= 8.0)
                                                    <span
                                                        class="badge bg-success-subtle text-success fw-normal px-3 py-2 rounded-pill">Tốt</span>
                                                @elseif($stat['avg_score'] >= 6.5)
                                                    <span
                                                        class="badge bg-primary-subtle text-primary fw-normal px-3 py-2 rounded-pill">Khá</span>
                                                @elseif($stat['avg_score'] > 0)
                                                    <span
                                                        class="badge bg-warning-subtle text-warning fw-normal px-3 py-2 rounded-pill">Cần
                                                        cải thiện</span>
                                                @else
                                                    <span
                                                        class="badge bg-secondary-subtle text-secondary fw-normal px-3 py-2 rounded-pill">Chưa
                                                        có điểm</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                Chưa có dữ liệu bài tập nào.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS for modern enhancements -->
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 50%, #06b6d4 100%);
        }

        .content-card {
            transition: transform 0.2s ease-in-out;
        }

        .content-card:hover {
            transform: translateY(-5px);
        }

        .card-body {
            transition: background-color 0.3s;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge {
            font-size: 0.875rem;
        }
    </style>
@endsection