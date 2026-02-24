<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo Cáo Thống Kê - EduVN AI</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .kpi-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .kpi-box {
            border: 1px solid #ddd;
            padding: 10px;
            width: 22%;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Báo Cáo Thống Kê Tổng Quan</h1>
        <p>Ngày xuất: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="kpi-row">
        <div class="kpi-box">
            <h3>Học sinh</h3>
            <p>{{ $totalStudents }}</p>
        </div>
        <div class="kpi-box">
            <h3>Giáo viên</h3>
            <p>{{ $totalTeachers }}</p>
        </div>
        <div class="kpi-box">
            <h3>Bài tập</h3>
            <p>{{ $totalAssignments }}</p>
        </div>
        <div class="kpi-box">
            <h3>Lượt nộp</h3>
            <p>{{ $totalSubmissions }}</p>
        </div>
    </div>

    <h2>Top Học Sinh</h2>
    <table>
        <thead>
            <tr>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Số bài nộp</th>
                <th>Điểm TB</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topStudents as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->submissions_count }}</td>
                    <td>{{ number_format($student->avg_score, 1) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align: center; margin-top: 50px; font-size: 12px; color: #666;">
        © 2026 EduVN AI System
    </div>
</body>

</html>