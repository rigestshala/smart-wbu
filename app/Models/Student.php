<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Country;

class Student extends Model
{

    public static $gender = ['Male', 'Female'];

    public static $status = ['Single', 'Married'];

    public static $document = ['Passport', 'ID Card'];

    public static $blood = ['A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    protected $fillable = [
        'name',
        'surname',
        'father_name',
        'gender',
        'birthdate',
        'birth_place',
        'birth_country',
        'document_type',
        'personal_number',
        'status',
        'blood',
        'citizenship',
        'second_citizenship',
        'email',
        'phone',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
