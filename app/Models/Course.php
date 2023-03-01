<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
        'semester_id',
        'department_id',
        'code',
        'name',
        'type',
        'semester_order',
        'lecture_hour_per_week',
        'seminar_hour_per_week',
        'lab_hour_per_week',
        'credit',
        'ects',
        'midterm_count',
        'quiz_count',
        'project_count',
        'term_project_count',
        'lab_count',
        'attendance_count',
        'attendance_percent',
        'midterm_percent',
        'quiz_percent',
        'project_percent',
        'term_project_percent',
        'lab_percent',
        'final_percent',
        'off_classrom_study_count',
        'off_classrom_study_hour',
        'assignment_count',
        'assignment_hour',
        'midterm_hour',
        'final_hour',
        'other_count',
        'other_hour',
        'classroom_hours',
        'name_en',
        'old_id',
        'grades_finalized',
        'ref_id',
        'version_id',
        'is_locked',
        'section_order',
    ];

    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function courseVersion(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CourseDefinitionVersion::class, 'version_id');
    }

    /**
     * The personnel that belong to the course.
     */
    public function personnel()
    {
        return $this->belongsToMany(Personnel::class, 'personnel_courses')->withPivot('role_type');
    }

    // /**
    //  * The lecture that belong to the course.
    //  */
    // public function lecturer()
    // {
    //     return $this->hasOne(Personnel::class, 'personnel_courses')->withPivot('role_type')->wherePivot('role_type', 'lecturer');
    // }

    // /**
    //  * The lecture that belong to the course.
    //  */
    // public function assistant()
    // {
    //     return $this->hasOne(Personnel::class, 'personnel_courses')->withPivot('role_type')->wherePivot('role_type', 'lecturer');
    // }

    public function getLecturerAttribute()
    {
        $lecturer = null;
        foreach ($this->personnel as $personnel) {
            if($personnel->pivot->role_type === 'lecturer'){
                $lecturer = $personnel;
            }
        }
        return $lecturer->setAppends(['fullname']);
    }

    public function getAssistantAttribute()
    {
        $assistant = null;
        foreach ($this->personnel as $personnel) {
            if($personnel->pivot->role_type === 'assistant'){
                $assistant = $personnel;
            }
        }
        return $assistant?->setAppends(['fullname']);
    }

    public function syllabuses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Syllabus::class);
    }
    public function syllabusAlb(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Syllabus::class)->where('lang_id', 1);
    }
    public function syllabusEn(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Syllabus::class)->where('lang_id', 2);
    }

    public function getDescriptionAlbAttribute()
    {
        return collect(Syllabus::where('course_id', $this->id)->where('lang_id', 1)->pluck('course_desc'))->first();
    }

    public function getDescriptionEnAttribute()
    {
        return collect(Syllabus::where('course_id', $this->id)->where('lang_id', 2)->pluck('course_desc'))->first();
    }

    /**
     * The students that belong to the course throught studentCourse.
     */
    public function students()
    {
        return $this->hasManyThrough(Student::class, StudentCourse::class, 'course_id', 'id', 'id', 'student_id');
    }

    /**
     * The semesters that belong to the course.
     */
    public function semesters()
    {
        return $this->belongsToMany(Semester::class, 'student_courses',  'course_id', 'semester_id');
    }

    public function textbooks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseTextbook::class);
    }

    public function references(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseReference::class);
    }

    public function getDurationHoursAttribute()
    {
        return $this->lecture_hour_per_week + $this->seminar_hour_per_week + $this->lab_hour_per_week;
    }
    public function getTotalWorkloadAttribute()
    {
        return (16 * $this->duration_hours) 
                + ($this->off_classrom_study_count * $this->off_classrom_study_hour) 
                + ($this->assignment_count * $this->assignment_hour)
                + ($this->midterm_count * $this->midterm_hour)
                + $this->final_hour
                + ($this->other_count * $this->other_hour);
    }

    public function getSyllabusLockedAttribute()
    {
        foreach ($this->syllabuses as $syllabus) {
            return $syllabus->is_locked;
        }
    }
}
