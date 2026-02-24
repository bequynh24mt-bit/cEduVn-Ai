<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssignmentModel extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'assignments';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'teacher_id',
        'title',
        'subject',
        'class_target',
        'grade_level',
        'description',
        'deadline',
        'duration_minutes',
        'max_attempts',
        'max_score',
        'created_at',
        'status',
        'admin_feedback',
        'grading_type',
        'type'
    ];

    public function submissions()
    {
        return $this->hasMany(SubmissionModel::class, 'assignment_id');
    }

    public function questions()
    {
        return $this->hasMany(AssignmentQuestionModel::class, 'assignment_id');
    }

    public function teacher()
    {
        return $this->belongsTo(UserModel::class, 'teacher_id');
    }

    public $incrementing = true;
}
