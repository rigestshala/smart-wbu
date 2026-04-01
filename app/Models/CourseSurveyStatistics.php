<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseSurveyStatistics extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
        'course_id',
        'personnel_id',
        'mean',
        'percentage',
        'completed_count',
    ];
}
