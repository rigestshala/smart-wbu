<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionPreviousEducation extends Model
{
    use HasFactory;
    
    public static $education_types = [1 => 'high school', 2 => 'bachelor', 3 => 'master'];

    public static $school_types = [1 => 'public', 2 => 'private'];

    protected $fillable = [
        'student_id',
        'education_type',
        'school_name',
        'school_type',
        'school_city',
        'school_country_id',
        'graduation_date',
        'average',
        'average_vkm',
        'study_language_id',
        'diploma_no',
        'faculty',
        'department',
        'program',
        'matriculation_no',
    ];
}
