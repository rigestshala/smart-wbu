<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentTransfer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'transfer_type',
        'from_program_id',
        'to_program_id',
        'from_university',
        'from_faculty',
        'from_department',
        'from_program',
        'matricullation_no',
        'average',
        'transfer_date',
        'old_student_no',
    ];

    public function courses()
    {
        return $this->hasMany(StudentTransferCourse::class, 'transfer_id')->whereNotNull('course_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
