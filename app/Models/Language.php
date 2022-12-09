<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

     /**
     * The study programs that belong to language.
     */
    public function studyPrograms()
    {
        return $this->belongsToMany(StudyProgram::class, 'study_program_languages', 'language_id', 'study_program_id');
    }
}