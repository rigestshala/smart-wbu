<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class AcademicYear extends Model
{
    use HasFactory;

    protected $dates = ['start_date', 'end_date'];

    public function semesters(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Semester::class, 'year_id');
    }

    public function fees(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UniversityFee::class, 'year_id');
    }

    public function getStudentsAttribute()
    {
        return Student::whereBetween('reg_date', [$this->start_date, $this->end_date])->get();
    }
}
