<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    public static $gender = ['Male', 'Female'];

    public static $marital_status = ['Single', 'Married'];

    public static $document = ['Passport','ID Card'];

    public static $blood = ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    public static $reg_reasons = ['Admission Exam', 'GPA', 'OSYM', 'SAT'];

    protected $fillable = [
        'first_name',
        'last_name',
        'father_name',
        'email',
        'gender',
        'photo',
        'birthdate',
        'birthplace_district',
        'birthplace_municipality',
        'birthplace_city',
        'birthplace_country_id',
        'id_document_type',
        'id_personal_number',
        'marital_status',
        'blood',
        'citizenship',
        'second_citizenship',
        'personal_email',
        'phone',

        'father_phone',
        'father_profession',
        'father_current_occupation',
        'mother_phone',
        'mother_profession',
        'mother_current_occupation',
        'home_phone',

        'address',
        'address_city',
        'address_district',
        'address_municipality',
        'address_country_id',

        'family_address',
        'family_address_city',
        'family_address_district',
        'family_address_municipality',
        'family_address_country_id',

        'study_program_id',
        'matricullation_number',
        'reg_date',
        'reg_reason',
        'reg_score',
        'is_graduated_beder',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function highSchool()
    {
        $highSchoolKey = array_search( 'high school', StudentPreviousEducation::$education_types);

        return $this->hasOne(StudentPreviousEducation::class)
            ->where('education_type', $highSchoolKey);
    }

    public function previousUniversity()
    {
        $highSchoolKey = array_search( 'high school', StudentPreviousEducation::$education_types);

        return $this->hasOne(StudentPreviousEducation::class)
            ->whereNot('education_type', $highSchoolKey);
    }

    public function languageInfo():\Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentLanguageInfo::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function studyProgram(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'person');
    }

}
