<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personnel_documents';

    public $fillable = [
        'document_type_id',
        'exists',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }

    public function getTypeAttribute()
    {
        return \DB::table('personnel_document_types')
            ->select('name')
            ->where('id', $this->document_type_id)
            ->pluck('name')
            ->first();
    }
}
