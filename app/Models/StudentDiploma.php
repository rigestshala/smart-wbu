<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentDiploma extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = [
        'print_date'
    ];

    public $fillable = [
        'student_id',
        'print_date',
        'printed_by',
        'diploma_data',
        'diploma_no',
        'filename',
        'filepath',
    ];
}
