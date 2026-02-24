<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduVN AI — Nền tảng học tập thông minh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <!-- Lottie Player -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <style>
        /* ============================================
           ENHANCED COLOR PALETTE
           ============================================ */
        :root {
            /* Primary Blues - Sophisticated Gradient */
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-300: #93c5fd;
            --blue-400: #60a5fa;
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-800: #1e40af;
            --blue-900: #1e3a8a;

            /* Accent Colors */
            --accent-cyan: #06b6d4;
            --accent-violet: #8b5cf6;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;

            /* Semantic Colors */
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --primary-light: #60a5fa;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;

            /* Glass & Shadows */
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(59, 130, 246, 0.15);
            --shadow-sm: 0 1px 2px rgba(59, 130, 246, 0.05);
            --shadow-md: 0 4px 6px rgba(59, 130, 246, 0.07);
            --shadow-lg: 0 10px 15px rgba(59, 130, 246, 0.1);
            --shadow-xl: 0 20px 25px rgba(59, 130, 246, 0.15);
            --shadow-2xl: 0 25px 50px rgba(59, 130, 246, 0.25);

            /* Gradient Backgrounds */
            --gradient-primary: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 50%, #1e40af 100%);
            --gradient-accent: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
            --gradient-bg: linear-gradient(160deg, #eff6ff 0%, #dbeafe 30%, #bfdbfe 60%, #93c5fd 100%);
            --gradient-card: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            --gradient-glow: radial-gradient(ellipse at center, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
        }

        html {
            scroll-behavior: smooth;
            /* Fix: ngăn thanh cuộn ngang xuất hiện do các phần tử absolute/overflow */
            overflow-x: hidden;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--gradient-bg);
            min-height: 100vh;
            color: #1e3a8a;
            overflow-x: hidden;
            /* Fix scroll dư: đảm bảo không có margin/padding nào bị cộng thêm vào chiều cao */
            overflow-y: auto;
            position: relative;
        }

        /* ============================================
           CUSTOM SCROLLBAR — Modern AI Blue Theme
           ============================================ */
        /* Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(59, 130, 246, 0.45) transparent;
        }

        /* Chrome / Edge / Safari */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #60a5fa 0%, #3b82f6 50%, #1d4ed8 100%);
            border-radius: 999px;
            transition: background 0.3s ease, opacity 0.3s ease;
            opacity: 0.55;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #93c5fd 0%, #3b82f6 50%, #2563eb 100%);
            opacity: 1;
        }

        ::-webkit-scrollbar-corner {
            background: transparent;
        }

        /* ============================================
           BACKGROUND EFFECTS
           ============================================ */
        /* Grid pattern */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(59, 130, 246, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        /* Noise overlay */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ============================================
           FLOATING PARTICLES
           ============================================ */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: linear-gradient(135deg, var(--primary), var(--accent-cyan));
            border-radius: 50%;
            opacity: 0.3;
            animation: particleFloat 20s infinite ease-in-out;
        }

        .particle:nth-child(1) {
            left: 10%;
            top: 20%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            left: 20%;
            top: 80%;
            animation-delay: -4s;
            width: 8px;
            height: 8px;
        }

        .particle:nth-child(3) {
            left: 30%;
            top: 40%;
            animation-delay: -8s;
        }

        .particle:nth-child(4) {
            left: 50%;
            top: 60%;
            animation-delay: -12s;
            width: 4px;
            height: 4px;
        }

        .particle:nth-child(5) {
            left: 70%;
            top: 30%;
            animation-delay: -16s;
            width: 10px;
            height: 10px;
        }

        .particle:nth-child(6) {
            left: 80%;
            top: 70%;
            animation-delay: -2s;
        }

        .particle:nth-child(7) {
            left: 90%;
            top: 50%;
            animation-delay: -6s;
            width: 5px;
            height: 5px;
        }

        .particle:nth-child(8) {
            left: 15%;
            top: 60%;
            animation-delay: -10s;
        }

        @keyframes particleFloat {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
                opacity: 0.3;
            }

            25% {
                transform: translate(30px, -30px) rotate(90deg);
                opacity: 0.5;
            }

            50% {
                transform: translate(-20px, 20px) rotate(180deg);
                opacity: 0.2;
            }

            75% {
                transform: translate(40px, 10px) rotate(270deg);
                opacity: 0.4;
            }
        }

        /* ============================================
           BLOB GLOW EFFECTS
           ============================================ */
        .blob-glow {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(60px);
            animation: blobPulse 15s ease-in-out infinite;
        }

        .blob-glow-1 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, transparent 70%);
            top: -10%;
            left: -5%;
            animation-delay: 0s;
        }

        .blob-glow-2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
            bottom: 10%;
            right: -5%;
            animation-delay: -5s;
        }

        .blob-glow-3 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.12) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            animation-delay: -10s;
        }

        .blob-glow-4 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
            bottom: 30%;
            left: 10%;
            animation-delay: -7s;
        }

        @keyframes blobPulse {

            0%,
            100% {
                transform: scale(1) translate(0, 0);
                opacity: 0.6;
            }

            33% {
                transform: scale(1.1) translate(20px, -20px);
                opacity: 0.8;
            }

            66% {
                transform: scale(0.95) translate(-15px, 15px);
                opacity: 0.5;
            }
        }

        /* ============================================
           NAVBAR - GLASS MORPHISM ENHANCED
           ============================================ */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid transparent;
            box-shadow: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-glass.nav-scrolled {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom-color: var(--glass-border);
            box-shadow: var(--shadow-lg);
        }

        .navbar-glass .navbar-brand,
        .navbar-glass .nav-link {
            color: #1e3a8a !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navbar-glass .nav-link {
            position: relative;
            display: inline-block;
        }

        .navbar-glass .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(-50%);
        }

        .navbar-glass .nav-link:hover {
            color: var(--primary) !important;
        }

        .navbar-glass .nav-link:hover::after {
            width: 100%;
        }

        /* ============================================
           NAV BUTTONS — SaaS AI Modern Style
           ============================================ */
        .nav-btn-login {
            padding: 0.45rem 1.4rem;
            /* Bo góc mềm, nhìn hiện đại hơn */
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.01em;
            border: 1.5px solid rgba(59, 130, 246, 0.35);
            color: var(--primary) !important;
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            position: relative;
            overflow: hidden;
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 4px rgba(59, 130, 246, 0.08);
        }

        .nav-btn-login:hover {
            background: rgba(59, 130, 246, 0.09);
            border-color: var(--primary);
            color: var(--primary-dark) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.18);
        }

        .nav-btn-register {
            padding: 0.45rem 1.6rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.875rem;
            letter-spacing: 0.02em;
            border: none;
            color: #fff !important;
            /* Gradient tinh tế hơn — angle nhẹ, không quá rực */
            background: linear-gradient(130deg, #3b82f6 0%, #2563eb 60%, #1d4ed8 100%);
            box-shadow:
                0 4px 14px rgba(59, 130, 246, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
            position: relative;
            overflow: hidden;
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Shine sweep on hover */
        .nav-btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            transition: left 0.45s ease;
            pointer-events: none;
        }

        .nav-btn-register:hover {
            background: linear-gradient(130deg, #60a5fa 0%, #3b82f6 55%, #2563eb 100%);
            color: #fff !important;
            transform: translateY(-2px) scale(1.025);
            box-shadow:
                0 8px 22px rgba(59, 130, 246, 0.46),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .nav-btn-register:hover::before {
            left: 125%;
        }

        /* ============================================
           HERO SECTION - ENHANCED
           ============================================ */
        .hero-section {
            /* Thu gọn tối đa để thấy nút Đăng ký ngay */
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 0.5rem 0 1.5rem;
            overflow: hidden;
        }

        .hero-bg-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 800px;
            height: 800px;
            margin: -400px 0 0 -400px;
            background: var(--gradient-glow);
            pointer-events: none;
            opacity: 0;
            will-change: transform, opacity;
        }

        /* Floating shapes in hero */
        .hero-shapes {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .hero-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }

        .hero-shape-1 {
            width: 300px;
            height: 300px;
            background: var(--primary);
            top: 10%;
            left: 5%;
            animation: shapeFloat 20s ease-in-out infinite;
        }

        .hero-shape-2 {
            width: 200px;
            height: 200px;
            background: var(--accent-cyan);
            bottom: 20%;
            right: 10%;
            animation: shapeFloat 15s ease-in-out infinite reverse;
        }

        .hero-shape-3 {
            width: 150px;
            height: 150px;
            background: var(--accent-violet);
            top: 60%;
            left: 70%;
            animation: shapeFloat 18s ease-in-out infinite;
        }

        @keyframes shapeFloat {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(30px, -40px) scale(1.05);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.95);
            }
        }

        .hero-parallax-wrap {
            position: relative;
            z-index: 1;
        }

        /* Hero Logo with glow effect */
        .hero-logo-box {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow:
                0 15px 40px rgba(59, 130, 246, 0.3),
                0 0 60px rgba(59, 130, 246, 0.15);
            margin: 0 auto 0.5rem;
            opacity: 0;
            transform: scale(0.8) rotate(-10deg);
            filter: blur(10px);
            position: relative;
        }

        .hero-logo-box::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 32px;
            background: var(--gradient-primary);
            z-index: -1;
            filter: blur(20px);
            opacity: 0.5;
            animation: logoGlow 2s ease-in-out infinite alternate;
        }

        @keyframes logoGlow {
            from {
                opacity: 0.3;
                transform: scale(1);
            }

            to {
                opacity: 0.6;
                transform: scale(1.05);
            }
        }

        /* Hero Title */
        .hero-title {
            font-size: 3.25rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            margin-bottom: 0.5rem;
            opacity: 0;
            transform: translateY(30px);
        }

        /* Animated underline */
        .hero-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 4px;
            background: var(--gradient-accent);
            border-radius: 2px;
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hero-title.animated::after {
            width: 150px;
        }

        /* Typing Animation */
        .typing-wrapper {
            min-height: 2rem;
            font-size: 1.2rem;
            color: #475569;
            margin: 0.5rem 0 1.5rem;
            opacity: 0;
        }

        .typing-cursor {
            display: inline-block;
            width: 3px;
            height: 1.2em;
            background: var(--primary);
            margin-left: 4px;
            animation: cursorBlink 1s step-end infinite;
            vertical-align: text-bottom;
        }

        @keyframes cursorBlink {
            50% {
                opacity: 0;
            }
        }

        /* Hero Buttons */
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero-btn-primary {
            background: var(--gradient-primary);
            border: none;
            color: #fff !important;
            padding: 1rem 2.5rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 10px 40px rgba(59, 130, 246, 0.4);
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hero-btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .hero-btn-primary:hover {
            background: var(--gradient-accent);
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 15px 50px rgba(59, 130, 246, 0.5);
        }

        .hero-btn-primary:hover::before {
            opacity: 1;
        }

        .hero-btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(59, 130, 246, 0.3);
            color: var(--primary) !important;
            padding: 1rem 2.5rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1.1rem;
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hero-btn-secondary:hover {
            background: #fff;
            border-color: var(--primary);
            color: var(--primary-dark) !important;
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            opacity: 0;
            animation: fadeInUp 1s ease 2s forwards;
        }

        .scroll-indicator span {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .scroll-indicator .mouse {
            width: 24px;
            height: 38px;
            border: 2px solid var(--primary);
            border-radius: 12px;
            position: relative;
        }

        .scroll-indicator .mouse::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 8px;
            background: var(--primary);
            border-radius: 2px;
            animation: scrollMouse 2s ease-in-out infinite;
        }

        @keyframes scrollMouse {

            0%,
            100% {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }

            50% {
                opacity: 0.3;
                transform: translateX(-50%) translateY(10px);
            }
        }

        @keyframes fadeInUp {
            to {
                opacity: 0.7;
                transform: translateX(-50%) translateY(0);
            }
        }

        /* ============================================
           FEATURE CARDS - ENHANCED 3D
           ============================================ */
        .features-section {
            padding: 6rem 0;
            position: relative;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 3rem;
            opacity: 0;
            transform: translateY(20px);
        }

        .feature-card {
            background: var(--gradient-card);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 24px;
            padding: 2.5rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-md);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            transform: translateY(-12px) rotateX(2deg) rotateY(-2deg);
            box-shadow: var(--shadow-2xl);
            border-color: rgba(59, 130, 246, 0.3);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: var(--gradient-primary);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            position: relative;
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 40px rgba(59, 130, 246, 0.4);
        }

        .feature-icon::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 22px;
            background: var(--gradient-primary);
            z-index: -1;
            filter: blur(15px);
            opacity: 0.3;
            transition: opacity 0.3s ease;
        }

        .feature-card:hover .feature-icon::after {
            opacity: 0.5;
        }

        .feature-card h5 {
            color: #1e3a8a;
            font-weight: 700;
            margin-bottom: 0.75rem;
            transition: color 0.3s ease;
        }

        .feature-card:hover h5 {
            color: var(--primary);
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.7;
        }

        /* Card number indicator */
        .feature-card .card-number {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 4rem;
            font-weight: 800;
            color: rgba(59, 130, 246, 0.05);
            line-height: 1;
        }

        /* ============================================
           DEMO SECTION - ENHANCED
           ============================================ */
        .demo-section {
            padding: 6rem 0;
        }

        .demo-dashboard {
            background: var(--gradient-card);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 28px;
            padding: 2.5rem;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .demo-dashboard::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-accent);
        }

        .demo-stat {
            background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid rgba(59, 130, 246, 0.08);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .demo-stat::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .demo-stat:hover::before {
            transform: scaleX(1);
        }

        .demo-stat:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .demo-stat-value {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .demo-stat small {
            color: #64748b;
            font-weight: 500;
        }

        .demo-table {
            background: #f8fafc;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(59, 130, 246, 0.08);
        }

        .demo-table th {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(6, 182, 212, 0.08) 100%);
            color: #1e3a8a;
            font-weight: 700;
            padding: 1rem 1.25rem;
            border: none;
        }

        .demo-table td {
            color: #475569;
            padding: 1rem 1.25rem;
            border-color: rgba(59, 130, 246, 0.08);
            vertical-align: middle;
        }

        .demo-table tr:hover td {
            background: rgba(59, 130, 246, 0.03);
        }

        .demo-ai-suggestion {
            background: linear-gradient(145deg, #f0fdfa 0%, #ecfeff 100%);
            border: 1px solid rgba(6, 182, 212, 0.2);
            border-radius: 20px;
            padding: 1.5rem 2rem;
            position: relative;
        }

        .demo-ai-suggestion::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--gradient-accent);
            border-radius: 4px 0 0 4px;
        }

        .badge-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* ============================================
           LOTTIE CONTAINER
           ============================================ */
        .lottie-container {
            width: 100%;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lottie-animation {
            width: 80px;
            height: 80px;
        }

        /* ============================================
           FOOTER - ENHANCED
           ============================================ */
        footer {
            padding: 3rem 0;
            border-top: 1px solid rgba(59, 130, 246, 0.1);
            color: #64748b;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        footer a {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        footer a:hover {
            color: var(--primary);
        }

        footer a:hover::after {
            width: 100%;
        }

        /* ============================================
           SCROLL REVEAL ANIMATIONS
           ============================================ */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            filter: blur(10px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal.in-view {
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
        }

        /* ============================================
           BUTTON RIPPLE EFFECT
           ============================================ */
        .btn-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: rippleEffect 0.6s ease-out;
            pointer-events: none;
        }

        @keyframes rippleEffect {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 991px) {
            .navbar-collapse .d-flex {
                margin-top: 1.5rem;
                padding-top: 1.5rem;
                border-top: 1px solid rgba(59, 130, 246, 0.1);
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-logo-box {
                width: 90px;
                height: 90px;
                font-size: 2.25rem;
            }

            .typing-wrapper {
                font-size: 1rem;
            }

            .hero-section {
                /* Responsive: tiếp tục thu gọn cho mobile */
                padding: 3.5rem 0 2rem;
                min-height: 70vh;
            }

            .feature-card {
                padding: 1.75rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .demo-dashboard {
                padding: 1.5rem;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {

            .blob-glow,
            .particle,
            .hero-shape,
            .hero-title::after,
            .scroll-indicator .mouse::before {
                animation: none !important;
            }

            .hero-logo-box,
            .hero-title,
            .typing-wrapper,
            .hero-buttons,
            .reveal {
                transition: opacity 0.3s ease !important;
                transform: none !important;
                filter: none !important;
            }

            .feature-card {
                transition: box-shadow 0.3s ease, border-color 0.3s ease !important;
            }

            .feature-card:hover {
                transform: none !important;
            }
        }
    </style>
</head>

<body>
    <!-- Floating Particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Blob Glow Effects -->
    <div class="blob-glow blob-glow-1"></div>
    <div class="blob-glow blob-glow-2"></div>
    <div class="blob-glow blob-glow-3"></div>
    <div class="blob-glow blob-glow-4"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-glass" id="navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <span class="rounded-3 p-2" style="background: var(--gradient-primary);">
                    <i class="bi bi-robot text-white fs-5"></i>
                </span>
                <span class="fw-bold fs-5">EduVN AI</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-flex gap-3 align-items-center ms-lg-auto mt-3 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn nav-btn-login">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn nav-btn-register">Đăng ký</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg-glow"></div>
        <div class="hero-shapes">
            <div class="hero-shape hero-shape-1"></div>
            <div class="hero-shape hero-shape-2"></div>
            <div class="hero-shape hero-shape-3"></div>
        </div>

        <div class="container text-center position-relative hero-parallax-wrap">
            <!-- Lottie Animation -->
            <div class="lottie-container mb-4">
                <div class="lottie-animation" id="hero-lottie"></div>
            </div>

            <div class="hero-logo-box" id="hero-logo">
                <i class="bi bi-robot text-white"></i>
            </div>

            <h1 class="hero-title" id="hero-title">EduVN AI</h1>

            <div class="typing-wrapper" id="typing-wrapper">
                <span id="typing-text"></span><span class="typing-cursor"></span>
            </div>

            <div class="hero-buttons" id="hero-buttons">
                <a href="{{ route('register') }}" class="btn hero-btn-primary" id="btn-primary">
                    <i class="bi bi-rocket-takeoff me-2"></i>Đăng ký ngay
                </a>
                <a href="#demo" class="btn hero-btn-secondary" id="btn-secondary">
                    <i class="bi bi-play-circle me-2"></i>Xem demo
                </a>
            </div>
        </div>

    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <h2 class="section-title text-center" data-gsap>Tính năng nổi bật</h2>
            <p class="section-subtitle text-center" data-gsub>
                Trải nghiệm công nghệ giáo dục tiên tiến nhất
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card reveal" data-reveal data-delay="0" data-tilt>
                        <span class="card-number">01</span>
                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge-fill text-white"></i>
                        </div>
                        <h5 class="fw-bold">Giao bài nhanh (đa môn)</h5>
                        <p class="mb-0">Tạo và giao bài tập cho mọi môn — Toán, Văn, Anh, Lý, Hóa, Sinh, Sử, Địa, Tin...
                            chỉ trong vài giây với AI thông minh.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card reveal" data-reveal data-delay="100" data-tilt>
                        <span class="card-number">02</span>
                        <div class="feature-icon">
                            <i class="bi bi-check2-all text-white"></i>
                        </div>
                        <h5 class="fw-bold">Chấm điểm tự động</h5>
                        <p class="mb-0">Hệ thống chấm điểm thông minh cho đa môn, tiết kiệm thời gian cho giáo viên và
                            phụ huynh theo dõi.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card reveal" data-reveal data-delay="200" data-tilt>
                        <span class="card-number">03</span>
                        <div class="feature-icon">
                            <i class="bi bi-robot text-white"></i>
                        </div>
                        <h5 class="fw-bold">AI gợi ý luyện tập</h5>
                        <p class="mb-0">Phân tích điểm yếu theo từng môn và đề xuất bài tập phù hợp để cải thiện kết quả
                            học tập.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Section -->
    <section id="demo" class="demo-section">
        <div class="container">
            <h2 class="section-title text-center">Xem trước Dashboard</h2>
            <p class="section-subtitle text-center">
                Giao diện hiện đại, trực quan và dễ sử dụng
            </p>

            <div class="demo-dashboard reveal" data-reveal>
                <!-- Stats Row -->
                <h6 class="mb-4 fw-bold text-uppercase" style="color: var(--primary); letter-spacing: 1px;">
                    <i class="bi bi-graph-up me-2"></i>Thống kê nhanh
                </h6>
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="demo-stat">
                            <div class="demo-stat-value">8.2</div>
                            <small class="d-block mt-1">Điểm trung bình</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="demo-stat">
                            <div class="demo-stat-value">56</div>
                            <small class="d-block mt-1">Bài đã hoàn thành</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="demo-stat">
                            <div class="demo-stat-value">85%</div>
                            <small class="d-block mt-1">Tỉ lệ đúng</small>
                        </div>
                    </div>
                </div>

                <!-- Progress Table -->
                <h6 class="mb-4 fw-bold text-uppercase" style="color: var(--primary); letter-spacing: 1px;">
                    <i class="bi bi-book me-2"></i>Tiến độ theo môn
                </h6>
                <div class="demo-table mb-5">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-collection me-2"></i>Môn</th>
                                <th><i class="bi bi-file-text me-2"></i>Số bài</th>
                                <th><i class="bi bi-star me-2"></i>Điểm TB</th>
                                <th><i class="bi bi-check-circle me-2"></i>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Toán</strong></td>
                                <td>12</td>
                                <td>8.5</td>
                                <td><span class="badge-success">Tốt</span></td>
                            </tr>
                            <tr>
                                <td><strong>Ngữ văn</strong></td>
                                <td>8</td>
                                <td>7.8</td>
                                <td><span class="badge-success">Tốt</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tiếng Anh</strong></td>
                                <td>10</td>
                                <td>6.2</td>
                                <td><span class="badge-warning">Cần cải thiện</span></td>
                            </tr>
                            <tr>
                                <td><strong>Vật lý</strong></td>
                                <td>9</td>
                                <td>8.0</td>
                                <td><span class="badge-success">Tốt</span></td>
                            </tr>
                            <tr>
                                <td><strong>Hóa học</strong></td>
                                <td>7</td>
                                <td>7.5</td>
                                <td><span class="badge-success">Tốt</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tin học</strong></td>
                                <td>17</td>
                                <td>9.0</td>
                                <td><span class="badge-success">Tốt</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- AI Suggestion -->
                <h6 class="mb-4 fw-bold text-uppercase" style="color: var(--primary); letter-spacing: 1px;">
                    <i class="bi bi-lightbulb me-2"></i>Gợi ý luyện tập AI
                </h6>
                <div class="demo-ai-suggestion">
                    <p class="mb-2">
                        <i class="bi bi-exclamation-circle-fill text-info me-2"></i>
                        <strong>Phát hiện điểm yếu:</strong>
                        <span class="badge bg-danger rounded-pill me-1">Tiếng Anh (Từ vựng)</span>
                        <span class="badge bg-warning rounded-pill me-1 text-dark">Toán (Hàm số)</span>
                    </p>
                    <p class="mb-0 text-muted">
                        <i class="bi bi-arrow-right-circle me-2"></i>
                        <strong>Đề xuất:</strong> 10 câu luyện tập + 1 bài kiểm tra ngắn
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="cta-box rounded-4 p-5 text-center"
                style="background: var(--gradient-primary); position: relative; overflow: hidden;">
                <div class="position-relative z-1">
                    <h2 class="text-white fw-bold mb-3">Sẵn sàng thay đổi cách học?</h2>
                    <p class="text-white-50 mb-4 fs-5">Tham gia ngay hôm nay để trải nghiệm công nghệ giáo dục tiên tiến
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-bold px-5">
                        <i class="bi bi-arrow-right me-2"></i>Bắt đầu ngay
                    </a>
                </div>
                <!-- Decorative circles -->
                <div
                    style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -100px; right: -50px;">
                </div>
                <div
                    style="position: absolute; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; bottom: -50px; left: 10%;">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container text-center">
            <div class="mb-3">
                <a class="navbar-brand d-flex align-items-center justify-content-center gap-2" href="/">
                    <span class="rounded-2 p-1" style="background: var(--gradient-primary);">
                        <i class="bi bi-robot text-white fs-5"></i>
                    </span>
                    <span class="fw-bold">EduVN AI</span>
                </a>
            </div>
            <p class="mb-2">© 2026 EduVN AI — Nền tảng học tập thông minh</p>
            <p class="mb-0 small">
                <a href="#">Chính sách bảo mật</a>
                <span class="mx-2">•</span>
                <a href="#">Điều khoản sử dụng</a>
                <span class="mx-2">•</span>
                <a href="#">Hỗ trợ</a>
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

    <script>
        (function () {
            'use strict';

            // Check for reduced motion preference
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Register GSAP ScrollTrigger
            if (!reducedMotion) {
                gsap.registerPlugin(ScrollTrigger);
            }

            // Prevent scroll restoration issues
            if ('scrollRestoration' in history) {
                history.scrollRestoration = 'manual';
            }

            // Initial scroll to top
            document.addEventListener('DOMContentLoaded', function () {
                window.scrollTo(0, 0);
                if (location.hash) {
                    history.replaceState(null, '', location.pathname);
                }
            });

            window.addEventListener('load', function () {
                window.scrollTo(0, 0);

                // Initialize animations after page load
                setTimeout(initAnimations, 100);
            });

            // Initialize GSAP and Lottie animations
            function initAnimations() {
                // Lottie Animation
                const lottieContainer = document.getElementById('hero-lottie');
                if (lottieContainer && !reducedMotion) {
                    lottie.loadAnimation({
                        container: lottieContainer,
                        renderer: 'svg',
                        loop: true,
                        autoplay: true,
                        path: 'https://assets2.lottiefiles.com/packages/lf20_qp1q7mct.json'
                    });
                }

                // GSAP Hero Animations
                if (!reducedMotion) {
                    initGSAPAnimations();
                }

                // Add loaded class for CSS animations
                document.body.classList.add('loaded');
            }

            // GSAP Animations
            function initGSAPAnimations() {
                const tl = gsap.timeline();

                // Hero section entrance animation
                tl.fromTo('#hero-logo',
                    { scale: 0.8, rotation: -10, opacity: 0, filter: 'blur(10px)' },
                    { scale: 1, rotation: 0, opacity: 1, filter: 'blur(0px)', duration: 0.8, ease: 'back.out(1.7)' }
                )
                    .fromTo('#hero-title',
                        { y: 30, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.6, ease: 'power2.out' },
                        '-=0.4'
                    )
                    .add(() => {
                        document.getElementById('hero-title').classList.add('animated');
                    })
                    .fromTo('#typing-wrapper',
                        { y: 20, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.5, ease: 'power2.out' },
                        '-=0.3'
                    )
                    .fromTo('#hero-buttons',
                        { y: 20, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.5, ease: 'power2.out' },
                        '-=0.3'
                    );

                // Parallax effect on mouse move
                const heroSection = document.querySelector('.hero-section');
                const heroLogo = document.getElementById('hero-logo');
                const heroTitle = document.getElementById('hero-title');
                const heroBgGlow = document.querySelector('.hero-bg-glow');

                heroSection.addEventListener('mousemove', function (e) {
                    if (reducedMotion) return;

                    const cx = window.innerWidth / 2;
                    const cy = window.innerHeight / 2;
                    const dx = (e.clientX - cx) / cx;
                    const dy = (e.clientY - cy) / cy;

                    gsap.to(heroLogo, {
                        x: dx * 15,
                        y: dy * 15,
                        duration: 0.5,
                        ease: 'power2.out'
                    });

                    gsap.to(heroTitle, {
                        x: dx * 8,
                        y: dy * 8,
                        duration: 0.5,
                        ease: 'power2.out'
                    });

                    gsap.to(heroBgGlow, {
                        x: dx * 20,
                        y: dy * 20,
                        duration: 0.5,
                        ease: 'power2.out'
                    });
                });

                // ScrollTrigger for section reveals
                gsap.utils.toArray('.section-title, .section-subtitle').forEach(function (el) {
                    gsap.fromTo(el,
                        { y: 20, opacity: 0 },
                        {
                            y: 0,
                            opacity: 1,
                            duration: 0.6,
                            ease: 'power2.out',
                            scrollTrigger: {
                                trigger: el,
                                start: 'top 80%',
                                toggleActions: 'play none none reverse'
                            }
                        }
                    );
                });

                // Feature cards stagger animation
                gsap.fromTo('.feature-card',
                    { y: 40, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.6,
                        stagger: 0.15,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: '#features',
                            start: 'top 70%',
                            toggleActions: 'play none none reverse'
                        }
                    }
                );

                // Demo dashboard animation
                gsap.fromTo('.demo-dashboard',
                    { y: 30, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.7,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: '#demo',
                            start: 'top 70%',
                            toggleActions: 'play none none reverse'
                        }
                    }
                );
            }

            // Navbar scroll effect
            window.addEventListener('scroll', function () {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('nav-scrolled');
                } else {
                    navbar.classList.remove('nav-scrolled');
                }
            }, { passive: true });

            // Scroll reveal with Intersection Observer
            const revealEls = document.querySelectorAll('[data-reveal]');
            const revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const delay = el.getAttribute('data-delay') || 0;
                        setTimeout(function () {
                            el.classList.add('in-view');
                        }, parseInt(delay));
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            revealEls.forEach(function (el) {
                revealObserver.observe(el);
            });

            // 3D Tilt effect for cards
            document.querySelectorAll('[data-tilt]').forEach(function (card) {
                if (reducedMotion) return;

                card.addEventListener('mousemove', function (e) {
                    const rect = card.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;

                    const maxRotation = 8;
                    const rotateX = -y * maxRotation;
                    const rotateY = x * maxRotation;

                    gsap.to(card, {
                        rotateX: rotateX,
                        rotateY: rotateY,
                        duration: 0.3,
                        ease: 'power2.out'
                    });
                });

                card.addEventListener('mouseleave', function () {
                    gsap.to(card, {
                        rotateX: 0,
                        rotateY: 0,
                        duration: 0.3,
                        ease: 'power2.out'
                    });
                });
            });

            // Button ripple effect
            function createRipple(e, btn) {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const ripple = document.createElement('span');
                ripple.className = 'btn-ripple';
                ripple.style.left = (x - 10) + 'px';
                ripple.style.top = (y - 10) + 'px';
                ripple.style.width = '20px';
                ripple.style.height = '20px';

                btn.appendChild(ripple);

                setTimeout(function () {
                    ripple.remove();
                }, 600);
            }

            document.getElementById('btn-primary').addEventListener('click', function (e) {
                createRipple(e, this);
            });

            document.getElementById('btn-secondary').addEventListener('click', function (e) {
                createRipple(e, this);
            });

            // Typing animation
            const phrases = [
                'Giao bài nhanh cho mọi môn học.',
                'Chấm điểm tự động trong vài giây.',
                'AI gợi ý luyện tập theo điểm yếu.',
                'Theo dõi tiến độ Toán • Văn • Anh • Lý • Hóa...',
                'Học thông minh hơn, tiến bộ rõ ràng hơn.'
            ];

            let phraseIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            const typingEl = document.getElementById('typing-text');

            function type() {
                if (!typingEl) return;

                const current = phrases[phraseIndex];

                if (isDeleting) {
                    charIndex--;
                    typingEl.textContent = current.substring(0, charIndex);

                    if (charIndex === 0) {
                        isDeleting = false;
                        phraseIndex = (phraseIndex + 1) % phrases.length;
                        setTimeout(type, 500);
                    } else {
                        setTimeout(type, 30);
                    }
                } else {
                    charIndex++;
                    typingEl.textContent = current.substring(0, charIndex);

                    if (charIndex === current.length) {
                        isDeleting = true;
                        setTimeout(type, 2500);
                    } else {
                        setTimeout(type, 60);
                    }
                }
            }

            // Start typing after hero animation
            setTimeout(type, 2000);

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        })();
    </script>
</body>

</html>