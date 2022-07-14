<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentScholarshipType extends Model
{
    use HasFactory;

    protected $table = 'student_scholarship_types';

    protected $fillable = [
        'name',
        'status',
        'percentage',
    ];
}
