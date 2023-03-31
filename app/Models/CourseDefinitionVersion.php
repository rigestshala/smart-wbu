<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseDefinitionVersion extends Model
{
    use HasFactory, SoftDeletes;
    
    public function curriculaVersionCourses(): \Illuminate\Database\Eloquent\Relations\hasMany
    {
        return $this->hasMany(CurriculaDefinitionVersionCourse::class);
    }

    public function curriculaVersions()
    {
        return $this->hasManyThrough(CurriculaDefinitionVersion::class, CurriculaDefinitionVersionCourse::class, 'course_definition_version_id', 'id', 'id', 'curricula_definition_version_id');
    }
}
