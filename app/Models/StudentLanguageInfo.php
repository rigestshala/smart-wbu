<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentLanguageInfo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'student_language_info';

    public static $level = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];

    protected $dates = ['exam_date'];

    protected $fillable = [
        'language_id',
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

    public function language(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudentLanguage::class, 'language_id');
    }

    public function getAlbanianDescriptionAttribute(): string
    {
        $descriptions = [
            'A1' => 'Fillestar',
            'A2' => 'Elementar',
            'B1' => 'Mesatar',
            'B2' => 'Mesatar i Avancuar',
            'C1' => 'Avancuar',
            'C2' => 'Ekspert'
        ];

        return $descriptions[$this->level] ?? 'Niveli i panjohur';
    }

    public function getEnglishDescriptionAttribute(): string
    {
        $descriptions = [
            'A1' => 'Beginner',
            'A2' => 'Elementary',
            'B1' => 'Intermediate',
            'B2' => 'Upper Intermediate',
            'C1' => 'Advanced',
            'C2' => 'Proficiency'
        ];

        return $descriptions[$this->level] ?? 'Unknown level';
    }

    public static function getLevelEnglishDescriptions(): array
    {
        return [
            'A1' => 'Beginner',
            'A2' => 'Elementary',
            'B1' => 'Intermediate',
            'B2' => 'Upper Intermediate',
            'C1' => 'Advanced',
            'C2' => 'Proficiency'
        ];
    }

    public static function getLevelAlbanianDescriptions(): array
    {
        return [
            'A1' => 'Fillestar',
            'A2' => 'Elementar',
            'B1' => 'Mesatar',
            'B2' => 'Mesatar i Avancuar',
            'C1' => 'Avancuar',
            'C2' => 'Ekspert'
        ];
    }

}
