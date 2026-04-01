<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseExam extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $dates = ['date'];

    public $fillable = [
        'name',
        'course_id',
        'semester_id',
        'classroom_id',
        'type',
        'order',
        'date',
        'percent',
        'eval_method',
        'curve_params',
        'over_point',
        'is_locked',
        'time',
        'place',
        'observer_id',
    ];

    /**
     * Get the course that owns the exam.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the observer that owns the exam.
     */
    public function observer(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'observer_id');
    }

    /**
     * Get the classroom that owns the exam.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the grades that belongs to the exam.
     */
    public function grades(): HasMany
    {
        return $this->HasMany(StudentExamGrade::class, 'exam_id');
    }

    /**
     * Get the result for a specific exam.
     *
     * If the grade point value is zero and the student did not attend, return 'NA' (Not Attended).
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Student  $student
     * @return string|integer  Points or 'NA'
     */
    public function getPoints($course, $student)
    {
        $hasAnyPoints = $this->grades()->where('course_id', $course->id)->exists();

        if(!$hasAnyPoints) return null;
        
        $points = $this->grades()
                    ->where('course_id', $course->id)
                    ->where('student_id', $student->id)
                    ->value('grade_point');

        $studentAttended = $this->grades()
                    ->where('course_id', $course->id)
                    ->where('student_id', $student->id)
                    ->value('student_attended');

        if ($this->type === 'final' && !$student->hasSufficientAttendance($course)) {
            return 'NA';
        }

        return $points;
    }

    public function getAllStudentsGradedAttribute()
    {
        
        $students = $this->course->students->where('status', 'ongoing');

        if(!in_array($this->type, ['final', 'midterm'])) {
            $students = $students->filter(fn($registration) => $registration->pivot?->repeat_type !== 'repeat-exempt');
            // dd([$students->pluck('id')->diff($this->grades()->pluck('student_id'))]);
        }
        // dd([$this->grades->count(), $students->count()]);

        return  $this->grades()->count() >= $students->count();
    }

    /**
     * Get the effect of the result over the exam's over_points.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Student  $student
     * @return float  The effect of the points
     */
    public function getPointEffect($course, $student)
    {
        $points = $this->getPoints($course, $student);

        if ($points === 'NA' || $points === 0 || $this->over_point === 0) {
            return number_format(0.00, 2);
        }

        $pointEffect = ($points / $this->over_point) * $this->percent;
        return number_format($pointEffect, 2);
    }




    public function getTypeAlAttribute()
    {
        $type = $this->type;

        $translations = [
            'midterm' => 'gjysmë finale',
            'quiz' => 'kuize',    
            'project' => 'projekte',  
            'term' => 'detyra', 
            'lab' => 'laborator',
            'final' => 'provimi final', 
            'attendance' => 'pjesëmarrja në mësim'
        ];

        return $translations[$type] ?? '';
    }
}
