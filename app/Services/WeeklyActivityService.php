<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

/**
 * Lưu trữ hoạt động 7 ngày gần đây (không dùng DB, không dùng Cache).
 * Dùng file JSON trong storage/app cho weekly_activity + week_start_date (global),
 * Session cho daily_unique_log (per user).
 */
class WeeklyActivityService
{
    private const SESSION_COUNTED_KEY = 'weekly_activity_counted_dates';
    private const DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    private static function filePath(): string
    {
        return storage_path('app/weekly_activity.json');
    }

    /**
     * Lấy thứ 2 đầu tuần (YYYY-MM-DD) của một ngày.
     */
    public static function getWeekStart(?Carbon $date = null): string
    {
        $d = $date ?? now();
        return $d->copy()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
    }

    /**
     * Khởi tạo weekly_activity mặc định (tất cả 0).
     */
    private static function defaultWeeklyActivity(): array
    {
        return array_fill_keys(self::DAYS, 0);
    }

    /**
     * Đảm bảo dữ liệu đang ở tuần hiện tại (nếu sang tuần mới thì reset).
     */
    private static function ensureCurrentWeek(array $data): array
    {
        $weekStart = self::getWeekStart();

        if (($data['week_start_date'] ?? null) !== $weekStart) {
            $data['week_start_date'] = $weekStart;
            $data['weekly_activity'] = self::defaultWeeklyActivity();
            self::writeData($data);
        }

        return $data;
    }

    /**
     * Đọc dữ liệu từ file (global).
     */
    private static function readData(): array
    {
        $path = self::filePath();
        if (!is_file($path)) {
            return [
                'week_start_date' => null,
                'weekly_activity' => self::defaultWeeklyActivity(),
            ];
        }
        $raw = @file_get_contents($path);
        if ($raw === false) {
            return [
                'week_start_date' => null,
                'weekly_activity' => self::defaultWeeklyActivity(),
            ];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded)
            ? [
                'week_start_date' => $decoded['week_start_date'] ?? null,
                'weekly_activity' => $decoded['weekly_activity'] ?? self::defaultWeeklyActivity(),
            ]
            : ['week_start_date' => null, 'weekly_activity' => self::defaultWeeklyActivity()];
    }

    /**
     * Ghi dữ liệu ra file (global).
     */
    private static function writeData(array $data): void
    {
        $path = self::filePath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        file_put_contents($path, json_encode($data, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    /**
     * Ghi nhận hoạt động khi student vào trang. Mỗi user tối đa +1 mỗi ngày.
     */
    public static function recordActivity(): void
    {
        $userId = Session::get('user_id');
        $role = Session::get('user_role');
        if ($userId === null || $role !== 'student') {
            return;
        }

        $today = now()->format('Y-m-d');
        $dayName = now()->format('D'); // Mon, Tue, ...

        // Đảm bảo dữ liệu đã reset nếu sang tuần mới
        $data = self::ensureCurrentWeek(self::readData());

        $counted = Session::get(self::SESSION_COUNTED_KEY, []);
        $uniqueKey = $userId . '_' . $today;

        if (in_array($uniqueKey, $counted, true)) {
            return; // Đã cộng trong ngày này rồi
        }

        $data['weekly_activity'][$dayName] = ($data['weekly_activity'][$dayName] ?? 0) + 1;
        self::writeData($data);

        $counted[] = $uniqueKey;
        Session::put(self::SESSION_COUNTED_KEY, $counted);
    }

    /**
     * Trả về số hoạt động 7 ngày (Mon → Sun) cho Admin Dashboard.
     */
    public static function getWeeklyActivity(): array
    {
        // Khi Admin mở dashboard, cũng auto reset nếu đã sang tuần mới
        $data = self::ensureCurrentWeek(self::readData());
        $activity = $data['weekly_activity'] ?? self::defaultWeeklyActivity();
        $result = [];
        foreach (self::DAYS as $day) {
            $result[$day] = (int) ($activity[$day] ?? 0);
        }
        return $result;
    }
}
