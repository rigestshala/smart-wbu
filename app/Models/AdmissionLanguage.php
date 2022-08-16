<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionLanguage extends Model
{
    use HasFactory;

    public static $level = ['A1','A2', 'B1', 'B2', 'C1', 'C2'];

    protected $fillable = [
        'admission_id',
        'language_id',
        'is_native',
        'level',
        'exam_type',
        'exam_date',
        'score',
    ];

    public function admission(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }
}
