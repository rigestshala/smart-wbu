<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseExam extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
        'course_id',
        'classroom_id',
        'type',
        'order',
        'date',
        'percent',
        'eval_method',
        'curve_params',
        'over_point',
        'is_locked',
        'time',
        'place',
        'observer_id',
    ];

    /**
     * Get the course that owns the exam.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the observer that owns the exam.
     */
    public function observer(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'observer_id');
    }

    /**
     * Get the classroom that owns the exam.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }


    public function getTypeAlAttribute()
    {
        $type = $this->type;

        $translations = [
            'midterm' => 'gjysmë finale',
            'quiz' => 'kuiz',    
            'project' => 'projekt',  
            'term' => 'detyra', 
            'lab' => 'laborator',
            'final' => 'provimi final', 
            'attendance' => 'pjesëmarrja në mësim'
        ];

        return $translations[$type] ?? '';
    }
}
