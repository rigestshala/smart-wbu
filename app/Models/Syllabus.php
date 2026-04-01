<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Syllabus extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'syllabuses';

    public $fillable = [
        'id',
        'semester_id',
        'course_id',
        'section_order',
        'course_desc',
        'course_objective',
        'syllabus_lang_id',
        'is_locked',
        'basic_concepts',
        'lecturer_notes',
        'lang_id',
        'status',
        'updated_by',
    ];

    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function outcomes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SyllabusOutcome::class)->orderBy('order');
    }

    public function outlines(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SyllabusOutline::class)->orderBy('order');
    }
}
