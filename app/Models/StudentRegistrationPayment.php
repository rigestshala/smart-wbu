<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRegistrationPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'semester_id',
        'payment_status',
    ];

}
