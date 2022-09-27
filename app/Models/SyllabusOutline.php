<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SyllabusOutline extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
        'syllabus_id',
        'text',
    ];


    public function syllabus(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Syllabus::class);
    }
}
