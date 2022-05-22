<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelEducationInfo extends Model
{
    use HasFactory;

    protected $table = 'personnel_education_info';

    public static $degree = ['BA - Bachelor', 'MA - Master', 'PhD - Doctorate'];

    public static $is_ongoing = [0 => 'No', 1 => 'Yes'];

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
}
