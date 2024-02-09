<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SyllabusOutline extends Model
{
    use HasFactory, SoftDeletes;
    //, HasUuids;

    // public $primaryKey = 'uuid';
    // public function getIdAttribute(){ 
    //     return $this->uuid ?? $this->attributes['id'];
    // }

    public $fillable = [
        'syllabus_id',
        'text',
        'order',
        'uuid',
    ];

    public function scopeOrderByOrder($query)
    {
        return $query->orderBy('order');
    }

    public function syllabus(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Syllabus::class);
    }
}
