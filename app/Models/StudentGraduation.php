<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentGraduation extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['thesis_defence_date', 'graduation_date', 'graduation_decision_date', 'graduation_issue_date'];
}
