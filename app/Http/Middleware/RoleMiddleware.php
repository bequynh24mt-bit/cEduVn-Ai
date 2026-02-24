<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Check if the user is not logged in (Custom Session Auth)
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        // 2. Check if the user's role matches the requested role
        // Get role from session and normalize
        $userRole = strtolower(trim(session('user_role', 'student')));

        if ($userRole !== strtolower(trim($role))) {
            // If the role is incorrect → return a 403 error.
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
