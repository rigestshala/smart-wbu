<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentTermination extends Model
{
    use HasFactory, SoftDeletes;

    public $dates = ['date', 'decision_date'];

    protected $fillable = [
        'student_id',
        'reason_id',
        'date',
        'decision_date',
        'decision_number',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
