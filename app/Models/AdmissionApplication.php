<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Http\Requests\AdmissionPostRequest;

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

    public function admissionScholarshipTypes()
    {
        return $this->belongsToMany(AdmissionScholarshipType::class, 'admission_application_scholarships', 'admission_application_id', 'scholarship_id');
    }

    public function isFieldRequired($field)
    {
        $test = new AdmissionPostRequest();
        $rules = $test->rules();
        if (array_key_exists($field, $rules)) {
            foreach ($rules as $key => $rule) {
                $rule = explode("|", $rule);
                if (in_array("required", $rule)) {
                    return true;
                } else {
                    return false;
                }
            }
        }
    }
}
