<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\UserModel;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $ds = UserModel::where('username', $username)->first();

        if ($ds) {
            $stored = $ds->password ?? '';
            $isHashed = Str::startsWith($stored, '$2y$');
            $valid = $isHashed ? Hash::check($password, $stored) : ($stored === $password);

            if ($valid) {
                $role = strtolower(trim($ds->role ?? 'student'));
                session(['user_id' => $ds->id, 'user_name' => $ds->name, 'user_role' => $role]);

                // Handle streak for students
                if ($role === 'student') {
                    $today = now()->toDateString();
                    $lastLogin = $ds->last_login_date ? \Carbon\Carbon::parse($ds->last_login_date)->toDateString() : null;

                    if ($lastLogin === $today) {
                        // Same day - no change to streak
                    } elseif ($lastLogin === now()->subDay()->toDateString()) {
                        // Consecutive day - increase streak
                        $ds->streak = ($ds->streak ?? 0) + 1;
                    } else {
                        // Gap or first login - reset streak to 1
                        $ds->streak = 1;
                    }

                    $ds->last_login_date = $today;
                    $ds->save();
                    session(['streak' => $ds->streak]);
                }

                if ($role === 'admin') {
                    return redirect()->route('admin.dashboard');
                }
                if ($role === 'teacher') {
                    return redirect()->route('teacher.dashboard');
                }
                return redirect()->route('student.dashboard');
            }
            return redirect()->route('login')
                ->withErrors(['error' => 'Sai mật khẩu.'])
                ->withInput($request->except('password'));
        }

        return redirect()->route('login')
            ->withErrors(['error' => 'Tài khoản không tồn tại.'])
            ->withInput($request->except('password'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'school' => 'required|string|max:255',
            'class' => 'required|string|max:100',
            'terms' => 'accepted',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'school.required' => 'Vui lòng nhập tên trường.',
            'class.required' => 'Vui lòng nhập lớp.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'terms.accepted' => 'Bạn cần đồng ý điều khoản sử dụng.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('register')
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = UserModel::create([
            'name' => $request->name,
            'username' => $request->username,
            'school' => $request->school,
            'class' => $request->class,
            // Lưu mật khẩu dạng plain text (theo yêu cầu)
            'password' => $request->password,
            'role' => 'student',
            'streak' => 0,
        ]);

        session(['user_id' => $user->id, 'user_name' => $user->name, 'user_role' => 'student']);
        return redirect()->route('student.dashboard')
            ->with('success', 'Đăng ký thành công. Chào mừng bạn!');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất thành công.');
    }
}