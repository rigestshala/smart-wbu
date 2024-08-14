<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentTransferCourse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'student_id',
        'transfer_id',
        'grade_type',
        'grade_point',
        'grade_letter',
        'grade_over_four',
        'grade_over_ten',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function studentTransfer()
    {
        return $this->belongsTo(StudentTransfer::class, 'transfer_id');
    }
}
