<?php

namespace App\Custom;

trait HasFullName
{
    public function getFullNameAttribute()
    {
        return $this->first_name . " " . $this->last_name;
    }

    public function getFullNameWithTitleAttribute($customTitle = null)
    {
        $title = $customTitle ?? $this->title;
        return $title . " " . $this->first_name . " " . $this->last_name;
    }
}
