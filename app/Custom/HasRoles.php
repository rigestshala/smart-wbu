<?php

namespace App\Custom;
use App\Models\Student;

trait HasRoles
{
    protected static function booted()
    {
       if (self::class == Student::class) {
            return ['student'];
       }
    }
}