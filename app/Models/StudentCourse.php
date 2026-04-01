<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StudentCourse extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'student_id',
        'semester_id',
        'course_id',
        'is_editable',
        'attendance_percent',
        'repeat_type',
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
    public function getPreviousCourseRegistrationsAttribute()
    {
        $course = $this->course;
        return $this->student->courses()
            ->where('courses.version_id', $course->version_id)
            ->where('courses.id', '<>', $course->id)
            ->orderByDesc('courses.id')
            ->get();
    }

    public function getIsRepeatAttribute()
    {
        
        if($this->repeat_type == 'repeat-exempt') {
            return true;
        }

        if($this->repeat_type == 'repeat') {
            return true;
        }
        
        if (count($this->previousCourseRegistrations) === 0) {
            return false;
        }
    
        if ($this->created_at === null) {
             return false;
        }

        return $this->student->allCourseRegistrations()->where('created_at', '<', $this->created_at)->count() > 0;
    }


    // public function calculateFinalGrade()
    // {
    //     $exams = $this->course->exams;
    //     $student = $this->student;
    //     $overallPoints = 0;
    
    //     foreach ($exams as $exam) {
    //         $points = $exam->getPointEffect($this->course, $student);
    //         $overallPoints += $points;
    //     }
    
    //     $letterGrade = EvaluationSystem::pointsToLetter($overallPoints, $student);
    
    //     return $letterGrade;
    // }

    public function getIsAttendedAttribute()
    {
        if ($this->course->version->is_thesis){ //|| $this->isRepeat) {
            return true;
        }

        
        // Uncomment the block below if you want to apply logic for repeaters (students repeating a course).
        // It checks if the student has previously taken the same course and handles 'NA' grades specifically.

        if ($this->isRepeat) {
            $prevFinalGrade = StudentFinalGrade::with('course')
                ->where('student_id', $this->student_id)
                ->whereHas('course', function ($query) {
                    $query->where('code', $this->course->code);
                })
                ->latest()
                ->first();

            if ($prevFinalGrade && $prevFinalGrade->grade_letter != 'NA') {
                // Student had a previous grade of not 'NA' — consider them as attended.
                return true;
            }

            // Optionally, you can apply additional attendance rules here for repeaters if needed.
        }

        return $this->student->hasSufficientAttendance($this->course);
    }

    public function getAttendancePercentAttribute()
    {
        $currentSemester = $this->course->semester; 

        $courseRegDate = $this->student->courseRegistrationForSemester($currentSemester)->first()->created_at;

        $weekCount = $currentSemester->weeks()->where('type', $this->course->version->level)->where('start_date', '>', $courseRegDate)->count();
        
        $maxPossibleAttendance = ($this->course->lecture_hour_per_week + $this->course->seminar_hour_per_week + $this->course->lab_hour_per_week) * $weekCount;
        
        if ($maxPossibleAttendance == 0) {
            return number_format(100.00, 2);
        }

        $attendances = \DB::table('course_attendances')->where('student_id', $this->student->id)->where('course_id', $this->course->id)->whereNull('deleted_at')->get();

        $currentStudentAttendance = 0;
        foreach ($attendances as $attendance) {
            $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours + $attendance->lab_hours;
        }
     
        $attendancePercent = number_format(($currentStudentAttendance / $maxPossibleAttendance) * 100, 2);

        return $attendancePercent;
    }
}
