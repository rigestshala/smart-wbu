<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyProgram extends Model
{
    use HasFactory, SoftDeletes;

    // TODO: Add view and controller to allow UI management for super-admin

    protected $visible = ['id', 'name', 'type'];

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // public function languages(): \Illuminate\Database\Eloquent\Relations\HasMany
    // {
    //     return $this->hasMany(Admission::class);
    // }

    /**
     * The languages that belong to the study program.
     */
    public function languages()
    {
        return $this->belongsToMany(Language::class, 'study_program_languages', 'study_program_id', 'language_id');
    }

    public function students(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function scopeActive($query)
    {
        return $query
            ->where('start_date', '<', now())
            ->where('end_date', '>', now());
    }

    public function scopeOrderById($query, $order = [])
    {
        return $query->orderByRaw('array_position(ARRAY[' . implode(',', $order) . ']::integer[], id)');
    }
}
