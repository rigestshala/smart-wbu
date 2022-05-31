<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelLanguageInfo extends Model
{
    use HasFactory;

    public static $level = ['A1','A2', 'B1', 'B2', 'C1', 'C2'];

    protected $table = 'personnel_language_info';

    public $fillable = [
        'language_id',
        'is_main',
        'level',
        'training_type',
        'exam_type',
        'score',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
