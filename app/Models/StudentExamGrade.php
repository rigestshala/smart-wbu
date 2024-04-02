<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentExamGrade extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $fillable = [
        'old_id',
        'student_id',
        'course_id',
        'exam_id',
        'semester_id',
        'grade_point',
        'grade_type',
        'grade_letter',
        'student_attended',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function exam()
    {
        return $this->belongsTo(CourseExam::class, 'exam_id');
    }
}