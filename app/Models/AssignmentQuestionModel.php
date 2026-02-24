<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssignmentQuestionModel extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'assignment_questions';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'assignment_id',
        'type',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'score',
        'question_order'
    ];

    /**
     * Get the options as an array.
     * This handles mapping individual columns option_a, option_b, etc. to a unified array.
     */
    public function getOptionsAttribute()
    {
        // If the 'options' column exists (JSON), return it decoded
        if (isset($this->attributes['options'])) {
            return json_decode($this->attributes['options'], true);
        }

        // Otherwise return the individual columns map
        return [
            'A' => $this->option_a,
            'B' => $this->option_b,
            'C' => $this->option_c,
            'D' => $this->option_d,
        ];
    }

    public $incrementing = true;
}
