<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurriculaDefinitionVersionCourse extends Model
{
    use HasFactory, SoftDeletes;

     /**
     * The courses that belong to the curricula.
     */
    public function courses()
    {
        return $this->belongsTo(CourseDefinitionVersion::class);
    }

    public function curriculum()
    {
        return $this->belongsTo(CurriculaDefinitionVersion::class, 'curricula_definition_version_id');
    }
}
