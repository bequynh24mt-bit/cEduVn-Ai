<?php

namespace App\Http\Controllers;

use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Hiển thị trang hồ sơ cá nhân.
     */
    public function show(Request $request)
    {
        $userId = $request->session()->get('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = UserModel::findOrFail($userId);

        return view('profile', compact('user'));
    }

    /**
     * Cập nhật thông tin cơ bản (name, class).
     */
    public function update(Request $request)
    {
        $userId = $request->session()->get('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = UserModel::findOrFail($userId);

        $validated = $request->validateWithBag('profileUpdate', [
            'name' => 'required|string|min:2|max:50',
            'class' => 'nullable|string|max:10',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.min' => 'Họ tên phải có ít nhất 2 ký tự.',
            'name.max' => 'Họ tên tối đa 50 ký tự.',
            'class.max' => 'Lớp tối đa 10 ký tự.',
        ]);

        $user->name = $validated['name'];
        $user->class = $validated['class'] ?? null;
        // Không cho đổi username hoặc role
        $user->save();

        // Cập nhật lại tên trong session để navbar hiển thị đúng
        $request->session()->put('user_name', $user->name);

        return redirect()->route('profile.show')->with('profile_success', 'Cập nhật hồ sơ thành công.');
    }

    /**
     * Đổi mật khẩu (có kiểm tra mật khẩu hiện tại).
     */
    public function changePassword(Request $request)
    {
        $userId = $request->session()->get('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = UserModel::findOrFail($userId);

        $validated = $request->validateWithBag('passwordChange', [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6',
            'confirm_password' => 'required|same:new_password',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
            'confirm_password.required' => 'Vui lòng xác nhận mật khẩu mới.',
            'confirm_password.same' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $currentPassword = $validated['current_password'];

        // Kiểm tra mật khẩu hiện tại (hỗ trợ cả plain-text cũ và bcrypt mới)
        $stored = $user->password ?? '';
        $isHashed = Str::startsWith($stored, '$2y$');

        $validCurrent = $isHashed
            ? Hash::check($currentPassword, $stored)
            : ($stored === $currentPassword);

        if (!$validCurrent) {
            return redirect()->route('profile.show')
                ->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.'], 'passwordChange')
                ->withInput($request->except('new_password', 'confirm_password'));
        }

        // Lưu mật khẩu mới dưới dạng bcrypt
        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('profile.show')->with('password_success', 'Đổi mật khẩu thành công.');
    }
}

