<?php

namespace App\Custom;

trait HasFullName
{
    public function getFullnameAttribute()
    {
        return $this->first_name . " " . $this->last_name;
    }
}
