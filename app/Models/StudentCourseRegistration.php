<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentCourseRegistration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'semester_id',
        'study_program_id',
        'course_reg_status',
        'course_reg_updated_by',
        'add_drop_status',
        'add_drop_updated_by',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function messages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentCourseRegistrationMessage::class, 'student_course_reg_id');
    }

    public function studentMessage(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentCourseRegistrationMessage::class, 'student_course_reg_id')
            ->where('message_from', 'student')
            ->latest('id');
    }

    public function advisorMessage(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentCourseRegistrationMessage::class, 'student_course_reg_id')
            ->where('message_from', 'advisor')
            ->latest('id');
    }
}
