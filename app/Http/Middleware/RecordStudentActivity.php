<?php

namespace App\Http\Middleware;

use App\Services\WeeklyActivityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ghi nhận hoạt động khi user (student) vào bất kỳ trang student nào.
 */
class RecordStudentActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        WeeklyActivityService::recordActivity();
        return $next($request);
    }
}
