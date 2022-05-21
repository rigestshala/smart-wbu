<?php

namespace App\Models;

use App\Custom\HasLongAttributes;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    public $primaryKey = 'country_id';

    use HasLongAttributes;

    public function student(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function personnel(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Personnel::class);
    }
}
