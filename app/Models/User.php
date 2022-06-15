<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'password',
        'person_id',
        'person_type',
        'last_login',
        'notified_email',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // public function personnel_appointment(): \Illuminate\Database\Eloquent\Relations\HasMany
    // {
    //     return $this->hasMany(PersonnelAppointment::class);
    // }

    protected function roles(): Attribute
    {
        return Attribute::make(
            // get: fn () => \DB::table('personnel_appointment')->where('personnel_id', $this->user->person_id)->pluck('position'),
        );
    }

    public function person()
    {
        // return Student ose return Personnel (person_type dhe person_id); (polymorphic)

        return $this->morphTo();

        // User::first()->person->first_name;
        // User::first()->person->last_name;
    }
}
