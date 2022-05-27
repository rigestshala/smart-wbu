<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentLanguageInfo extends Model
{
    use HasFactory; 

    protected $table = 'student_language_info';

    public static $level = ['A1'=>'A1','A2'=>'A2', 'B1'=>'B1', 'B2'=>'B2', 'C1'=>'C1', 'C2'=>'C2'];

    protected $fillable = [
        'name',
        'is_native',
        'level',
        'exam_type',
        'exam_date',
        'score',
    ];

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
