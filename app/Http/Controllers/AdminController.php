<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;

class AdminController extends Controller
{
    /**
     * Danh sách người dùng (chỉ teacher và student).
     */
    public function usersIndex(Request $request)
    {
        $users = UserModel::whereIn('role', ['teacher', 'student'])
            ->orderByRaw("CASE WHEN LOWER(role) = 'teacher' THEN 0 WHEN LOWER(role) = 'student' THEN 1 ELSE 2 END")
            ->orderBy('username')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Form tạo người dùng mới (Teacher / Student).
     */
    public function userCreate()
    {
        return view('admin.users.create');
    }

    /**
     * Lưu người dùng mới vào database.
     */
    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'class' => 'required|string|max:100',
            'school' => 'required|string|max:255',
            'role' => 'required|in:teacher,student',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'class.required' => 'Vui lòng nhập lớp.',
            'school.required' => 'Vui lòng nhập trường.',
            'school.max' => 'Tên trường tối đa 255 ký tự.',
            'role.required' => 'Vui lòng chọn quyền.',
            'role.in' => 'Quyền không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        UserModel::create([
            'name' => $request->name,
            'username' => $request->username,
            'class' => $request->class,
            'school' => $request->school,
            'role' => $request->role,
            // Mật khẩu đang dùng dạng plain-text theo cấu trúc CSDL hiện tại
            'password' => $request->password,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Thêm người dùng mới thành công.');
    }

    /**
     * Form chỉnh sửa người dùng (kèm phong quyền).
     */
    public function userEdit($id)
    {
        $user = UserModel::findOrFail($id);

        if ($user->role === 'admin') {
            abort(403, 'Không được phép sửa tài khoản admin.');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Cập nhật người dùng (chỉnh sửa + đổi quyền).
     */
    public function userUpdate(Request $request, $id)
    {
        $user = UserModel::findOrFail($id);

        if ($user->role === 'admin') {
            abort(403, 'Không được phép sửa tài khoản admin.');
        }

        $rules = [
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $id,
            'class' => 'required|string|max:100',
            'school' => 'required|string|max:255',
            'role' => 'required|in:teacher,student',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:6|confirmed';
        }

        $request->validate($rules, [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'class.required' => 'Vui lòng nhập lớp.',
            'school.required' => 'Vui lòng nhập trường.',
            'school.max' => 'Tên trường tối đa 255 ký tự.',
            'role.required' => 'Vui lòng chọn quyền.',
            'role.in' => 'Quyền không hợp lệ.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'class' => $request->class,
            'school' => $request->school,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Cập nhật người dùng thành công.');
    }

    /**
     * Xóa người dùng (chỉ teacher/student).
     */
    public function userDestroy($id)
    {
        $user = UserModel::findOrFail($id);

        if ($user->role === 'admin') {
            abort(403, 'Không được phép xóa tài khoản admin.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã xóa người dùng.');
    }
}
