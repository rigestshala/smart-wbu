<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Semester extends Model
{
    use HasFactory, SoftDeletes;

    public static $week_count = [7 => 'summer', 16 => 'normal'];

    protected $fillable = [
        'year_id',
        'name',
        'name_en',
        'week_count',
        'start_date_bachelor',
        'end_date_bachelor',
        'start_date_master',
        'end_date_master',
        'type'
    ];

    protected function name() :Attribute
    {
        $locale = \App::getLocale();
        return Attribute::make(
            get: fn ($value) => $this->attributes[$locale == 'en' ? 'name_en' : 'name'] ?? $value
        );
    }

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
