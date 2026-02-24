<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeConTroller as HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminAssignmentController;
use App\Http\Controllers\AdminAssignmentQuestionController;
use App\Http\Controllers\AdminStatisticsController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Route::get('/', [HomeController::class, 'homePage']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::middleware(['role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [HomeController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('admin.users.index');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'userEdit'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'userDestroy'])->name('admin.users.destroy');

    // Admin Assignment Routes
    Route::get('/assignments', [AdminAssignmentController::class, 'index'])->name('admin.assignments.index');
    Route::post('/assignments/{id}/approve', [AdminAssignmentController::class, 'approve'])->name('admin.assignments.approve');
    Route::post('/assignments/{id}/reject', [AdminAssignmentController::class, 'reject'])->name('admin.assignments.reject');
    Route::get('/assignments/{id}', [AdminAssignmentController::class, 'show'])->name('admin.assignments.show');

    // Admin Statistics Routes
    Route::get('/statistics', [AdminStatisticsController::class, 'index'])->name('admin.statistics.index');
    Route::get('/statistics/export/{type}', [AdminStatisticsController::class, 'export'])->name('admin.statistics.export');

    // Admin AI Routes
    Route::get('/ai', [HomeController::class, 'aiPage'])->name('admin.ai');
    Route::post('/ai/ask', [HomeController::class, 'aiAsk'])->name('admin.ai.ask');
    Route::get('/ai/load/{id}', [HomeController::class, 'aiLoad'])->name('admin.ai.load');
    Route::post('/ai/rename/{id}', [HomeController::class, 'aiRename'])->name('admin.ai.rename');
    Route::delete('/ai/delete/{id}', [HomeController::class, 'aiDelete'])->name('admin.ai.delete');
});

// Teacher Assignment Routes
Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [HomeController::class, 'teacherDashboard'])->name('dashboard');
    Route::get('/my-class', [\App\Http\Controllers\TeacherClassController::class, 'index'])->name('my-class.index');
    Route::get('/my-class/create', [\App\Http\Controllers\TeacherClassController::class, 'create'])->name('my-class.create');
    Route::post('/my-class', [\App\Http\Controllers\TeacherClassController::class, 'store'])->name('my-class.store');
    Route::get('/my-class/{id}/edit', [\App\Http\Controllers\TeacherClassController::class, 'edit'])->name('my-class.edit');
    Route::put('/my-class/{id}', [\App\Http\Controllers\TeacherClassController::class, 'update'])->name('my-class.update');
    Route::delete('/my-class/{id}', [\App\Http\Controllers\TeacherClassController::class, 'destroy'])->name('my-class.destroy');
    Route::get('/assignments', [\App\Http\Controllers\TeacherAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create', [\App\Http\Controllers\TeacherAssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments', [\App\Http\Controllers\TeacherAssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{id}/questions', [\App\Http\Controllers\TeacherAssignmentController::class, 'questions'])->name('assignments.questions');
    Route::post('/assignments/{id}/questions', [\App\Http\Controllers\TeacherAssignmentController::class, 'storeQuestions'])->name('assignments.questions.store');
    Route::get('/assignments/{id}', [\App\Http\Controllers\TeacherAssignmentController::class, 'show'])->name('assignments.show');
    Route::get('/assignments/{id}/edit', [\App\Http\Controllers\TeacherAssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{id}', [\App\Http\Controllers\TeacherAssignmentController::class, 'update'])->name('assignments.update');
    Route::get('/assignments/{id}/edit-questions', [\App\Http\Controllers\TeacherAssignmentController::class, 'editQuestions'])->name('assignments.edit-questions');
    Route::put('/assignments/{id}/update-questions', [\App\Http\Controllers\TeacherAssignmentController::class, 'updateQuestions'])->name('assignments.update-questions');
    Route::delete('/assignments/{id}', [\App\Http\Controllers\TeacherAssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/submissions', [\App\Http\Controllers\TeacherAssignmentController::class, 'submissionsIndex'])->name('submissions.index');
    Route::get('/submissions/{id}/grade', [\App\Http\Controllers\TeacherAssignmentController::class, 'gradeView'])->name('submissions.grade');
    Route::post('/submissions/{id}/grade', [\App\Http\Controllers\TeacherAssignmentController::class, 'updateGrade'])->name('submissions.update-grade');
    Route::get('/scoring', [\App\Http\Controllers\TeacherAssignmentController::class, 'scoringIndex'])->name('scoring.index');

    // Essay Question Routes
    Route::get('/assignments/{id}/essay-questions', [\App\Http\Controllers\EssayController::class, 'createQuestions'])->name('assignments.essay-questions');
    Route::post('/assignments/{id}/essay-questions', [\App\Http\Controllers\EssayController::class, 'storeQuestions'])->name('assignments.essay-questions.store');
    Route::post('/submissions/{id}/grade-ajax', [\App\Http\Controllers\EssayController::class, 'saveGrade'])->name('submissions.grade-ajax');

    // Teacher AI Routes
    Route::get('/ai', [HomeController::class, 'aiPage'])->name('ai');
    Route::post('/ai/ask', [HomeController::class, 'aiAsk'])->name('ai.ask');
    Route::get('/ai/load/{id}', [HomeController::class, 'aiLoad'])->name('ai.load');
    Route::post('/ai/rename/{id}', [HomeController::class, 'aiRename'])->name('ai.rename');
    Route::delete('/ai/delete/{id}', [HomeController::class, 'aiDelete'])->name('ai.delete');
});

Route::middleware(['role:student', 'record.student.activity'])->group(function () {
    Route::get('/student', [HomeController::class, 'studentDashboard'])->name('student.dashboard');
    Route::get('/student/home', [HomeController::class, 'studentHome'])->name('student.home');
    Route::get('/tasks', [\App\Http\Controllers\HomeConTroller::class, 'studentTasks'])->name('student.tasks');
    Route::get('/assignments/{id}', [\App\Http\Controllers\StudentAssignmentController::class, 'show'])->name('student.assignments.show');
    Route::post('/assignments/{id}/record-attempt', [\App\Http\Controllers\StudentAssignmentController::class, 'recordAttempt'])->name('student.assignments.recordAttempt');
    Route::post('/assignments/{id}/submit', [\App\Http\Controllers\StudentAssignmentController::class, 'submit'])->name('student.assignments.submit');
    Route::get('/achievements', [\App\Http\Controllers\HomeConTroller::class, 'studentAchievements'])->name('student.achievements');
    Route::get('/student/courses', [HomeController::class, 'studentCourses'])->name('student.courses');
    Route::get('/student/ai', [HomeController::class, 'studentAi'])->name('student.ai');
    Route::get('/submissions/{submissionId}/result', [\App\Http\Controllers\StudentAssignmentController::class, 'result'])->name('student.assignments.result');
    Route::get('/assignments/{id}/history', [\App\Http\Controllers\StudentAssignmentController::class, 'history'])->name('student.assignments.history');

    // AI Chat Route
    Route::post('/student/ai/ask', [HomeController::class, 'studentAiAsk'])->name('student.ai.ask');
    Route::get('/student/ai/load/{id}', [HomeController::class, 'studentAiLoad'])->name('student.ai.load');
    Route::post('/student/ai/rename/{id}', [HomeController::class, 'studentAiRename'])->name('student.ai.rename');
    Route::delete('/student/ai/delete/{id}', [HomeController::class, 'studentAiDelete'])->name('student.ai.delete');
});

// Hồ sơ cá nhân
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');

// Temporary fix for Admin Name
Route::get('/fix-admin-name', function () {
    \App\Models\UserModel::where('role', 'admin')->update(['name' => 'Châu Đại Việt']);
    // Update session if currently logged in
    if (session('user_role') === 'admin') {
        session(['user_name' => 'Châu Đại Việt']);
    }
    return "Đã cập nhật tên Admin thành Châu Đại Việt. <a href='" . route('admin.dashboard') . "'>Quay lại Dashboard</a>";
});

Route::get('/fix-db-duration', function () {
    if (!Schema::hasColumn('assignments', 'duration_minutes')) {
        Schema::table('assignments', function (Blueprint $table) {
            $table->integer('duration_minutes')->nullable()->after('deadline');
        });
        return "Đã thêm cột duration_minutes thành công! <a href='" . route('teacher.assignments.create') . "'>Quay lại tạo bài tập</a>";
    }
    return "Cột duration_minutes đã tồn tại. <a href='" . route('teacher.assignments.create') . "'>Quay lại tạo bài tập</a>";
});

Route::get('/fix-db-created-at', function () {
    try {
        if (!Schema::hasColumn('users', 'created_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });

            // Seed data
            $users = DB::table('users')->get();
            foreach ($users as $user) {
                $daysAgo = rand(0, 180);
                $createdAt = \Carbon\Carbon::now()->subDays($daysAgo);
                DB::table('users')->where('id', $user->id)->update([
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt
                ]);
            }

            return "Đã thêm cột created_at và updated_at, đã seed dữ liệu cho " . count($users) . " users! <a href='" . route('admin.statistics.index') . "'>Xem Thống kê</a>";
        }
        return "Cột created_at đã tồn tại. <a href='" . route('admin.statistics.index') . "'>Xem Thống kê</a>";
    } catch (\Exception $e) {
        return "Lỗi: " . $e->getMessage();
    }
});

Route::get('/fix-db-submissions', function () {
    if (!Schema::hasTable('submissions')) {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assignment_id');
            $table->unsignedBigInteger('student_id');
            $table->decimal('score', 5, 2)->default(0);
            $table->decimal('max_score', 5, 2);
            $table->json('answers')->nullable();
            $table->json('grading_details')->nullable();
            $table->timestamp('submitted_at');
            $table->timestamps();

            $table->foreign('assignment_id')->references('id')->on('assignments')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
        });
        return "Đã tạo bảng submissions thành công! <a href='" . route('student.tasks') . "'>Quay lại danh sách bài tập</a>";
    }
    return "Bảng submissions đã tồn tại. <a href='" . route('student.tasks') . "'>Quay lại danh sách bài tập</a>";
});