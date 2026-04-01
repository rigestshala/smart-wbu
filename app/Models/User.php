<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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

    public function isSuperadmin()
    {
        return in_array($this->email, config('app.superadmins'));
    }

    protected function roles(): Attribute
    {
        // Default roles for when there's no person assigned.
        if ($this->person === null) {
            return Attribute::make(get: fn () => []);
        }
    
        // If the person is of type Personnel
        if (get_class($this->person) == Personnel::class) {
            // Get the current date
            $now = Carbon::now();
    
            // Get the roles based on the current appointments
            $roles = DB::table('personnel_appointments')
                ->where('personnel_id', $this->person->id)
                ->where('start_date', '<', $now)
                ->where('end_date', '>', $now)
                ->whereNull('deleted_at')
                ->pluck('personnel_role_id')
                ->toArray();
    
            // If roles exist, retrieve the BIS role keys
            if (!empty($roles)) {
                return Attribute::make(
                    get: fn () => DB::table('personnel_roles')
                        ->whereIn('id', $roles)
                        ->pluck('bis_role_key')
                        ->toArray()
                );
            }
    
            return Attribute::make(get: fn () => []);
        }
    
        // Default to student role if not Personnel
        return Attribute::make(get: fn () => ['student']);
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
        return $this->is_personnel && $this->person->is_department_head;
    }
    public function getIsDepartmentCoordinatorAttribute(){
        return $this->is_personnel && $this->person->is_department_coordinator;
    }
    public function getIsDeanAttribute(){
        return $this->hasRoles(['dean']);
    }
    public function getIsChancellorAttribute(){
        return $this->hasRoles(['bis_university_manager']);
    }
    public function getIsHumanResourcesAttribute(){
        return $this->hasRoles(['bis_human_resources']);
    }
    public function getIsAdvisorAttribute(){
        return $this->is_personnel && $this->person->is_advisor;
    }
    public function getIsDeanOfStudentsAttribute(){
        return $this->hasRoles(['dean_of_students']);
    }
    public function getIsViceRectorAttribute(){
        return $this->hasRoles(['vice_rector']);
    }
    public function getIsHeadOfCurriculumAttribute(){
        return $this->person?->is_head_of_curriculum;
    }
    public function getIsItOfficeAttribute(){
        return $this->person?->is_it_office;
    }
    public function getIsScholarshipOfficeAttribute(){
        return $this->hasRoles(['bis_scholarship']);
    }

    public function getIsSyllabusCommitteeAttribute(){
        return $this->hasRoles(['syllabus_committee']);
    }

    public function getIsTeachingAssistantAttribute(){
        return $this->hasRoles(['teaching_assistant']);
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

   /**
     * Determine the department of department head.
     *
     * @return bool
     */
    public function getDepartmentAttribute()
    {
        if ($this->is_department_head) {
            $depHeadAppointment = $this->person?->appointments()->active()->where('personnel_role_id', 5)->first();
            $departmentId = $depHeadAppointment?->schoolUnit->department_id;

            if ($departmentId) {
                return Department::find($departmentId);
            }
        }
        return null;
    }

   /**
     * Determine the department of department head.
     *
     * @return bool
     */
    public function getFacultyAttribute()
    {
        if ($this->is_dean) {
            $deanAppointment = $this->person?->appointments()->active()->where('personnel_role_id', 3)->first();
            $facultyId = $deanAppointment?->schoolUnit->faculty_id;

            if ($facultyId) {
                return Faculty::find($facultyId);
            }
        }
        return null;
    }

    
}
