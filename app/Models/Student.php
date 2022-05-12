<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    public static $gender = ['Male', 'Female'];

    public static $status = ['Single', 'Married'];

    public static $document = [ 'passport' => 'Passport', 'id_card' => 'ID Card'];

    public static $blood = ['A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    protected $fillable = [
        'name',
        'surname',
        'father_name',
        'gender',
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
        'email',
        'phone',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
