<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use HasFactory, SoftDeletes;

    protected function name() :Attribute
    {
        $locale = \App::getLocale();
        return Attribute::make(
            get: fn (string $value) => $this->attributes[ $locale == 'en' ? 'name_en' : 'name' ]
        );
    }

    public function departments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function studyPrograms(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(StudyProgram::class, Department::class);
    }

    public function getDeanAttribute()
    {
        $facultySchoolUnit = SchoolUnit::where('name', $this->name_en)->first();
        $deanRoleAppointment = PersonnelAppointment::where('personnel_role_id', 3)->where('school_unit_id', $facultySchoolUnit->id)->active()->first();
        dd($deanRoleAppointment);
        return $this->hasManyThrough(StudyProgram::class, Department::class);
    }
    
}