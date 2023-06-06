<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseLanguage extends Model
{
    use HasFactory;

    protected $primaryKey = null;
    protected $table = 'course_languages';

    protected function language()
    {
        return $this->belongsTo(Language::class);
    }

    protected function getNameAttribute()
    {
        return \App::getLocale() == 'sq' ? $this->language->name_sh : $this->language->name;
    }
}
