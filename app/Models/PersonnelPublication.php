<?php

namespace App\Models;

use App\Custom\IsOrderedById;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelPublication extends Model
{
    use HasFactory, IsOrderedById, SoftDeletes;

    protected $table = 'personnel_publications';

    public $fillable = [
        'pub_type_id',
        'citation',
        'author_count',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
