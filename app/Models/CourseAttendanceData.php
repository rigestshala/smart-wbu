<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Week;
use App\Models\Outline;
use App\Models\Personnel;
use Carbon\Carbon;

class CourseAttendanceData extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'course_id',
        'week_id',
        'hour_id',
        'hour_type',
        'outline_id',
        'happened_at',
        'created_at',
        'updated_at',
        'deleted_at',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'happened_at' => 'datetime',
    ];



    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function week()
    {
        return $this->belongsTo(Week::class);
    }

    public function outline()
    {
        return $this->belongsTo(Outline::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(Personnel::class, 'updated_by');
    }

    
}
