<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'year_id',
        'name',
        'name_en',
        'start_date_bachelor',
        'end_date_bachelor',
        'start_date_master',
        'end_date_master',
    ];

    public function academicYear(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'year_id');
    }

    public function courses()
    {
        return $this->hasManyThrough(Course::class, CourseExamSession::class, 'exam_session_id', 'id', 'id', 'course_id');
    }
}
