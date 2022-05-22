<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentLanguageInfo extends Model
{
    use HasFactory;

    public static $level = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];

    public static $training_type = ['private', 'public'];

    public static $exam_type = ['TOEFL', 'TOEIC', 'IELTS', 'SAT', 'ACT', 'LSAT', 'GRE', 'GMAT'];

    protected $fillable = [
        'is_main',
        'level',
        'training_type',
        'exam_type',
        'score',
    ];

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
