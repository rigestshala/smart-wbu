<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseDefinition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'language',
    ];

    public function lastVersion()
    {
        return $this->belongsTo(CourseDefinitionVersion::class, 'last', 'id');
    }
}
