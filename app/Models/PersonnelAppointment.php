<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelAppointment extends Model
{
    use HasFactory;

    protected $table = 'personnel_appointment';

    public static $role_type = ['Administrative','Academic', 'Council'];

    public static $unit = ['Administrative','Academic', 'Council'];

    public static $appointment_type = ['Appointed','Acting', 'Ex Officio'];

    protected $casts = [
        'is_main' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public $fillable = [
        'role_type',
        'position',
        'unit',
        'appointment_type',
        'is_main',
        'start_date',
        'end_date',
    ];

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }

    // public function user(): \Illuminate\Database\Eloquent\Relations\HasMany
    // {
    //     return $this->hasMany(User::class);
    // }
}
