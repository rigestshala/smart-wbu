<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Syllabus extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'syllabuses';

    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function syllabusOutcomes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SyllabusOutcome::class);
    }

    public function syllabusOutlines(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SyllabusOutline::class);
    }
}
