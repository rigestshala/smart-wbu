<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseAttendance extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $fillable = [
        "student_id",
        "course_id",
        "week_id",
        "semester_id",
        "lecture_hours",
        "seminar_hours",
        "lab_hours"
    ];

    protected $with = ['details'];

    public function details(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseAttendanceDetail::class, 'attendance_id');
    }

    public function week(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

}
