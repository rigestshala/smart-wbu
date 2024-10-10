<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class StudyProgram extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    // TODO: Add view and controller to allow UI management for super-admin

    // protected $visible = ['id', 'name', 'name_en','type'];

    protected function name() :Attribute
    {
        $locale = \App::getLocale();
        return Attribute::make(
            get: fn (string $value) => $this->attributes[ $locale == 'en' ? 'name_en' : 'name' ]
        );
    }

    protected function getTruncatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        $name = $locale == 'en' ? $this->attributes['name_en'] : $this->attributes['name'];

        // Check if the name is longer than 20 characters
        if (mb_strlen($name) > 50) {
            // Use mb_substr to properly handle UTF-8 characters
            return mb_substr($name, 0, 20) . '...' . mb_substr($name, -20);
        }

        return $name;
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * The languages that belong to the study program.
     */
    public function languages()
    {
        return $this->belongsToMany(Language::class, 'study_program_languages', 'study_program_id', 'language_id')->withPivot('start_year');
    }

    /**
     * Get the curriculums for the study program.
     */
    public function curricula()
    {
        return $this->hasOne(CurriculaDefinitionVersion::class)->ofMany('start_year', 'max');
    }

    /**
     * Get the curriculums for the study program.
     */
    public function curriculums()
    {
        return $this->hasMany(CurriculaDefinitionVersion::class);
    }

    /**
     * Get the fees for all years.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fees()
    {
        return $this->hasMany(UniversityFee::class);
    }

    /**
     * Get fee for the current year.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function fee()
    {
        return $this->hasOne(UniversityFee::class)->where('year_id', app('currentAcademicYear')->id);
    }

    /**
     * Get the curriculum versions to string seperated by comma for the study program.
     */
    public function getCurriculumVersionsAttribute()
    {
        return collect($this->curriculums->pluck('start_year'))->implode(',');
    }

    public function students(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function normalStudents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class)->where('status', '<>', 'terminated');
    }

    public function studentsOrderedByName(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class)->orderBy('first_name');
    }

    /**
     * Get the students without advisors for the study program.
     */
    public function getStudentsWithoutAdvisorAttribute()
    {
        $studentsWithAdvisors = StudentAdvisor::pluck('student_id');
        return $this->students->where('status', 'ongoing')->reject(function ($student) use ($studentsWithAdvisors) {
            return $studentsWithAdvisors->contains($student->id);
        });
    }

    public function scopeActive($query)
    {
        return $query
            ->where('start_date', '<', now())
            ->where('end_date', '>', now());
    }

    public function scopeOrderById($query, $order = [])
    {
        return $query->orderByRaw('array_position(ARRAY[' . implode(',', $order) . ']::integer[], id)');
    }

    public function isActive()
    {
        return now()->between($this->start_date, $this->end_date);
    }

    public function toSearchableArray()
    {
        return array_merge(
            $this->only('name', 'name_en', 'department_id', 'type'),
            ['faculty' => $this->department->faculty_id],
            ['active' => $this->isActive()],
        );
    }
}
