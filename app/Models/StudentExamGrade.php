<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentExamGrade extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
        'student_id',
        'course_id',
        'exam_id',
        'grade_point',
        'student_attended',
    ];
}
