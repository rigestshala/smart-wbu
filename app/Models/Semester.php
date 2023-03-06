<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Semester extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'year_id',
        'name',
        'name_en',
        'week_count',
        'start_date',
        'end_date',
        'type'
    ];

    public static $names = ['Female', 'Male'];
    public static $names_en = ['Fall', 'Spring', 'Summer', 'Additional Exams', 'Resit Exams/Additional Exams'];

    public function academicYear(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'year_id');
    }

    public function courses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function syllabuses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Syllabus::class);
    }

    /**
     * Get the weeks for the semester.
     */
    public function weeks()
    {
        return $this->hasMany(SemesterWeek::class);
    }
}
