<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected function getTranslatedNameAttribute() : string
    {
        $locale = App::getLocale();
        return $this->attributes[$locale == 'en' ? 'name_en' : 'name'];
    }

    public function studyPrograms(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudyProgram::class);
    }

    public function faculty(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function courses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function schoolUnits(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SchoolUnit::class);
    }

    public function academicSchoolUnit(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SchoolUnit::class)->where('type', 'academic');
    }
    public function administrativeSchoolUnit(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SchoolUnit::class)->where('type', 'administrative');
    }

    public function getHeadAttribute()
    {
        return $this->administrativeSchoolUnit
            ?->appointments()
            ->active()
            ->where('personnel_role_id', 5)
            ->first()
            ?->personnel;
    }
}
