<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelDocuments extends Model
{
    use HasFactory;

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
            ->select('document_name')
            ->where('document_id', $this->document_type_id)
            ->pluck('document_name')
            ->first();
    }
}
