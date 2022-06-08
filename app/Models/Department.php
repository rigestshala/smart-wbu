<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    public function studyPrograms()
    {
        return $this->hasMany(StudyProgram::class, 'department_id', 'id');
    }
}
