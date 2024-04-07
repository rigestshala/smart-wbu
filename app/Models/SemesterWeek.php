<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SemesterWeek extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['start_date', 'end_date'];


    /**
     * Get the semester that owns the week.
     */
    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseAttendance::class, 'week_id');
    }
}
