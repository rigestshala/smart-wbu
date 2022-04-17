<?php

namespace App\Models;

use App\Custom\HasLongAttributes;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Country extends Model
{
    use HasLongAttributes;

    public function student()
    {
        return $this->hasMany(Student::class);
    }
}
