<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use SoftDeletes, HasApiTokens, HasFactory, Notifiable;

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
        'language',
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
        if ($this->person === null) {
            $roles = [];
        } else if (get_class($this->person) == Personnel::class) {

            $positions = DB::table('personnel_appointments')
                ->where('personnel_id', $this->person->id)
                ->where([['start_date', '<',  'now()'], ['end_date', '>', 'now()'],])
                ->pluck('personnel_role_id')->toArray();

            $roles = DB::table('personnel_roles')->whereIn('id', $positions)->pluck('bis_role_key')->toArray();
        } else {
            $roles = ['student'];
        }

        return Attribute::make(
            get: fn () => $roles,
        );
    }

    public function person()
    {
        return $this->morphTo();
    }

    public function hasRoles($roles)
    {
        foreach ($this->roles as $role) {
            foreach ($roles as $r) {
                if ($role == $r) return true;
            }
        }
        return false;
    }

    public function getIsPersonnelAttribute()
    {
        return $this->person_type === "App\Models\Personnel";
    }
    public function getIsStudentAttribute(){
        return $this->person_type === "App\Models\Student";
    }
    public function getIsLecturerAttribute(){
        return $this->hasRoles(['bis_academic_lecturer']);
    }
    public function getIsAdmissionAttribute(){
        return $this->hasRoles(['bis_admission']);
    }
    public function getIsStudentAffairsAttribute(){
        return $this->hasRoles(['bis_student_affairs']);
    }
    public function getIsFinanceAttribute(){
        return $this->hasRoles(['bis_finance']);
    }
    public function getIsDepartmentHeadAttribute(){
        return $this->hasRoles(['bis_department_head']);
    }
    public function getIsHumanResourcesAttribute(){
        return $this->hasRoles(['bis_human_resources']);
    }
    public function getIsAdvisorAttribute(){
        return $this->is_personnel && $this->person->students()->where('status', 'ongoing')->exists();
    }
    public function getIsDeanOfStudentsAttribute(){
        return $this->hasRoles(['dean_of_students']);
    }


    /**
     * Get the messages for the user suspended.
     */
    public function suspendedMessage(): HasOne
    {
        return $this->hasOne(StudentSuspendedMessage::class)->whereNull('deleted_at');
    }


   /**
     * Determine if the person is a bachelor student.
     *
     * @return bool
     */
    public function getIsBachelorAttribute()
    {
        if ($this->person_type === "App\Models\Student" && optional($this->person?->studyProgram)->type === 'bachelor') {
            return true;
        }
        return false;
    }

    
}
