<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserModel extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'name',
        'username',
        'class',
        'school',
        'password',
        'role',
        'streak',
        'last_login_date'
    ];

    protected $casts = [
        'last_login_date' => 'date',
    ];
    public $incrementing = true;

    /**
     * Tự động chuẩn hóa tên khi lưu: trim + viết hoa chữ cái đầu mỗi từ.
     * VD: "CHÂU đại việt" → "Châu Đại Việt"
     */
    public function setNameAttribute($value)
    {
        $trimmed = trim((string) $value);
        $this->attributes['name'] = $trimmed === '' ? $trimmed : mb_convert_case($trimmed, MB_CASE_TITLE, 'UTF-8');
    }

    /**
     * Tự động chuẩn hóa tên trường khi lưu.
     * VD: "thcs định hoà" → "Trường THCS Định Hoà"
     */
    public function setSchoolAttribute($value)
    {
        $v = trim((string) $value);
        if ($v === '') {
            $this->attributes['school'] = $v;
            return;
        }

        // Normalize: thcs, thpt, thth → uppercase
        $v = preg_replace_callback('/\b(thcs|thpt|thth)\b/iu', fn($m) => mb_strtoupper($m[0], 'UTF-8'), $v);

        // Add "Trường" prefix if not present
        if (!preg_match('/^Trường\s/iu', $v)) {
            $v = 'Trường ' . $v;
        }

        // Title case the entire string
        $v = mb_convert_case($v, MB_CASE_TITLE, 'UTF-8');

        // Keep THCS/THPT/THTH uppercase after title case
        $v = preg_replace_callback('/\b(Thcs|Thpt|Thth)\b/', fn($m) => mb_strtoupper($m[0], 'UTF-8'), $v);

        $this->attributes['school'] = $v;
    }

    public function submissions()
    {
        return $this->hasMany(SubmissionModel::class, 'student_id');
    }

    public function assignments()
    {
        return $this->hasMany(AssignmentModel::class, 'teacher_id');
    }
}
