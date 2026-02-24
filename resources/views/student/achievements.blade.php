@extends('student.layout')

@section('title', 'Thành tích')

@section('custom_styles')
    <style>
        /* Premium Streak Card */
        .streak-card-premium {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 1.25rem;
            color: white;
            min-height: 180px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .streak-card-premium:hover {
            transform: translateY(-4px) scale(1.02);
        }

        /* Color themes */
        .streak-card-premium.streak-orange {
            background: linear-gradient(145deg, #FF6B35 0%, #F7931E 50%, #FFB347 100%);
            box-shadow: 0 10px 40px rgba(255, 107, 53, 0.5), 0 0 60px rgba(247, 147, 30, 0.3) inset;
        }

        .streak-card-premium.streak-red {
            background: linear-gradient(145deg, #DC3545 0%, #FF5252 50%, #FF7B7B 100%);
            box-shadow: 0 10px 40px rgba(220, 53, 69, 0.5), 0 0 60px rgba(255, 82, 82, 0.3) inset;
        }

        .streak-card-premium.streak-purple {
            background: linear-gradient(145deg, #7B2CBF 0%, #9D4EDD 50%, #C77DFF 100%);
            box-shadow: 0 10px 40px rgba(123, 44, 191, 0.5), 0 0 60px rgba(157, 78, 221, 0.3) inset;
        }

        .streak-card-premium.streak-green {
            background: linear-gradient(145deg, #059669 0%, #10B981 50%, #34D399 100%);
            box-shadow: 0 10px 40px rgba(16, 185, 129, 0.5), 0 0 60px rgba(52, 211, 153, 0.3) inset;
        }

        .streak-card-premium.streak-blue {
            background: linear-gradient(145deg, #2563EB 0%, #3B82F6 50%, #60A5FA 100%);
            box-shadow: 0 10px 40px rgba(59, 130, 246, 0.5), 0 0 60px rgba(96, 165, 250, 0.3) inset;
        }

        /* Animated particles */
        .streak-particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .streak-particles span {
            position: absolute;
            width: 8px;
            height: 8px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: particleFloat 4s ease-in-out infinite;
        }

        .streak-particles span:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
        }

        .streak-particles span:nth-child(2) {
            left: 30%;
            animation-delay: 0.8s;
            width: 6px;
            height: 6px;
        }

        .streak-particles span:nth-child(3) {
            left: 50%;
            animation-delay: 1.6s;
        }

        .streak-particles span:nth-child(4) {
            left: 70%;
            animation-delay: 2.4s;
            width: 5px;
            height: 5px;
        }

        .streak-particles span:nth-child(5) {
            left: 85%;
            animation-delay: 3.2s;
            width: 7px;
            height: 7px;
        }

        @keyframes particleFloat {

            0%,
            100% {
                bottom: -20px;
                opacity: 0;
                transform: translateX(0);
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                bottom: 120%;
                opacity: 0;
                transform: translateX(20px);
            }
        }

        /* Glowing orb */
        .streak-glow-orb {
            position: absolute;
            top: -30%;
            right: -20%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.4) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(20px);
            animation: orbPulse 3s ease-in-out infinite;
        }

        @keyframes orbPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.3);
                opacity: 0.8;
            }
        }

        /* Content layout */
        .streak-content {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .streak-main {
            flex: 1;
        }

        .streak-number-wrap {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 4px;
        }

        .streak-number {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: numberPop 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes numberPop {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            60% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .streak-emoji {
            font-size: 1.8rem;
            animation: emojiWiggle 2s ease-in-out infinite;
        }

        @keyframes emojiWiggle {

            0%,
            100% {
                transform: rotate(-5deg);
            }

            50% {
                transform: rotate(5deg);
            }
        }

        .streak-label {
            font-size: 0.95rem;
            font-weight: 600;
            opacity: 0.95;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .streak-sublabel {
            font-size: 0.8rem;
            opacity: 0.85;
            margin-top: 2px;
        }

        /* Fire icon with rings */
        .streak-fire-wrap {
            position: relative;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fire-ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: ringExpand 2s ease-out infinite;
        }

        .fire-ring.delay-1 {
            animation-delay: 0.6s;
        }

        .fire-ring.delay-2 {
            animation-delay: 1.2s;
        }

        @keyframes ringExpand {
            0% {
                transform: scale(0.5);
                opacity: 1;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        .streak-fire-icon {
            font-size: 2rem;
            animation: fireFlame 0.5s ease-in-out infinite alternate;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        @keyframes fireFlame {
            0% {
                transform: scale(1) translateY(0);
            }

            100% {
                transform: scale(1.15) translateY(-3px);
            }
        }

        /* Progress bar */
        .streak-progress-wrap {
            position: relative;
            z-index: 2;
            margin-top: 12px;
        }

        .streak-progress-bar {
            height: 6px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            overflow: hidden;
        }

        .streak-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.95));
            border-radius: 10px;
            transition: width 0.6s ease;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .streak-progress-text {
            font-size: 0.7rem;
            opacity: 0.8;
            text-align: right;
            margin-top: 4px;
        }

        /* Milestone badge */
        .milestone-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(5px);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            animation: badgeBounce 1s ease infinite;
        }

        @keyframes badgeBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-3px);
            }
        }

        .streak-card-premium.milestone {
            animation: milestoneGlow 2s ease-in-out infinite;
        }

        @keyframes milestoneGlow {

            0%,
            100% {
                box-shadow: 0 10px 40px currentColor, 0 0 0 0 rgba(255, 255, 255, 0.4);
            }

            50% {
                box-shadow: 0 10px 50px currentColor, 0 0 0 10px rgba(255, 255, 255, 0);
            }
        }

        /* KPI Cards */
        .kpi-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.25rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .kpi-card .icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .kpi-card .icon-wrap.star {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            color: #F59E0B;
        }

        .kpi-card .icon-wrap.check {
            background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
            color: #10B981;
        }

        .streak-card-long {
            width: 100%;
            min-height: 110px;
            padding: 16px 20px;
            border-radius: 18px;
            background: linear-gradient(135deg, #ff512f, #f09819);
            color: white;
            box-shadow: 0 10px 20px rgba(255, 87, 34, 0.35);
            transition: 0.25s ease;
        }

        .streak-card-long:hover {
            transform: translateY(-3px) scale(1.01);
        }

        .streak-main {
            display: flex;
            flex-direction: column;
        }

        .streak-number-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .streak-number {
            font-size: 36px;
            font-weight: 800;
        }

        .streak-emoji {
            font-size: 30px;
        }

        .streak-label {
            font-size: 14px;
            opacity: 0.9;
        }

        .icon-wrap.check i {
            font-size: 36px;
            opacity: 0.9;
        }
    </style>
@endsection

@section('content')
    @php
        // Determine streak color class
        $streak = $streak ?? 0;
        if ($streak >= 21) {
            $streakClass = 'streak-blue';
            $streakEmoji = '💎';
        } elseif ($streak >= 11) {
            $streakClass = 'streak-green';
            $streakEmoji = '🌟';
        } elseif ($streak >= 6) {
            $streakClass = 'streak-purple';
            $streakEmoji = '💜';
        } elseif ($streak >= 4) {
            $streakClass = 'streak-red';
            $streakEmoji = '🔥';
        } else {
            $streakClass = 'streak-orange';
            $streakEmoji = '🔥';
        }

        // Check for milestone
        $isMilestone = in_array($streak, [3, 10, 15, 20, 30, 50, 100]);
    @endphp

    <div class="row g-3 mb-4">
        {{-- Average Score --}}
        <div class="col-12 col-md-4">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-0 fs-4 fw-bold">{{ $avgScore ?? 0 }}</p>
                        <p class="mb-0 small text-muted">Điểm trung bình</p>
                    </div>
                    <div class="icon-wrap star"><i class="bi bi-star-fill"></i></div>
                </div>
            </div>
        </div>

        {{-- Completed Assignments --}}
        <div class="col-12 col-md-4">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-0 fs-4 fw-bold">{{ $completedCount ?? 0 }}</p>
                        <p class="mb-0 small text-muted">Bài đã hoàn thành</p>
                    </div>
                    <div class="icon-wrap check"><i class="bi bi-check-circle-fill"></i></div>
                </div>
            </div>
        </div>

        {{-- Streak Card - Premium Design --}}
        <div class="col-12 col-md-4">
            <div class="streak-card-premium {{ $streakClass }} {{ $isMilestone ? 'milestone' : '' }}">
                {{-- Animated particles background --}}
                <div class="streak-particles">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>

                {{-- Glowing orb --}}
                <div class="streak-glow-orb"></div>
                {{-- Content --}}
                <div class="col-13 col-md-11">
                    <div class="kpi-card streak-card-long">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="streak-content">
                                <div class="streak-main">
                                    <div class="streak-number-wrap">
                                        <span class="streak-number">{{ $streak }}</span>
                                        <span class="streak-emoji">{{ $streakEmoji }}</span>
                                    </div>
                                    <div class="streak-label">Chuỗi ngày học</div>
                                </div>
                            </div>
                            <div class="icon-wrap check">
                                <i class="bi bi-fire"></i>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Assignment History --}}
        <div class="content-card">
            <div class="card-header-custom">Lịch sử bài đã làm</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Tên bài</th>
                            <th>Môn</th>
                            <th>Điểm</th>
                            <th>Ngày làm</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history ?? [] as $submission)
                            <tr>
                                <td>{{ Str::limit(optional($submission->assignment)->title ?? 'N/A', 30) }}</td>
                                <td>{{ optional($submission->assignment)->subject ?? 'N/A' }}</td>
                                <td>
                                    @php $score = $submission->total_score ?? 0; @endphp
                                    <span
                                        class="fw-semibold {{ $score >= 8 ? 'text-success' : ($score >= 5 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($score, 1) }}
                                    </span>
                                </td>
                                <td>
                                    @if($submission->submitted_at)
                                        {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d/m/Y') }}
                                    @else
                                        --
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('student.assignments.result', $submission->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Xem chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                    Chưa có bài nào được chấm điểm
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($isMilestone)
            <script>
                // Celebration effect for milestones
                document.addEventListener('DOMContentLoaded', function () {
                    const streakCard = document.querySelector('.streak-card.milestone');
                    if (streakCard) {
                        // Add confetti or particles effect here if desired
                        streakCard.style.animation = 'pulse 0.5s ease-in-out 3';
                    }
                });
            </script>
        @endif
@endsection