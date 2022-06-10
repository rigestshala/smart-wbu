<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelContact extends Model
{
    use HasFactory;

    protected $table = 'personnel_contact';

    public $fillable = [
        'personal_email',
        'address',
        'post_code',
        'address_district',
        'address_city',
        'address_country_id',
        'contact_number',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
