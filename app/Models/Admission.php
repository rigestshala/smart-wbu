<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Admission extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    public static $gender = ['Male', 'Female'];

    public static $marital_status = ['Single', 'Married'];

    public static $document = ['Passport', 'ID Card'];

    public static $blood = ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    protected $fillable = [
        'admission_application_id',
        'first_name',
        'last_name',
        'father_name',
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

        'discount_percent',
        'scholarship_id',
        'scholarship_percent',

        'study_program_id',
        'graduated_from_beder',
        'note',
    ];

    public function languages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdmissionLanguage::class);
    }

    public function study_program(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function highSchool()
    {
        $highSchoolKey = array_search('high school', AdmissionPreviousEducation::$education_types);

        return $this->hasOne(AdmissionPreviousEducation::class)
            ->where('education_type', $highSchoolKey);
    }

    public function previousUniversity()
    {
        $highSchoolKey = array_search('high school', AdmissionPreviousEducation::$education_types);

        return $this->hasOne(AdmissionPreviousEducation::class)
            ->whereNot('education_type', $highSchoolKey);
    }


    public function toSearchableArray()
    {
        return
        array_merge(
            $this->only('first_name', 'last_name', 'study_program_id', 'status'),
            ['program_type' => $this->study_program->type],
            ['academic_year' => $this->created_at->year],

        );
    }
}
