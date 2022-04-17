<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Country extends Model
{
    public function student()
    {
        return $this->hasMany(Student::class);
    }
}
