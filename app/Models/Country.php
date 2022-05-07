<?php

namespace App\Models;

use App\Custom\HasLongAttributes;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Personnel;

class Country extends Model
{
    use HasLongAttributes;

    public function student()
    {
        return $this->hasMany(Student::class);
    }

    public function personnel()
    {
        return $this->hasMany(Personnel::class);
    }
}
