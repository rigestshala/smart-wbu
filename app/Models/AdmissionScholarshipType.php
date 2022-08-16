<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionScholarshipType extends Model
{
    use HasFactory;

    protected $table = 'admission_scholarship_types';

    protected $fillable = [
        'name',
        'percentage',
        'active',
    ];
}
