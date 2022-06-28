<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdmissionApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'surname',
        'city',
        'school',
        'average',
        'phone',
        'email',
    ];

    public function studyPrograms()
    {
        return $this->belongsToMany(StudyProgram::class, 'admission_study_programs', 'admission_application_id', 'program_id');
    }
}
