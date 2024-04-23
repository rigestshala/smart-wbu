<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonnelAppointment extends Model
{
    use HasFactory, SoftDeletes;

    public static $role_type = ['administrative', 'academic', 'council'];

    public static $appointment_type = ['appointed', 'acting', 'ex_officio'];

    protected $dates = ['start_date', 'end_date'];

    public $fillable = [
        'personnel_role_id',
        'school_unit_id',
        'appointment_type',
        'is_main',
        'start_date',
        'end_date',
    ];

    protected $appends = ['role_type', 'is_active', 'is_end_date_approaching'];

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

    public function role(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PersonnelRole::class, 'personnel_role_id');
    }

    protected function roleType(): Attribute
    {
        $role = \DB::table('personnel_roles')
            ->where('id', $this->personnel_role_id)
            ->first();

        if ($role === null) return new Attribute(get: fn () => null);

        return new Attribute(get: fn () => $role->type);
    }

    protected function getIsActiveAttribute(): bool
    {
        return ($this->start_date < now() || $this->start_date = now()) && $this->end_date > now();
    }

    public function scopeActive($query)
    {
        return $query->where('start_date', '<=', now())->where('end_date', '>=', now())->whereNull('deleted_at');
    }

    public function scopeLecturers($query)
    {
        return $query->where('personnel_role_id', 19);
    }

    protected function isEndDateApproaching(): Attribute
    {
        $endDate = Carbon::parse($this->end_date);

        return new Attribute(
            get: fn () => $endDate->diffInDays(Carbon::now()) <= 7
        );
    }
}
