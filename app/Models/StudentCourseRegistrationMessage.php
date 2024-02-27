<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentCourseRegistrationMessage extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'student_course_reg_id',
        'message_from',
        'message',
        'message_status',
    ];

    public function studentCourseRegistartion(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudentCourseRegistration::class);
    }
}
