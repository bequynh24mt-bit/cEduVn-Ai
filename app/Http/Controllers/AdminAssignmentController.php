<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssignmentModel;
use App\Models\UserModel;

class AdminAssignmentController extends Controller
{
    /**
     * Show list of pending assignments.
     */
    public function index()
    {
        // Get the logged-in admin's school
        $adminId = session('user_id');
        $admin = UserModel::find($adminId);

        if (!$admin) {
            return redirect()->route('login');
        }

        // Only show assignments from teachers in the same school
        $pendingAssignments = AssignmentModel::where('status', 'pending')
            ->whereHas('teacher', function ($query) use ($admin) {
                $query->where('school', $admin->school);
            })
            ->with(['questions', 'teacher'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.assignments.index', compact('pendingAssignments'));
    }

    /**
     * Approve assignment.
     */
    public function approve($id)
    {
        // Get the logged-in admin's school
        $adminId = session('user_id');
        $admin = UserModel::find($adminId);

        if (!$admin) {
            return redirect()->route('login');
        }

        $assignment = AssignmentModel::with('teacher')->findOrFail($id);

        // Check if teacher is from the same school
        if ($assignment->teacher->school !== $admin->school) {
            abort(403, 'Bạn không có quyền duyệt bài tập từ trường khác.');
        }

        $assignment->status = 'approved';
        $assignment->save();

        return redirect()->back()->with('success', 'Đã duyệt bài tập thành công.');
    }

    /**
     * Reject assignment.
     */
    public function reject(Request $request, $id)
    {
        // Get the logged-in admin's school
        $adminId = session('user_id');
        $admin = UserModel::find($adminId);

        if (!$admin) {
            return redirect()->route('login');
        }

        $request->validate([
            'admin_feedback' => 'required|string|max:1000',
        ]);

        $assignment = AssignmentModel::with('teacher')->findOrFail($id);

        // Check if teacher is from the same school
        if ($assignment->teacher->school !== $admin->school) {
            abort(403, 'Bạn không có quyền từ chối bài tập từ trường khác.');
        }

        $assignment->status = 'rejected';
        $assignment->admin_feedback = $request->admin_feedback;
        $assignment->save();

        return redirect()->back()->with('success', 'Đã từ chối bài tập và gửi phản hồi.');
    }

    /**
     * Show assignment details.
     */
    public function show($id)
    {
        // Get the logged-in admin's school
        $adminId = session('user_id');
        $admin = UserModel::find($adminId);

        if (!$admin) {
            return redirect()->route('login');
        }

        $assignment = AssignmentModel::with(['questions', 'teacher'])->findOrFail($id);

        // Check if teacher is from the same school
        if ($assignment->teacher->school !== $admin->school) {
            abort(403, 'Bạn không có quyền xem bài tập từ trường khác.');
        }

        // Fetch teacher name
        $teacher = $assignment->teacher;

        return view('admin.assignments.show', compact('assignment', 'teacher'));
    }
}
