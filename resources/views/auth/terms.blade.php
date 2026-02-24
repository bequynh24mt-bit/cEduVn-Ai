<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Điều khoản sử dụng | EduVN AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #0d6efd; }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #0a58ca 0%, #0d6efd 35%, #6ea8fe 70%, #9ec5fe 100%);
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 30% 20%, rgba(13, 110, 253, 0.4) 0%, transparent 50%),
                        radial-gradient(ellipse at 70% 80%, rgba(110, 168, 254, 0.3) 0%, transparent 45%);
            pointer-events: none;
            z-index: 0;
        }
        .terms-wrapper {
            min-height: 100vh;
            padding: 2rem 1rem 4rem;
            position: relative;
            z-index: 1;
        }
        .terms-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15), 0 0 0 1px rgba(255,255,255,0.5) inset;
            max-width: 720px;
            margin: 0 auto;
            padding: 2.5rem;
        }
        .terms-card h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.25rem;
        }
        .terms-card .updated {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        .terms-card h2 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #0d6efd;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }
        .terms-card p, .terms-card li {
            font-size: 0.95rem;
            line-height: 1.7;
            color: #374151;
        }
        .terms-card ul {
            padding-left: 1.25rem;
            margin-bottom: 0.75rem;
        }
        .terms-card ul.no-bullet {
            list-style: none;
            padding-left: 0;
        }
        .terms-card ul.no-bullet li::before {
            content: "• ";
            color: #0d6efd;
            font-weight: bold;
            margin-right: 0.25rem;
        }
        .terms-card .intro {
            background: rgba(13, 110, 253, 0.06);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #0d6efd;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }
        .btn-back:hover { color: var(--primary); }
        .terms-footer {
            text-align: center;
            padding: 1rem;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.9);
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1;
        }
        @media (max-width: 575.98px) {
            .terms-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="terms-wrapper">
        <div class="terms-card">
            <a href="{{ url()->previous() }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
            <h1>Điều khoản sử dụng</h1>
            <p class="updated">Cập nhật: 2026</p>
            <p class="intro"><strong>Tên hệ thống:</strong> EduVN AI – Nền tảng giao bài, chấm điểm tự động, gợi ý luyện tập thông minh.</p>
            <p>Khi bạn tạo tài khoản và sử dụng EduVN AI, bạn đồng ý với các điều khoản sau:</p>

            <h2>1) Mục đích sử dụng</h2>
            <p>EduVN AI được tạo ra để hỗ trợ:</p>
            <ul>
                <li>Học sinh luyện tập và làm bài tập</li>
                <li>Giáo viên giao bài và theo dõi kết quả</li>
                <li>Chấm điểm tự động và đưa gợi ý học tập</li>
            </ul>
            <p>Người dùng không được sử dụng hệ thống cho mục đích gian lận, phá hoại hoặc vi phạm pháp luật.</p>

            <h2>2) Tài khoản & trách nhiệm người dùng</h2>
            <ul class="no-bullet">
                <li>Bạn phải cung cấp thông tin đăng ký đúng và đầy đủ.</li>
                <li>Bạn tự chịu trách nhiệm bảo mật tài khoản và mật khẩu.</li>
                <li>Nếu phát hiện truy cập trái phép, bạn cần báo ngay cho quản trị hệ thống.</li>
            </ul>

            <h2>3) Quy định nội dung & hành vi</h2>
            <p>Người dùng không được:</p>
            <ul>
                <li>Spam, gửi nội dung rác, quảng cáo</li>
                <li>Chửi bậy, xúc phạm người khác</li>
                <li>Đăng nội dung vi phạm pháp luật, phản cảm, độc hại</li>
                <li>Cố tình khai thác lỗi hệ thống, hack hoặc làm sập hệ thống</li>
            </ul>
            <p>EduVN AI có quyền khóa tài khoản nếu phát hiện vi phạm.</p>

            <h2>4) Dữ liệu học tập & chấm điểm</h2>
            <ul class="no-bullet">
                <li>Hệ thống lưu lại kết quả làm bài để thống kê và cải thiện trải nghiệm học tập.</li>
                <li>Điểm số chấm tự động chỉ mang tính hỗ trợ, giáo viên có thể quyết định điểm cuối cùng.</li>
            </ul>

            <h2>5) Quyền riêng tư & bảo mật dữ liệu</h2>
            <p>EduVN AI có thể lưu các thông tin cơ bản như:</p>
            <ul>
                <li>Họ tên, tên đăng nhập, lớp học</li>
                <li>Kết quả bài làm, lịch sử làm bài</li>
            </ul>
            <p><strong>Cam kết:</strong></p>
            <ul class="no-bullet">
                <li>Không bán hoặc chia sẻ dữ liệu cá nhân cho bên thứ ba khi chưa có sự đồng ý.</li>
                <li>Chỉ dùng dữ liệu để vận hành hệ thống và cải thiện chất lượng học tập.</li>
            </ul>

            <h2>6) AI gợi ý học tập (EduVN AI)</h2>
            <ul class="no-bullet">
                <li>Hệ thống có thể đưa ra gợi ý/giải thích để hỗ trợ học sinh học tốt hơn.</li>
                <li>AI có thể sai trong một số trường hợp → học sinh nên kiểm tra lại hoặc hỏi giáo viên.</li>
            </ul>

            <h2>7) Thay đổi điều khoản</h2>
            <ul class="no-bullet">
                <li>EduVN AI có thể cập nhật điều khoản theo thời gian.</li>
                <li>Nếu tiếp tục sử dụng sau khi cập nhật, bạn được xem là đồng ý với điều khoản mới.</li>
            </ul>
        </div>
    </div>
    <footer class="terms-footer">
        © 2026 EduVN AI — Tin học trẻ
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
