<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentTranscript extends Model
{
    use HasFactory, SoftDeletes;

    public $dates = ['issue_date'];
}
