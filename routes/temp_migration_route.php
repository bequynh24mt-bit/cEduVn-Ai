Route::get('/fix-db-submissions', function() {
try {
\Illuminate\Support\Facades\Artisan::call('migrate', [
'--path' => 'database/migrations/2026_02_06_095656_create_submissions_table.php',
'--force' => true
]);
return "Đã tạo bảng submissions thành công! <a href='" . route(' student.tasks') . "'>Quay lại danh sách bài tập</a>" ;
    } catch (\Exception $e) { return "Lỗi: " . $e->getMessage();
    }
    });