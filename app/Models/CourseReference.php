<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseReference extends Model
{
    use HasFactory, SoftDeletes;
    //, HasUuids;

    // public $primaryKey = 'uuid';
    // public function getIdAttribute(){ 
    //     return $this->uuid ?? $this->attributes['id'];
    // }

    public $fillable = [
        'course_id',
        'semester_id',
        'reference',
        'order',
        'uuid',
    ];

    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
