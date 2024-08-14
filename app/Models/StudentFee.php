<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentFee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'year_id',
        'scholarship_percent',
        'scholarship_amount',
        'official_amount',
        'total_amount',
        'remaining_amount',
        'extra_amount',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'year_id');
    }
}
