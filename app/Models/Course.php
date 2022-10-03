<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
    ];

    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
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

    public function students(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentCourse::class);
    }

    public function textbooks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseTextbook::class);
    }

    public function references(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseReference::class);
    }

    public function getTotalEvaluationPercentAttribute()
    {
        return $this->midterm_count * $this->midterm_percent +
            $this->quiz_count * $this->quiz_percent +
            $this->project_count * $this->project_percent +
            $this->term_project_count * $this->term_project_percent +
            $this->lab_count * $this->lab_percent +
            $this->attendance_count * $this->attendance_percent;
    }

    public function getFinalExamPercentAttribute()
    {
        return 100 - $this->TotalEvaluationPercent;
    }

    public function getDurationHoursAttribute()
    {
        return $this->lecture_hour_per_week + $this->seminar_hour_per_week + $this->lab_hour_per_week;
    }

    public function getTotalWorkloadAttribute()
    {
        return 16 * $this->DurationHours +
            $this->off_classrom_study_count * $this->off_classrom_study_hour +
            $this->assignment_count * $this->assignment_hour +
            $this->midterm_count * $this->midterm_hour +
            $this->final_hour +
            $this->other_count * $this->other_hour;
    }

    public function getTotalWorkloadOverTwentyFiveAttribute()
    {
        return $this->TotalWorkload / 25;
    }

    public function getSyllabusLockedAttribute()
    {
        foreach ($this->syllabuses as $syllabus) {
            return $syllabus->is_locked;
        }
    }
}
