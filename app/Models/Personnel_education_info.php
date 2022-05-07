<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personnel;

class Personnel_education_info extends Model
{
    use HasFactory;

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
