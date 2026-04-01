<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class CurriculaDefinitionVersion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'study_program_id',
        'start_year',
        'semesters',
    ];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected $appends = ['electives'];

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
            ->where('course_definition_version_id', '!=', 0)
            ->where('curricula_definition_version_courses.deleted_at', null)
            ->withPivot('semester', 'type', 'elective')
            ->orderByPivot('semester');
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function currentStudents() {
        return $this->hasManyThrough(Student::class, StudyProgram::class);
    }

    public function getElectivesAttribute()
    {
        return DB::table('curricula_definition_version_courses')
            ->where([
                'curricula_definition_version_id' => $this->id, 
                'course_definition_version_id' => 0,
            ])->get();
    }
}
