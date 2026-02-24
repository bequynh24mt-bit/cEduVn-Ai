<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Auth;

class TeacherClassController extends Controller
{
    public function index()
    {
        $teacherId = session('user_id');
        $teacher = UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập lại.');
        }

        $myClass = $teacher->class;

        // Fetch students in the same class AND same school
        $students = UserModel::where('role', 'student')
            ->where('class', $myClass)
            ->where('school', $teacher->school) // Filter by school
            ->orderBy('name')
            ->paginate(15);

        return view('teacher.my-class.index', compact('students', 'myClass'));
    }

    public function create()
    {
        $teacherId = session('user_id');
        $teacher = UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login');
        }

        return view('teacher.my-class.create', ['myClass' => $teacher->class]);
    }

    public function store(Request $request)
    {
        $teacherId = session('user_id');
        $teacher = UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        UserModel::create([
            'name' => $request->name,
            'username' => $request->username,
            'class' => $teacher->class, // Auto-assign teacher's class
            'school' => $teacher->school, // Auto-assign teacher's school
            'role' => 'student',
            'password' => $request->password, // Password is stored as plain text per user request
            'streak' => 0,
        ]);

        return redirect()->route('teacher.my-class.index')->with('success', 'Thêm học sinh mới thành công.');
    }

    /**
     * Show form to edit a student.
     */
    public function edit($id)
    {
        $teacherId = session('user_id');
        $teacher = UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login');
        }

        $student = UserModel::where('id', $id)
            ->where('role', 'student')
            ->where('class', $teacher->class)
            ->where('school', $teacher->school) // Ensure student belongs to same school
            ->firstOrFail();

        return view('teacher.my-class.edit', compact('student', 'teacher'));
    }

    /**
     * Update student information.
     */
    public function update(Request $request, $id)
    {
        $teacherId = session('user_id');
        $teacher = UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login');
        }

        $student = UserModel::where('id', $id)
            ->where('role', 'student')
            ->where('class', $teacher->class)
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $student->name = $request->name;
        $student->username = $request->username;

        // Only update password if provided
        if ($request->filled('password')) {
            $student->password = $request->password;
        }

        $student->save();

        return redirect()->route('teacher.my-class.index')->with('success', 'Cập nhật thông tin học sinh thành công.');
    }

    /**
     * Delete a student from the class.
     */
    public function destroy($id)
    {
        $teacherId = session('user_id');
        $teacher = UserModel::find($teacherId);

        if (!$teacher) {
            return redirect()->route('login');
        }

        $student = UserModel::where('id', $id)
            ->where('role', 'student')
            ->where('class', $teacher->class)
            ->firstOrFail();

        $student->delete();

        return redirect()->route('teacher.my-class.index')->with('success', 'Đã xóa học sinh khỏi lớp.');
    }
}
