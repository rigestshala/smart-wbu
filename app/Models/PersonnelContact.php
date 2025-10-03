<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelContact extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personnel_contact';

    public $fillable = [
        'personnel_id',
        'personal_email',
        'address',
        'post_code',
        'address_district',
        'address_city',
        'address_country_id',
        'contact_number',
        'type',
    ];

    /**
     * Define the relationship between PersonnelContact and Personnel.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
