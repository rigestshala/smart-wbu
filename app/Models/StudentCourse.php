<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;





class StudentCourse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'semester_id',
        'course_id',
        'is_editable',
    ];

    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /**
     * Determines if the course is a repeat for the student.
     */
    public function getIsRepeatAttribute()
    {
        $course = $this->course;
        $courses = $this->student->courses()
            ->where('courses.version_id', $course->version_id)
            ->where('courses.id', '<>', $course->id)
            ->pluck('courses.id');
       
        if (count($courses) === 0) {
            return false;
        }
    
        return $this->student->allCourseRegistrations()
            ->where('created_at', '<', $this->created_at)
            ->count() > 0;
    }
}
