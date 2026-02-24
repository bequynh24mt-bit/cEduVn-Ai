<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionModel extends Model
{
    protected $table = 'submissions';
    protected $primaryKey = 'id';
    public $timestamps = false; // Table doesn't have created_at/updated_at, uses submitted_at instead

    protected $fillable = [
        'assignment_id',
        'student_id',
        'total_score',
        'grading_details',
        'submitted_at',
        'status',
        'attempt_count',
        'feedback',
    ];

    protected $casts = [
        'grading_details' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(AssignmentModel::class, 'assignment_id');
    }

    public function student()
    {
        return $this->belongsTo(UserModel::class, 'student_id');
    }
}
