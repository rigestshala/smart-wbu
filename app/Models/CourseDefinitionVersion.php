<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseDefinitionVersion extends Model
{
    use HasFactory, SoftDeletes;

    protected $makeHidden = ['syllabus', 'evaluation'];
    
    protected $fillable = [
        'code',
        'name',
        'name_en',
        'language',
        'level',
        'department_id',
        'lecture_hour_per_week',
        'seminar_hour_per_week',
        'lab_hour_per_week',
        'credit',
        'ects',
        'start_year',
        'is_thesis',
        'evaluation',
        'syllabus',
    ];
    
    protected function name() :Attribute
    {
        $locale = \App::getLocale();
        return Attribute::make(
            get: fn (string $value) => $this->attributes[ $locale == 'en' ? 'name_en' : 'name' ]
        );
    }
    public function curriculaVersionCourses(): \Illuminate\Database\Eloquent\Relations\hasMany
    {
        return $this->hasMany(CurriculaDefinitionVersionCourse::class);
    }

    public function curriculaVersions()
    {
        return $this->hasManyThrough(CurriculaDefinitionVersion::class, CurriculaDefinitionVersionCourse::class, 'course_definition_version_id', 'id', 'id', 'curricula_definition_version_id');
    }

    public function courseDefinition()
    {
        return $this->hasOne(CourseDefinition::class, 'code', 'code')->where('language', $this->language);
    }
}
