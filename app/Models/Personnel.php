<?php

namespace App\Models;

use App\Custom\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    use HasFactory, HasRoles;

    public static $title = [0 => 'Mr', 1 => 'Mrs', 2 => 'PhD', 3 => 'Msc', 4 => 'MA', 5 => 'BA'];

    public static $gender = ['Male', 'Female'];

    public static $document = [0 => 'ID Card', 1 => 'Passport'];

    public static $employment_type = [0 => 'Full-Time', 1 => 'Part-Time'];

    protected $table = 'personnel';

    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'father_name',
        'birthdate',
        'birthplace_city',
        'birthplace_country_id',
        'gender',
        'photo',
        'id_document_type',
        'id_personal_number',
        'security_number',
        'employment_type',
        'internal_phone',
        'email',
        'office_number',
        'citizenship',
        'second_citizenship',
    ];

    public static function booted()
    {
       static::created(function($personnel){
            $documentTypes = \DB::table('personnel_document_types')->select('document_id', 'document_name')->get();
            foreach ($documentTypes as $key => $documentType) {
                $personnel->documents()->create(['document_type_id'=> $documentType->document_id]);
            }
       });
    }

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class, 'birthplace_country_id');
    }

    public function education(): \Illuminate\Database\Eloquent\Relations\HasMany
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

    public function appointments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelAppointment::class);
    }

    public function publications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelPublication::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelDocument::class);
    }

    public function contact(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(PersonnelContact::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'person');
    }
}
