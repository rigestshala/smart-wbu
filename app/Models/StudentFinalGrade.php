<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentFinalGrade extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
	'deleted_at',
        'student_id',
        'course_id',
        'exam_session_id',
        'course_type',
        'grade_type',
        'grade_point',
        'grade_letter',
        'grade_over_four',
        'grade_over_ten',
        'is_na',
    ];


    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
