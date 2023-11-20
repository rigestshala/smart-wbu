<?php

namespace App\Models;

use App\Custom\HasFullName;
use App\Custom\StringEmploymentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Personnel extends Model
{
    use HasFactory, HasFullName, SoftDeletes, Searchable, StringEmploymentType;

    public static $title = ['Mr.', 'Ms.', 'Msc', 'PhD', 'MA', 'LLM', 'PhD Candidate', 'Assist. Prof. Dr.', 'Prof. Dr', 'Prof. Asoc. Dr.'];

    public static $gender = ['Male', 'Female'];

    public static $document = ['id', 'passport'];

    public static $employment_type = [0 => 'Part time', 1 => 'Full time'];

    protected $table = 'personnel';

    protected $appends = ['hasActiveAppointment'];


    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'father_name',
        'birthdate',
        'birthplace_city',
        'birthplace_country_id',
        'gender',
        'photo',
        'id_document_type',
        'id_personal_number',
        'security_number',
        'employment_type',
        'internal_phone',
        'email',
        'office_number',
        'citizenship',
        'second_citizenship',
    ];

    public static function booted()
    {
        static::created(function ($personnel) {
            $documentTypes = \DB::table('personnel_document_types')->select('id', 'name')->get();
            foreach ($documentTypes as $key => $documentType) {
                $personnel->documents()->create(['document_type_id' => $documentType->id]);
            }
        });
    }

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class, 'birthplace_country_id');
    }

    public function education(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelEducationInfo::class);
    }

    public function trainings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelTrainingInfo::class);
    }

    public function languages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelLanguageInfo::class);
    }

    public function appointments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelAppointment::class);
    }

    public function publications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelPublication::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelDocument::class);
    }

    /**
     * Define the residence contact relationship for the personnel.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function contact(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(PersonnelContact::class)->where('type', 'residence');
    }

    /**
     * Define the contacts relationship for the personnel.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function contacts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PersonnelContact::class);
    }

    /**
     * Scope a query to only include popular users.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCurrent($query)
    {
        return $query->where('courses.semester_id', app()->make('currentSemester')->id);
    }

    // /**
    //  * The courses that belong to the personnel.
    //  */
    // public function courses()
    // {
    //     return $this->hasMany(PersonnelCourse::class)->where('courses.grades_finalized', 0);
    // }

    public function courses()
    {
        return $this->hasManyThrough(Course::class, PersonnelCourse::class, 'personnel_id', 'id', 'id', 'course_id')->where('is_sealed', false);
    }

    public function allCourses()
    {
        return $this->hasManyThrough(Course::class, PersonnelCourse::class, 'personnel_id', 'id', 'id', 'course_id');
    }

    public function studentAdvisors(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentAdvisor::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'person');
    }

    public function getHasActiveAppointmentAttribute()
    {
        $activeAppointments = $this->appointments()->active()->get();

        if (!$activeAppointments->isEmpty()) {
            return true;
        }
        return false;
    }

    public function getIsLecturerOrAssistantAttribute()
    {
        $activeAppointments = $this->appointments()
            ->active()
            ->whereIn('personnel_role_id', [19, 20]) // Check for lecturer or assistant roles
            ->get();

        return !$activeAppointments->isEmpty();
    }

    public function toSearchableArray()
    {
        return
        array_merge(
            $this->only('title', 'first_name', 'last_name', 'employment_type'), 
            ['has_active_appointment' => $this->hasActiveAppointment],
        );
    }
}
