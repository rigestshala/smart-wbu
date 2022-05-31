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

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }
}
