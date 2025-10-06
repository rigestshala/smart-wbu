<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurriculaDefinitionVersion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'study_program_id',
        'start_year',
        'semesters',
    ];
    /**
     * Get the curriculums for the study program.
     */
    public function curriculaDefinitions()
    {
        return $this->hasMany(CurriculaDefinitionVersionCourse::class);
    }

    /**
     * The courses that belong to the curricula.
     */
    public function courses()
    {
        return $this->belongsToMany(CourseDefinitionVersion::class, 'curricula_definition_version_courses')
            ->withPivot('semester', 'type', 'elective')
            ->orderByPivot('semester');
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }
}
