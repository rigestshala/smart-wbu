<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelLanguageInfo extends Model
{
    use HasFactory, SoftDeletes;

    public static $level = ['A1','A2', 'B1', 'B2', 'C1', 'C2'];

    protected $table = 'personnel_language_info';

    public $fillable = [
        'language_id',
        'is_main',
        'level',
        'exam_type',
        'score',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
