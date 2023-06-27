<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use EvaluationSystem;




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
    
        return $this->student->allCourseRegistrations()->where('created_at', '<', $this->created_at)->count() > 0;
    }

    /**
     * Determines if the course is attended by the student or not.
     * TODO: fix this function
     */
    public function getIsAttendedAttribute()
    {
        $course = $this->course;
        $student = $this->student;

        // Calculate the attendance percentage
        $attendancePercent = $student->generateAttendancePercent($course);

        // Check if the attendance percentage is over 70%
        $isAttended = $attendancePercent >= 70;

        return $isAttended;
    }





    public function calculateFinalGrade()
    {
        $exams = $this->course->exams;
        $student = $this->student;
        $overallPoints = 0;
    
        foreach ($exams as $exam) {
            $points = $exam->getPointEffect($this->course, $student);
            $overallPoints += $points;
        }
    
        $letterGrade = EvaluationSystem::pointsToLetter($overallPoints, $student);
    
        return $letterGrade;
    }



    public function getFinalGradeAttribute()
    {
        return $this->calculateFinalGrade();
    }
}
