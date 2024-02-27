<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseAttendanceDetail extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public $fillable = [
        "attendance_id",
        "hour_order",
        "hour_type"
    ];
}
