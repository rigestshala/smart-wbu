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
        'visit',
    ];

    public function studyPrograms()
    {
        return $this->belongsToMany(StudyProgram::class, 'admission_study_programs', 'admission_application_id', 'program_id');
    }

    public function studentScholarshipTypes()
    {
        return $this->belongsToMany(StudentScholarshipType::class, 'admission_scholarships', 'admission_application_id', 'scholarship_id');
    }
}
