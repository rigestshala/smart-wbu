<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use EvaluationSystem;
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
        'attendance_percent',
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
        
        if (count($this->previousCourseRegistrations) === 0) {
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
        if ($this->course->version->is_thesis || $this->isRepeat) {
            return true;
        }

        if ($this->course->version->level === 'bachelor') {
            return $this->attendancePercent >= config('app.attendance_required_percent_bachelor');
        }
        
        return $this->attendancePercent >= config('app.attendance_required_percent_master');
    }

    // public function getAttendancePercentAttribute()
    // {
    //     $currentSemester = Semester::find($this->course->semester_id);
        
    //     $courseRegDate = $this->student->courseRegistrations()->where('semester_id', $currentSemester->id)->first()->created_at;

    //     $weekCount = $currentSemester->weeks()->where('type', $this->student->studyProgram->type)->where('start_date', '>=', $courseRegDate)->count();

    //     $maxPossibleAttendance = ($this->course->lecture_hour_per_week + $this->course->seminar_hour_per_week + $this->course->lab_hour_per_week) * $weekCount;

    //     $attendances = $this->student->attendances()->where('course_id', $this->course->id)->get();

    //     $currentStudentAttendance = 0;
    //     foreach ($attendances as $attendance) {
    //         $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours + $attendance->lab_hours;
    //     }
     
    //     $attendancePercent = number_format(($currentStudentAttendance / $maxPossibleAttendance) * 100, 2);

    //     return $attendancePercent;
    // }
}
