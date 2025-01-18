<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelEducationInfo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personnel_education_info';

    public static $degree = ['bachelor', 'master', 'phd'];

    public static $is_ongoing = ['true', 'false'];

    public $fillable = [
        'degree',
        'is_ongoing',
        'year_completed',
        'university',
        'faculty',
        'department',
        'program',
        'country_id',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
