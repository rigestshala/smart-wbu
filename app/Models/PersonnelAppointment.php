<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonnelAppointment extends Model
{
    use HasFactory;

    public static $role_type = ['Administrative', 'Academic', 'Council'];

    public static $appointment_type = ['Appointed', 'Acting', 'Ex Officio'];

    protected $casts = [
        'is_main' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public $fillable = [
        'personnel_role_id',
        'school_unit_id',
        'appointment_type',
        'is_main',
        'start_date',
        'end_date',
    ];

    protected $appends = ['role_type', 'is_active'];

    protected static function booted()
    {
        static::updating(function ($appointment) {
            return $appointment->isActive;
        });
        static::deleting(function ($appointment) {
            return $appointment->isActive;
        });
    }

    public function schoolUnit()
    {
        return $this->belongsTo(SchoolUnit::class);
    }

    public function personnel(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }

    protected function roleType(): Attribute
    {
        $role = \DB::table('personnel_roles')
            ->where('id', $this->personnel_role_id)
            ->first();

        if ($role === null) return new Attribute(get: fn () => null);

        $role_type = $role->type;

        return new Attribute(
            get: function () use ($role_type) {
                if ($role_type == 1) return 'Administrative';
                elseif ($role_type == 2) return 'Academic';
                return 'Council';
            }
        );
    }

    protected function isActive(): Attribute
    {
        return new Attribute(
            get: fn () => $this->start_date < now() && $this->end_date->addMonth(1) > now()
        );
    }
}
