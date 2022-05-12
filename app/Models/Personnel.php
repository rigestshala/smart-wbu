<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    use HasFactory;

    public static $titles = ['Mr', 'Mrs', 'PhD', 'Msc', 'MA', 'BA'];

    public static $gender = ['Male', 'Female'];

    public static $marital_status = ['Single', 'Married'];

    public static $document = ['Passport', 'ID Card'];

    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'father_name',
        'birthdate',
        'birth_place',
        'birthplace_country_id',
        'gender',
        'document_type',
        'id_personal_number',
        'security_number',
        'employment_type',
        'internal_phone',
        'email',
        'office_number',
        'citizenship',
        'second_citizenship',
    ];
    protected $table = 'personnel';

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function education_info(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelEducationInfo::class);
    }

    public function training_info(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelTrainingInfo::class);
    }

    public function language_info(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelLanguageInfo::class);
    }

    public function appointment(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelAppointment::class);
    }
}
