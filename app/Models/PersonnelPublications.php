<?php

namespace App\Models;

use App\Custom\IsOrderedById;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelPublications extends Model
{
    use HasFactory, IsOrderedById;

    protected $table = 'personnel_publications';

    public $fillable = [
        'code',
        'citation',
        'author_count',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
