<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Admission extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    public static $gender = ['female', 'male'];

    public static $marital_status = ['single', 'married', 'divorced', 'widowed', 'other'];

    public static $status = ['waiting', 'registered'];

    public static $document = ['passport' => 'Passport', 'id' => 'ID Card'];

    public static $blood = ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    protected $fillable = [
        'admission_application_id',
        'first_name',
        'last_name',
        'father_name',
        'gender',
        'photo',
        'birthdate',
        'birthplace_zone',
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
        'legal_guardian_phone',

        'address',
        'address_zone',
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
        'scholarship_amount',
        'calculated_fee',
        'program_fee',

        'study_program_id',
        'graduated_from_beder',
        'is_albanian',
        'note',
    ];

    // TODO: Add when safe to always check for google token
    // protected static function booted() 
    // 
    //     static::created(function(){
    //         (new \App\Services\GoogleService)->checkTokenValid();
    //     });        
    // }

    protected static function booted()
    {
        static::created(function () {
            dispatch(new \App\Jobs\RefreshGoogleTokenJob());
        });
    }

    public function languages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdmissionLanguage::class);
    }

    public function studyProgram(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function highSchool()
    {
        return $this->hasOne(AdmissionPreviousEducation::class)
            ->where('education_type', 'high school');
    }

    public function previousUniversity()
    {
        // TODO: User whereNot after inverters are removed
        // ->whereNot('education_type', 'high school');
        return $this->hasOne(AdmissionPreviousEducation::class)
            ->where('education_type', '<>', 'high school');

    }

    public function scholarship(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }


    public function toSearchableArray()
    {
        return
        array_merge(
            $this->only('first_name', 'last_name', 'study_program_id', 'status'),
            ['program_type' => $this->studyProgram->type],
            ['academic_year' => $this->created_at->year],

        );
    }
}
