<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Http\Requests\AdmissionPostRequest;
use Laravel\Scout\Searchable;

class AdmissionApplication extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'name',
        'surname',
        'city',
        'school',
        'average',
        'phone',
        'email',
        'status',
        'visit',
    ];

    public function admissionStudyPrograms()
    {
        return $this->belongsToMany(StudyProgram::class, 'admission_study_programs', 'admission_application_id', 'program_id');
    }

    /**
     * Study programs that belong to the admission application.
     */
    public function studyPrograms()
    {
        return $this->hasManyThrough(StudyProgram::class, AdmissionStudyProgram::class, 'admission_application_id', 'id', 'id', 'program_id');
    }

    /**
     * Scholarships that belong to the admission application.
     */
    public function scholarships()
    {
        return $this->hasManyThrough(AdmissionScholarshipType::class, AdmissionApplicationScholarship::class, 'admission_application_id', 'id', 'id', 'scholarship_id');
    }

    public function admissionScholarships()
    {
        return $this->belongsToMany(AdmissionScholarshipType::class, 'admission_application_scholarships', 'admission_application_id', 'scholarship_id');
    }

    public function isFieldRequired($field)
    {
        $rules = (new AdmissionPostRequest)->rules();

        $rule = $rules[$field] ?? null;
        if ($rule === null) return false;

        $rulesArray = is_array($rule) ? $rule : explode("|", $rule);
        return in_array('required', $rulesArray);
    }

    public function toSearchableArray()
    {
        return
        array_merge(
            $this->only('name', 'surname', 'email', 'city', 'school', 'status'),
        );
    }
}
