<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelTrainingInfo extends Model
{
    use HasFactory;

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
