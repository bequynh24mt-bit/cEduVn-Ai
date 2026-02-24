@extends('student/layout')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/3.0.6/purify.min.js"></script>
    <!-- Highlight.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

    <!-- MathJax -->
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']],
                processEscapes: true
            },
            svg: { fontCache: 'global' }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        * {
            user-select: none;
            -webkit-user-select: none;
            -ms-user-select: none;
        }

        /* ============================================
                                   PREMIUM LIGHT THEME - LINEAR.APP + APPLE MOTION STYLE
                                   ============================================ */

        :root {
            /* Light Theme Colors */
            --bg-primary: #ffffff;
            --bg-secondary: #f7f8fa;
            --bg-tertiary: #f1f5f9;
            --bg-card: #ffffff;

            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-tertiary: #94a3b8;

            --border-light: #e5e7eb;
            --border-medium: #d1d5db;

            /* Accent Gradient - Purple to Cyan */
            --accent-gradient: linear-gradient(135deg, #7c3aed 0%, #06b6d4 100%);
            --accent-purple: #7c3aed;
            --accent-cyan: #06b6d4;

            /* Shadows - Premium Soft */
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.04), 0 1px 3px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.07), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -4px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.06);
            --shadow-glow: 0 0 30px rgba(124, 58, 237, 0.15);

            /* Layout */
            --sidebar-width: 260px;
            --header-height: 60px;

            /* Transitions */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-normal: 250ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-smooth: 400ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Page Load Animation */
        @keyframes page-enter {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ============================================
                                   MAIN LAYOUT
                                   ============================================ */
        .gpt-layout {
            display: flex;
            height: calc(100vh - 64px);
            background: var(--bg-primary) !important;
            overflow: hidden;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            margin-top: -24px;
            position: relative;
            animation: page-enter 0.5s var(--transition-smooth);
        }

        .gpt-layout::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(ellipse 60% 40% at 20% 0%, rgba(124, 58, 237, 0.04) 0%, transparent 50%),
                radial-gradient(ellipse 50% 30% at 80% 100%, rgba(6, 182, 212, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* ============================================
                                   SIDEBAR - PREMIUM LIGHT
                                   ============================================ */
        .gpt-sidebar {
            width: var(--sidebar-width);
            background: var(--bg-secondary) !important;
            border-right: 1px solid var(--border-light) !important;
            display: flex;
            flex-direction: column;
            height: 100%;
            z-index: 100;
            position: relative;
            animation: slide-in-left 0.4s var(--transition-smooth);
        }

        @keyframes slide-in-left {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .sidebar-header {
            padding: 16px;
        }

        .new-chat-btn {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-card) !important;
            border: 1px solid var(--border-light) !important;
            border-radius: 14px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-primary) !important;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s var(--transition-normal);
            box-shadow: var(--shadow-sm);
        }

        .new-chat-btn:hover {
            transform: translateY(-2px);
            border-color: var(--accent-purple) !important;
            box-shadow: var(--shadow-md), 0 0 20px rgba(124, 58, 237, 0.1);
        }

        .new-chat-btn:active {
            transform: translateY(0) scale(0.98);
        }

        .history-list {
            flex: 1;
            overflow-y: auto;
            padding: 0 10px;
            animation: fade-in 0.5s var(--transition-smooth) 0.1s backwards;
        }

        .history-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 12px;
            cursor: pointer;
            color: var(--text-secondary) !important;
            font-size: 14px;
            transition: all 0.25s var(--transition-normal);
            margin-bottom: 4px;
            position: relative;
            background: transparent;
        }

        .history-item:hover {
            background: var(--bg-tertiary) !important;
            color: var(--text-primary) !important;
            transform: translateX(4px);
        }

        .history-item.active {
            background: var(--accent-gradient) !important;
            color: white !important;
            box-shadow: var(--shadow-glow);
            transform: scale(1.02);
        }

        .history-item .title {
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .history-item .actions {
            opacity: 0;
            transition: opacity 0.2s;
            display: flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
            margin-left: 8px;
            z-index: 10;
        }

        .history-item:hover .actions,
        .history-item.active .actions {
            opacity: 1;
        }

        .btn-icon {
            background: transparent;
            border: none;
            color: var(--text-tertiary);
            padding: 6px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-icon:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--text-primary);
        }

        .btn-icon.text-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .btn-icon.text-primary:hover {
            background: rgba(124, 58, 237, 0.1);
            color: var(--accent-purple);
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border-light) !important;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .user-avatar-small {
            width: 36px;
            height: 36px;
            background: var(--accent-gradient);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
            transition: transform 0.3s var(--transition-normal);
        }

        .user-avatar-small:hover {
            transform: scale(1.1) rotate(5deg);
        }

        /* ============================================
                                   MAIN CONTENT
                                   ============================================ */
        .gpt-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            height: 100%;
            z-index: 1;
            animation: fade-in 0.5s var(--transition-smooth);
        }

        @keyframes fade-in {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Header */
        .gpt-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
            pointer-events: none;
        }

        .gpt-header>* {
            pointer-events: auto;
        }

        .mobile-menu-btn {
            background: var(--bg-card);
            border: 1px solid var(--border-light) !important;
            border-radius: 12px;
            padding: 10px 14px;
            color: var(--text-secondary);
            transition: all 0.25s var(--transition-normal);
            box-shadow: var(--shadow-sm);
        }

        .mobile-menu-btn:hover {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .model-badge {
            background: var(--bg-card);
            padding: 8px 20px;
            border-radius: 24px;
            font-weight: 600;
            color: var(--text-primary);
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-md);
            margin: 0 auto;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s var(--transition-normal);
        }

        .model-badge:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg), 0 0 20px rgba(124, 58, 237, 0.1);
        }

        .model-badge .sparkle {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: sparkle-pulse 2s ease-in-out infinite;
        }

        @keyframes sparkle-pulse {

            0%,
            100% {
                filter: drop-shadow(0 0 3px rgba(124, 58, 237, 0.5));
                transform: scale(1);
            }

            50% {
                filter: drop-shadow(0 0 8px rgba(124, 58, 237, 0.8));
                transform: scale(1.1);
            }
        }

        /* Chat Container */
        .gpt-chat-container {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 80px 0 180px;
            width: 100%;
            scroll-behavior: smooth;
            position: relative;
            z-index: 1;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .gpt-chat-container::-webkit-scrollbar {
            display: none;
        }

        .history-list {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .history-list::-webkit-scrollbar {
            display: none;
        }

        /* Header auto-hide on scroll (chat header only, navbar stays) */
        .gpt-header {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                filter 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform, opacity, filter;
        }

        .gpt-header.header-hidden {
            transform: translateY(-120%);
            opacity: 0;
            filter: blur(4px);
            pointer-events: none;
        }

        /* ============================================
                                   WELCOME SCREEN - PREMIUM ANIMATED
                                   ============================================ */
        .welcome-screen {
            max-width: 720px;
            margin: 0 auto;
            text-align: center;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 60vh;
            justify-content: center;
            animation: welcome-enter 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes welcome-enter {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
                filter: blur(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        .welcome-screen.hidden {
            display: none;
        }

        /* Robot Avatar - Float Animation */
        .logo-wrapper {
            position: relative;
            margin-bottom: 32px;
            animation: avatar-float 4s ease-in-out infinite;
        }

        @keyframes avatar-float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            25% {
                transform: translateY(-12px) rotate(2deg);
            }

            50% {
                transform: translateY(0) rotate(0deg);
            }

            75% {
                transform: translateY(8px) rotate(-2deg);
            }
        }

        .logo-wrapper::before {
            content: '';
            position: absolute;
            inset: -30px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: glow-pulse 3s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes glow-pulse {

            0%,
            100% {
                opacity: 0.5;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.15);
            }
        }

        .robot-avatar-large {
            width: 110px;
            height: 110px;
            background: var(--accent-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 10px 40px rgba(124, 58, 237, 0.25),
                0 0 60px rgba(6, 182, 212, 0.1),
                inset 0 -4px 10px rgba(0, 0, 0, 0.1),
                inset 0 4px 10px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s var(--transition-normal);
        }

        .robot-avatar-large:hover {
            transform: scale(1.08) rotate(5deg);
        }

        .robot-avatar-large::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg,
                    transparent 30%,
                    rgba(255, 255, 255, 0.2) 50%,
                    transparent 70%);
            animation: shimmer 4s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%) rotate(45deg);
            }

            100% {
                transform: translateX(100%) rotate(45deg);
            }
        }

        .robot-avatar-large svg {
            width: 60px;
            height: 60px;
            fill: white;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.15));
            position: relative;
            z-index: 1;
        }

        /* Welcome Text */
        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
            background: linear-gradient(135deg, #0f172a 0%, #7c3aed 50%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: welcome-enter 0.6s 0.1s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
        }

        .welcome-subtitle {
            font-size: 1.15rem;
            color: var(--text-secondary);
            margin-bottom: 48px;
            line-height: 1.6;
            animation: welcome-enter 0.6s 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
        }

        /* Suggestion Chips - Premium Style */
        .suggestions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
            width: 100%;
            max-width: 640px;
            animation: welcome-enter 0.6s 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
        }

        .suggestion-chip {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 28px;
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: 18px;
            color: var(--text-primary);
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .suggestion-chip::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--accent-gradient);
            opacity: 0;
            transition: opacity 0.35s;
        }

        .suggestion-chip:hover {
            transform: translateY(-6px) scale(1.03);
            border-color: var(--accent-purple);
            box-shadow:
                var(--shadow-lg),
                0 0 30px rgba(124, 58, 237, 0.15),
                0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .suggestion-chip:hover::before {
            opacity: 0.08;
        }

        .suggestion-chip:hover .chip-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .suggestion-chip:active {
            transform: translateY(-2px) scale(0.98);
            transition: transform 0.1s;
        }

        .suggestion-chip .chip-icon {
            font-size: 1.4rem;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 1;
        }

        .suggestion-chip .chip-text {
            position: relative;
            z-index: 1;
        }

        /* Stagger Animation for Chips */
        .suggestion-chip:nth-child(1) {
            animation: chip-bounce-in 0.5s 0.4s backwards;
        }

        .suggestion-chip:nth-child(2) {
            animation: chip-bounce-in 0.5s 0.5s backwards;
        }

        .suggestion-chip:nth-child(3) {
            animation: chip-bounce-in 0.5s 0.6s backwards;
        }

        .suggestion-chip:nth-child(4) {
            animation: chip-bounce-in 0.5s 0.7s backwards;
        }

        .suggestion-chip:nth-child(5) {
            animation: chip-bounce-in 0.5s 0.8s backwards;
        }

        .suggestion-chip:nth-child(6) {
            animation: chip-bounce-in 0.5s 0.9s backwards;
        }

        @keyframes chip-bounce-in {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.8);
                filter: blur(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        /* ============================================
                                   CHAT MESSAGES - PREMIUM BUBBLES
                                   ============================================ */
        .message-row {
            padding: 20px 0;
            width: 100%;
            animation: message-appear 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes message-appear {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
                filter: blur(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        .user-row .message-row {
            animation-name: message-appear-right;
        }

        @keyframes message-appear-right {
            from {
                opacity: 0;
                transform: translateX(30px) scale(0.95);
                filter: blur(8px);
            }

            to {
                opacity: 1;
                transform: translateX(0) scale(1);
                filter: blur(0);
            }
        }

        .message-content-wrapper {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            gap: 16px;
            padding: 0 20px;
            align-items: flex-start;
        }

        .user-row .message-content-wrapper {
            flex-direction: row-reverse;
        }

        /* Avatar */
        .avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: transform 0.3s var(--transition-normal);
        }

        .avatar:hover {
            transform: scale(1.1);
        }

        .ai-avatar {
            background: var(--accent-gradient);
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.25);
        }

        .ai-avatar svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .user-avatar {
            background: var(--accent-gradient);
            color: white;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.25);
        }

        /* Chat Bubbles */
        .message-text {
            flex: 1;
            font-size: 1rem;
            line-height: 1.75;
            color: var(--text-primary);
            padding: 18px 22px;
            position: relative;
        }

        /* AI Bubble - Clean White with Shadow */
        .ai-row .message-text {
            background: var(--bg-card);
            border-radius: 20px 20px 20px 6px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-light);
        }

        .ai-row .message-text::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20px;
            right: 20px;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(124, 58, 237, 0.1), transparent);
        }

        /* User Bubble - Gradient */
        .user-row .message-text {
            background: var(--accent-gradient);
            color: white;
            border-radius: 20px 20px 6px 20px;
            box-shadow:
                var(--shadow-md),
                0 8px 25px rgba(124, 58, 237, 0.2);
        }

        /* Message Content Styling */
        .message-text p {
            margin-bottom: 14px;
        }

        .message-text p:last-child {
            margin-bottom: 0;
        }

        .message-text code {
            background: rgba(0, 0, 0, 0.06);
            padding: 3px 10px;
            border-radius: 8px;
            font-family: 'Fira Code', monospace;
            font-size: 0.9em;
            color: var(--accent-purple);
        }

        .message-text pre {
            background: #1e1e2e;
            border-radius: 14px;
            padding: 18px;
            overflow-x: auto;
            margin: 14px 0;
            border: 1px solid rgba(124, 58, 237, 0.2);
            box-shadow: var(--shadow-md);
        }

        .message-text pre code {
            background: transparent;
            padding: 0;
            color: #e2e8f0;
        }

        .message-text ul,
        .message-text ol {
            padding-left: 26px;
            margin: 14px 0;
        }

        .message-text li {
            margin-bottom: 8px;
        }

        .message-text strong {
            color: var(--accent-purple);
            font-weight: 600;
        }

        /* ============================================
                                   INPUT AREA - PREMIUM STYLE
                                   ============================================ */
        .gpt-input-area {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 20px;
            background: linear-gradient(180deg, transparent 0%, var(--bg-primary) 40%);
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 10;
        }

        .input-wrapper {
            width: 100%;
            max-width: 800px;
            background: var(--bg-card);
            border: 2px solid var(--border-light);
            border-radius: 24px;
            box-shadow: var(--shadow-lg);
            padding: 14px 18px 14px 26px;
            display: flex;
            align-items: flex-end;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .input-wrapper::before {
            content: absolute;
            inset: -2px;
            background '';
            position: : var(--accent-gradient);
            border-radius: 26px;
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s;
        }

        .input-wrapper:focus-within {
            border-color: transparent;
            box-shadow:
                var(--shadow-xl),
                0 0 0 4px rgba(124, 58, 237, 0.1),
                0 15px 50px rgba(124, 58, 237, 0.15);
            transform: scale(1.02);
        }

        .input-wrapper:focus-within::before {
            opacity: 1;
        }

        #user-input {
            flex: 1;
            border: none;
            outline: none;
            resize: none;
            max-height: 150px;
            font-size: 1rem;
            line-height: 1.6;
            padding: 10px 0;
            background: transparent;
            color: var(--text-primary);
            font-family: inherit;
        }

        #user-input::placeholder {
            color: var(--text-tertiary);
        }

        #send-btn {
            width: 48px;
            height: 48px;
            background: var(--accent-gradient);
            color: white;
            border: none;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin-left: 14px;
            flex-shrink: 0;
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.3);
            position: relative;
            overflow: hidden;
        }

        #send-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.3) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }

        #send-btn:not(:disabled):hover {
            transform: translateY(-4px) scale(1.08);
            box-shadow: 0 12px 30px rgba(124, 58, 237, 0.35);
        }

        #send-btn:not(:disabled):hover::after {
            transform: translateX(100%);
        }

        #send-btn:not(:disabled):active {
            transform: translateY(0) scale(0.95);
        }

        #send-btn:disabled {
            background: linear-gradient(135deg, #cbd5e1, #94a3b8);
            cursor: default;
            box-shadow: none;
        }

        #send-btn svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
            position: relative;
            z-index: 1;
        }

        .disclaimer {
            font-size: 0.8rem;
            color: var(--text-tertiary);
            margin-top: 14px;
            text-align: center;
        }

        /* ============================================
                                   LOADING ANIMATION - ELEGANT DOTS + TYPING
                                   ============================================ */

        /* Enhanced typing dots - AI thinking indicator */
        .typing-dots {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 0;
        }

        .typing-dots span {
            width: 10px;
            height: 10px;
            background: var(--accent-gradient);
            border-radius: 50%;
            animation: elegant-bounce 1.4s infinite cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }

        .typing-dots span:nth-child(1) {
            animation-delay: 0s;
        }

        .typing-dots span:nth-child(2) {
            animation-delay: 0.15s;
        }

        .typing-dots span:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes elegant-bounce {

            0%,
            100% {
                transform: scale(0.7) translateY(0);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.1) translateY(-8px);
                opacity: 1;
            }
        }

        /* AI Message Container with fade + slide up animation */
        .ai-message-container {
            animation: ai-message-appear 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            opacity: 0;
            transform: translateY(10px);
        }

        @keyframes ai-message-appear {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* AI Bubble glow effect when typing */
        .ai-bubble-typing {
            position: relative;
            box-shadow:
                var(--shadow-md),
                0 0 20px rgba(124, 58, 237, 0.15),
                0 0 40px rgba(6, 182, 212, 0.08) !important;
            border-color: rgba(124, 58, 237, 0.3) !important;
        }

        /* Typing cursor with gradient */
        .typing-cursor {
            display: inline-block;
            width: 2px;
            height: 1.2em;
            background: linear-gradient(180deg, #7c3aed 0%, #06b6d4 100%);
            margin-left: 2px;
            vertical-align: text-bottom;
            animation: cursor-blink 1s infinite;
            border-radius: 1px;
            box-shadow: 0 0 8px rgba(124, 58, 237, 0.5);
        }

        @keyframes cursor-blink {

            0%,
            50% {
                opacity: 1;
            }

            51%,
            100% {
                opacity: 0;
            }
        }

        /* Smooth typing text container */
        .typing-content {
            display: inline;
            word-wrap: break-word;
        }

        /* Mobile optimizations for typing */
        @media (max-width: 768px) {
            .typing-cursor {
                height: 1.1em;
            }

            .ai-message-container {
                animation-name: ai-message-appear-mobile;
            }

            @keyframes ai-message-appear-mobile {
                from {
                    opacity: 0;
                    transform: translateY(8px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        }

        /* ============================================
                                   MOBILE RESPONSIVE
                                   ============================================ */
        @media (max-width: 768px) {
            .gpt-layout {
                flex-direction: column;
                height: calc(100vh - 56px);
            }

            .welcome-title {
                font-size: 1.85rem;
            }

            .welcome-subtitle {
                font-size: 1rem;
                margin-bottom: 32px;
            }

            .suggestions {
                gap: 10px;
            }

            .suggestion-chip {
                padding: 13px 20px;
                font-size: 0.88rem;
            }

            .message-content-wrapper {
                padding: 0 12px;
            }

            .input-wrapper {
                padding: 10px 14px 10px 18px;
            }

            .robot-avatar-large {
                width: 90px;
                height: 90px;
            }

            .robot-avatar-large svg {
                width: 50px;
                height: 50px;
            }

            .message-text {
                padding: 14px 18px;
                font-size: 0.95rem;
            }
        }

        /* Offcanvas Light Theme */
        .offcanvas {
            background: var(--bg-primary) !important;
            color: var(--text-primary);
        }

        .offcanvas .offcanvas-header {
            border-bottom-color: var(--border-light) !important;
        }

        .offcanvas .btn-close {
            filter: none;
            opacity: 0.5;
        }

        .offcanvas .btn-close:hover {
            opacity: 1;
        }

        /* Modal Light Theme */
        .modal-content {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-light) !important;
            color: var(--text-primary);
            border-radius: 20px;
            box-shadow: var(--shadow-xl);
        }

        .modal-header {
            border-bottom-color: var(--border-light) !important;
        }

        .modal-footer {
            border-top-color: var(--border-light) !important;
        }

        .modal .btn-primary {
            background: var(--accent-gradient);
            border: none;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.25);
        }

        .modal .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.3);
        }

        .form-control {
            background: var(--bg-secondary) !important;
            border-color: var(--border-light) !important;
            color: var(--text-primary) !important;
            border-radius: 12px;
        }

        .form-control:focus {
            border-color: var(--accent-purple) !important;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1) !important;
        }

        .form-control::placeholder {
            color: var(--text-tertiary) !important;
        }
    </style>

    <div class="gpt-layout">
        <!-- Sidebar (Desktop) -->
        <aside class="gpt-sidebar d-none d-lg-flex">
            <div class="sidebar-header">
                <button class="new-chat-btn" onclick="startNewChat()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2z" />
                    </svg>
                    Cuộc trò chuyện mới
                </button>
            </div>

            <div class="history-list custom-scrollbar" id="history-list">
                @foreach($conversations as $conv)
                    <div class="history-item" data-id="{{ $conv->id }}" onclick="loadConversation({{ $conv->id }})">
                        <i class="far fa-message"></i>
                        <span class="title">{{ $conv->title ?? 'Cuộc trò chuyện mới' }}</span>
                        <div class="actions">
                            <button class="btn-icon text-primary me-1" title="Đổi tên"
                                onclick="renameConversation({{ $conv->id }}, event)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                                </svg>
                            </button>
                            <button class="btn-icon text-danger" title="Xóa"
                                onclick="deleteConversation({{ $conv->id }}, event)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z" />
                                    <path fill-rule="evenodd"
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="avatar user-avatar-small">{{ strtoupper(mb_substr(session('user_name', 'B'), 0, 1)) }}</div>
                    <span class="username">{{ session('user_name', 'Bạn') }}</span>
                </div>
            </div>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="historyOffcanvas" style="width: 300px;">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title fw-bold">Lịch sử trò chuyện</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column">
                <div class="p-3">
                    <button class="new-chat-btn w-100" onclick="startNewChat()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                            viewBox="0 0 16 16">
                            <path
                                d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2z" />
                        </svg>
                        Chat mới
                    </button>
                </div>
                <div class="history-list flex-grow-1 custom-scrollbar" id="mobile-history-list">
                    <!-- Cloned items will go here -->
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="gpt-main">
            <!-- Top Bar -->
            <header class="gpt-header">
                <button class="mobile-menu-btn" data-bs-toggle="offcanvas" data-bs-target="#historyOffcanvas">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                    </svg>
                </button>
                <div class="model-badge">
                    <span class="sparkle">✦</span>
                    EduVN AI
                    <span class="sparkle">✦</span>
                </div>
                <div class="header-actions">
                    <!-- Optional header actions -->
                </div>
            </header>

            <!-- Chat Area -->
            <div class="gpt-chat-container custom-scrollbar" id="chat-box">
                <!-- Welcome Screen -->
                <div id="welcome-screen" class="welcome-screen">
                    <!-- Robot Avatar with Float Animation -->
                    <div class="logo-wrapper">
                        <div class="robot-avatar-large">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path
                                    d="M12 2a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-2H8a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2V4a2 2 0 0 1 2-2m0 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2m4 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2M6 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4m8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-2 8a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1v-1a3 3 0 0 1 3-3h.5a.5.5 0 0 1 .5.5v1a.5.5 0 0 0 .5.5H14a1 1 0 0 1 1 1v1z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Welcome Text -->
                    <h1 class="welcome-title">Xin chào! 👋</h1>
                    <p class="welcome-subtitle">Mình là AI thông minh của EduVN.<br>Hãy hỏi mình bất kỳ điều gì nhé!</p>

                    <!-- 6 Suggestion Chips -->
                    <div class="suggestions">
                        <div class="suggestion-chip" onclick="setInput('Giải bài tập Toán lớp 12: Khảo sát hàm số')">
                            <span class="chip-icon">📐</span>
                            <span class="chip-text">Giải toán 12</span>
                        </div>
                        <div class="suggestion-chip" onclick="setInput('Viết bài văn nghị luận xã hội')">
                            <span class="chip-icon">✍️</span>
                            <span class="chip-text">Viết văn nghị luận</span>
                        </div>
                        <div class="suggestion-chip" onclick="setInput('Dịch câu này sang tiếng Anh')">
                            <span class="chip-icon">🌍</span>
                            <span class="chip-text">Dịch tiếng Anh</span>
                        </div>
                        <div class="suggestion-chip" onclick="setInput('Tìm hiểu về lịch sử Việt Nam')">
                            <span class="chip-icon">📜</span>
                            <span class="chip-text">Hỏi lịch sử VN</span>
                        </div>
                        <div class="suggestion-chip" onclick="setInput('Luyện phát âm tiếng Anh')">
                            <span class="chip-icon">🗣️</span>
                            <span class="chip-text">Luyện phát âm</span>
                        </div>
                        <div class="suggestion-chip" onclick="setInput('Tóm tắt bài học ngắn gọn')">
                            <span class="chip-icon">📚</span>
                            <span class="chip-text">Tóm tắt bài học</span>
                        </div>
                    </div>
                </div>
                <!-- Messages will be appended here -->
            </div>

            <!-- Input Area -->
            <div class="gpt-input-area">
                <div class="input-wrapper">
                    <textarea id="user-input" placeholder="Nhập tin nhắn..." rows="1" oninput="autoResize(this)"></textarea>
                    <button id="send-btn" onclick="sendMessage()" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                            <path
                                d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54. 0Zm6.31 1H3.422l-.212 2.636a.25.25 0 0 0 .11.175l2.17 1.273a.75.75 0 0 1 .427.724l-1.647 4.118a.75.75 0 0 1-1.125.173l-2.602-1.39L2.29 13.145a.75.75 0 0 1 .173-1.125l4.118-1.647a.75.75 0 0 1 .724-.427l1.273 2.17a.25.25 0 0 0 .175-.212L15.69 1.156a.5.5 0 0 1 .485-.39Z" />
                        </svg>
                    </button>
                </div>


                <p class="disclaimer">EduVN AI có thể mắc lỗi. Hãy kiểm tra thông tin quan trọng.</p>
            </div>
        </main>
    </div>

    <!-- Rename Modal -->
    <div class="modal fade" id="renameModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Đổi tên cuộc trò chuyện</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="rename-input" class="form-control" placeholder="Nhập tên mới...">
                    <input type="hidden" id="rename-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary" onclick="confirmRename()">Lưu</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Xóa cuộc trò chuyện?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Bạn có chắc chắn muốn xóa cuộc trò chuyện này không? Hành động này không thể hoàn tác.
                    </p>
                    <input type="hidden" id="delete-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">Xóa</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const userInput = document.getElementById('user-input');
        const sendBtn = document.getElementById('send-btn');
        const welcomeScreen = document.getElementById('welcome-screen');

        // Pass Session Data
        const userName = "{{ session('user_name', 'Bạn') }}";
        const userInitial = "{{ strtoupper(mb_substr(session('user_name', 'B'), 0, 1)) }}";

        let currentConversationId = null;

        // ============================================
        // TYPEWRITER ENGINE - Ultra Fast ChatGPT Style
        // Target: 50-100 words/second (2-6ms per character)
        // ============================================

        /**
         * Calculate typing speed based on text length
         * Target: 50-100 words/second = ~2-6ms per character
         * < 50 chars → 6ms
         * 50-150 → 4ms  
         * 150-300 → 3ms
         * 300+ → 2ms (fast typing for long messages)
         */
        function getTypingSpeed(textLength) {
            if (textLength < 50) return 6;      // Very short: 6ms
            if (textLength < 150) return 4;      // Short: 4ms
            if (textLength < 300) return 3;      // Medium: 3ms
            return 2;                             // Long: 2ms (fast!)
        }

        /**
         * Get chunk size for long messages (performance optimization)
         * For very long messages, type multiple chars per frame
         */
        function getChunkSize(textLength) {
            if (textLength > 1000) return 8;    // Very long: 8 chars/frame
            if (textLength > 500) return 5;    // Long: 5 chars/frame
            return 1;                            // Normal: 1 char/frame
        }

        /**
         * Typewriter effect - displays text character by character like ChatGPT
         * Ultra fast: 50-100 words/second
         * @param {HTMLElement} messageTextDiv - The message-text div to type into
         * @param {string} htmlContent - The full HTML content to type
         * @param {Function} onComplete - Callback when typing is complete
         */
        function typewriterEffect(messageTextDiv, htmlContent, onComplete) {
            // Get plain text for speed calculation
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = htmlContent;
            const plainText = tempDiv.textContent || tempDiv.innerText || '';
            const baseSpeed = getTypingSpeed(plainText.length);
            const chunkSize = getChunkSize(plainText.length);

            // Add cursor element
            const cursor = document.createElement('span');
            cursor.className = 'typing-cursor';

            // Add glow effect to bubble
            messageTextDiv.classList.add('ai-bubble-typing');

            let charIndex = 0;
            let lastTime = 0;
            let accelerationFactor = 1; // For fast acceleration effect

            const textToType = plainText;

            function typeChar(currentTime) {
                if (charIndex >= textToType.length) {
                    // Typing complete - show full HTML
                    messageTextDiv.innerHTML = htmlContent;
                    cursor.remove();
                    messageTextDiv.classList.remove('ai-bubble-typing');

                    // Run code highlighting
                    messageTextDiv.querySelectorAll('pre code').forEach((block) => {
                        hljs.highlightElement(block);
                    });

                    // Run MathJax
                    if (window.MathJax) MathJax.typesetPromise([messageTextDiv]);

                    if (onComplete) onComplete();
                    return;
                }

                // Dynamic speed with acceleration (starts slower, gets faster)
                const progress = charIndex / textToType.length;
                accelerationFactor = 0.7 + (progress * 0.5); // 0.7x to 1.2x
                const currentSpeed = baseSpeed * accelerationFactor;

                // Throttle to desired speed
                if (currentTime - lastTime < currentSpeed) {
                    requestAnimationFrame(typeChar);
                    return;
                }

                lastTime = currentTime;

                // Type chunk of characters (for performance on long messages)
                const charsToType = Math.min(chunkSize, textToType.length - charIndex);
                charIndex += charsToType;

                const partialText = textToType.substring(0, charIndex);

                // Create display text (escape HTML for safety in partial view)
                const displayText = partialText
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '<')
                    .replace(/>/g, '>')
                    .replace(/\n/g, '<br>');

                messageTextDiv.innerHTML = displayText;
                messageTextDiv.appendChild(cursor);

                // Scroll to bottom
                scrollToBottom();

                requestAnimationFrame(typeChar);
            }

            // Start typing
            requestAnimationFrame(typeChar);
        }

        // Auto Resize Textarea
        function autoResize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 150) + 'px';
            toggleSendButton();
        }

        function toggleSendButton() {
            if (userInput.value.trim() !== '') {
                sendBtn.removeAttribute('disabled');
            } else {
                sendBtn.setAttribute('disabled', 'true');
            }
        }

        function scrollToBottom() {
            chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
        }

        function setInput(text) {
            userInput.value = text;
            autoResize(userInput);
            userInput.focus();
            toggleSendButton();
        }

        // --- Chat & History Logic ---

        function startNewChat() {
            currentConversationId = null;
            chatBox.innerHTML = '';
            chatBox.appendChild(welcomeScreen.cloneNode(true));
            document.getElementById('welcome-screen').classList.remove('hidden');
            document.querySelectorAll('.history-item').forEach(el => el.classList.remove('active'));

            // Close mobile menu
            const offcanvasEl = document.getElementById('historyOffcanvas');
            const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
            if (offcanvas) offcanvas.hide();

            // Reattach click handlers for suggestion chips
            attachSuggestionHandlers();
        }

        // Re-attach handlers after DOM changes
        function attachSuggestionHandlers() {
            document.querySelectorAll('.suggestion-chip').forEach(chip => {
                const text = chip.querySelector('.chip-text').textContent;
                let inputText = '';

                switch (text) {
                    case 'Giải toán 12':
                        inputText = 'Giải bài tập Toán lớp 12: Khảo sát hàm số';
                        break;
                    case 'Viết văn nghị luận':
                        inputText = 'Viết bài văn nghị luận xã hội';
                        break;
                    case 'Dịch tiếng Anh':
                        inputText = 'Dịch câu này sang tiếng Anh';
                        break;
                    case 'Hỏi lịch sử VN':
                        inputText = 'Tìm hiểu về lịch sử Việt Nam';
                        break;
                    case 'Luyện phát âm':
                        inputText = 'Luyện phát âm tiếng Anh';
                        break;
                    case 'Tóm tắt bài học':
                        inputText = 'Tóm tắt bài học ngắn gọn';
                        break;
                }

                chip.onclick = () => setInput(inputText);
            });
        }

        async function loadConversation(id) {
            if (currentConversationId === id) return;

            chatBox.innerHTML = '<div class="d-flex justify-content-center align-items-center" style="height: 50vh;"><div class="typing-dots"><span></span><span></span><span></span></div></div>';
            currentConversationId = id;
            welcomeScreen.classList.add('hidden');

            document.querySelectorAll('.history-item').forEach(el => {
                el.classList.remove('active');
                if (el.dataset.id == id) el.classList.add('active');
            });

            // Close mobile menu
            const offcanvasEl = document.getElementById('historyOffcanvas');
            const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
            if (offcanvas) offcanvas.hide();

            try {
                const url = "{{ route('student.ai.load', ':id') }}".replace(':id', id);
                const response = await fetch(url);
                const data = await response.json();

                if (data.status === 'success') {
                    chatBox.innerHTML = '';
                    data.conversation.messages.forEach(msg => {
                        appendMessage(msg.content, msg.role === 'assistant' ? 'ai' : 'user');
                    });
                    if (window.MathJax) MathJax.typesetPromise();
                } else {
                    chatBox.innerHTML = '<div class="text-center mt-5" style="color: #ef4444;">Lỗi tải dữ liệu.</div>';
                }
            } catch (e) {
                console.error(e);
                chatBox.innerHTML = '<div class="text-center mt-5" style="color: #ef4444;">Lỗi kết nối.</div>';
            }
        }

        // --- Modal Logic ---
        let renameModal, deleteModal;
        document.addEventListener('DOMContentLoaded', () => {
            const renameEl = document.getElementById('renameModal');
            const deleteEl = document.getElementById('deleteModal');
            if (renameEl) renameModal = new bootstrap.Modal(renameEl);
            if (deleteEl) deleteModal = new bootstrap.Modal(deleteEl);

            // Clone sidebar
            const desktopList = document.getElementById('history-list');
            const mobileList = document.getElementById('mobile-history-list');
            if (desktopList && mobileList) {
                mobileList.innerHTML = desktopList.innerHTML;
            }
        });

        function renameConversation(id, event) {
            event.preventDefault();
            event.stopPropagation();
            document.getElementById('rename-id').value = id;
            document.getElementById('rename-input').value = '';
            renameModal.show();
        }

        async function confirmRename() {
            const id = document.getElementById('rename-id').value;
            const newTitle = document.getElementById('rename-input').value;
            if (!newTitle) return;

            try {
                const url = "{{ route('student.ai.rename', ':id') }}".replace(':id', id);
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ title: newTitle })
                });
                if (res.ok) {
                    // Update DOM dynamically — no reload
                    document.querySelectorAll(`.history-item[data-id="${id}"] .title`).forEach(el => {
                        el.textContent = newTitle;
                    });
                    renameModal.hide();
                }
            } catch (e) { console.error(e); }
        }

        function deleteConversation(id, event) {
            event.preventDefault();
            event.stopPropagation();
            document.getElementById('delete-id').value = id;
            deleteModal.show();
        }

        async function confirmDelete() {
            const id = document.getElementById('delete-id').value;
            try {
                const url = "{{ route('student.ai.delete', ':id') }}".replace(':id', id);
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                if (res.ok) {
                    // Remove from DOM dynamically — no reload
                    document.querySelectorAll(`.history-item[data-id="${id}"]`).forEach(el => el.remove());
                    deleteModal.hide();
                    // If deleted conversation was active, reset chat
                    if (currentConversationId == id) {
                        startNewChat();
                    }
                }
            } catch (e) { console.error(e); }
        }

        // --- Message Handling ---

        function createMessageRow(text, sender) {
            const row = document.createElement('div');
            row.className = `message-row ${sender}-row`;

            let avatarHtml = sender === 'ai'
                ? `<div class="avatar ai-avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                <path d="M12 2a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-2H8a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2V4a2 2 0 0 1 2-2m0 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2m4 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2M6 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4m8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-2 8a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1v-1a3 3 0 0 1 3-3h.5a.5.5 0 0 1 .5.5v1a.5.5 0 0 0 .5.5H14a1 1 0 0 1 1 1v1z"/>
                                            </svg>
                                           </div>`
                : `<div class="avatar user-avatar">${userInitial}</div>`;

            let content;
            if (text === '...thinking...') {
                content = `<div class="typing-dots"><span></span><span></span><span></span></div>`;
            } else {
                const cleanText = sender === 'ai' ? text.replace(/\$\$/g, '') : text;
                content = sender === 'ai' ? DOMPurify.sanitize(marked.parse(cleanText)) : cleanText.replace(/\n/g, '<br>');
            }

            row.innerHTML = `
                                        <div class="message-content-wrapper">
                                            ${avatarHtml}
                                            <div class="message-text">${content}</div>
                                        </div>
                                    `;
            return row;
        }

        function appendMessage(text, sender, useTypewriter = false) {
            welcomeScreen.classList.add('hidden');
            const row = createMessageRow(text, sender);
            chatBox.appendChild(row);

            if (text === '...thinking...') {
                // Keep thinking dots as is
                scrollToBottom();
                return;
            }

            // For AI messages, use typewriter effect
            if (sender === 'ai' && useTypewriter) {
                const messageTextDiv = row.querySelector('.message-text');
                if (messageTextDiv) {
                    // Prepare HTML content
                    const cleanText = text.replace(/\$\$/g, '');
                    const htmlContent = DOMPurify.sanitize(marked.parse(cleanText));

                    // Clear and set up for typing
                    messageTextDiv.innerHTML = '';

                    // Apply typewriter effect
                    typewriterEffect(messageTextDiv, htmlContent, () => {
                        // Animation complete callback
                    });

                    // Still scroll during typing
                    scrollToBottom();
                    return;
                }
            }

            // Default behavior for non-typing or user messages
            if (text !== '...thinking...') {
                row.querySelectorAll('pre code').forEach((block) => { hljs.highlightElement(block); });
            }
            scrollToBottom();
            if (sender === 'ai' && text !== '...thinking...' && window.MathJax) MathJax.typesetPromise([row]);
        }

        async function sendMessage() {
            const message = userInput.value.trim();
            if (!message) return;

            appendMessage(message, 'user');
            userInput.value = '';
            userInput.style.height = 'auto';
            toggleSendButton();

            // Thinking indicator
            const typingRow = createMessageRow('...thinking...', 'ai');
            chatBox.appendChild(typingRow);
            scrollToBottom();

            try {
                const response = await fetch('{{ route('student.ai.ask') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ message: message, conversation_id: currentConversationId })
                });
                const data = await response.json();

                chatBox.removeChild(typingRow);

                if (data.status === 'success') {
                    const isNew = !currentConversationId;

                    appendMessage(data.response, 'ai', true);

                    if (isNew && data.conversation_id) {
                        currentConversationId = data.conversation_id;
                        addConversationToSidebar(data.conversation_id, data.title || 'Cuộc trò chuyện mới');
                    }
                } else {
                    appendMessage('⚠️ ' + (data.response || 'Lỗi hệ thống.'), 'ai');
                }
            } catch (e) {
                chatBox.removeChild(typingRow);
                appendMessage('⚠️ Lỗi kết nối server.', 'ai');
            }
        }

        function addConversationToSidebar(id, title) {
            const html = `
                                        <div class="history-item active" data-id="${id}" onclick="loadConversation(${id})">
                                            <i class="far fa-message"></i>
                                            <span class="title">${title}</span>
                                            <div class="actions">
                                                <button class="btn-icon text-primary me-1" title="Đổi tên" onclick="renameConversation(${id}, event)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                                    </svg>
                                                </button>
                                                <button class="btn-icon text-danger" title="Xóa" onclick="deleteConversation(${id}, event)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    `;

            // Remove active class from present items
            document.querySelectorAll('.history-item').forEach(el => el.classList.remove('active'));

            // Prepend to desktop and mobile lists
            const desktopList = document.getElementById('history-list');
            const mobileList = document.getElementById('mobile-history-list');

            if (desktopList) desktopList.insertAdjacentHTML('afterbegin', html);
            if (mobileList) mobileList.insertAdjacentHTML('afterbegin', html);
        }

        // Handle Enter key
        userInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (!sendBtn.hasAttribute('disabled')) {
                    sendMessage();
                }
            }
        });

        // Attach suggestion handlers on initial load
        document.addEventListener('DOMContentLoaded', attachSuggestionHandlers);

        // Scroll-triggered header auto-hide (chat header only)
        (function () {
            const gptHeader = document.querySelector('.gpt-header');
            const chatContainer = document.getElementById('chat-box');
            if (!chatContainer) return;
            let lastScrollY = 0, ticking = false;
            chatContainer.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(function () {
                        const y = chatContainer.scrollTop;
                        const delta = y - lastScrollY;
                        if (Math.abs(delta) > 30) {
                            if (delta > 0 && y > 80) {
                                if (gptHeader) gptHeader.classList.add('header-hidden');
                            } else if (delta < 0) {
                                if (gptHeader) gptHeader.classList.remove('header-hidden');
                            }
                            lastScrollY = y;
                        }
                        ticking = false;
                    });
                    ticking = true;
                }
            }, { passive: true });
        })();
    </script>
@endsection