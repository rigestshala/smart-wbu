<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelTrainingInfo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personnel_training_info';

    public $fillable = [
        'type',
        'topic',
        'year_completed',
        'institution',
        'country_id',
    ];


    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
