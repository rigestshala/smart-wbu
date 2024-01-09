<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentGraduation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'thesis_defence_date',
        'graduation_date',
        'graduation_decision_date',
        'graduation_decision_number',
        'graduation_diploma_no', 
        'graduation_issue_date',
        'graduation_is_reg_docs',
        'graduation_is_grad_docs',
        'graduation_is_finalized',
        'graduation_finalized_date',
        'thesis_name',
        'thesis_name_en',
        'diploma_withdrawn',
        'diploma_register_no',
    ];

    protected $dates = ['thesis_defence_date', 'graduation_date', 'graduation_decision_date', 'graduation_issue_date'];
}
