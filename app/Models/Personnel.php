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


    public static $title = [
        'Prof. Asoc. Dr.',
        'Prof. Assoc.',
        'Prof. Dr.',
        'Assist. Prof. Dr.',
        'Prof. Asoc. Dr.',
        'PhD.',
        'Dr.',
        'PhD Candidate',
        'LLM',
        'MA',
        'MSc. Spa.',
        'BCh.',
        'Msc.',
        'Mr.',
        'Ms.'
    ];


    public static $gender = ['Male', 'Female'];

    public static $document = ['id', 'passport'];

    public static $employment_type = [0 => 'Part time', 1 => 'Full time'];

    protected $table = 'personnel';

    // protected $appends = ['hasActiveAppointment'];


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
        'bio',
        'bio_en',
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

    public function langs()
    {
        return $this->hasManyThrough(PersonnelLanguage::class, PersonnelLanguageInfo::class, 'personnel_id', 'id', 'id', 'language_id');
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
     * Scope a query to only include personnel associated with the current semester.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCurrent($query)
    {
        return $query->where('courses.semester_id', app()->make('currentSemester')->id);
    }

    /**
     * Define a relationship to retrieve the non-sealed courses associated with the personnel.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function courses()
    {
        return $this->hasManyThrough(Course::class, PersonnelCourse::class, 'personnel_id', 'id', 'id', 'course_id');//->where('is_sealed', false);
    }

    public function surveyCourses()
    {
        return $this->hasManyThrough(Course::class, PersonnelCourse::class, 'personnel_id', 'id', 'id', 'course_id')
            ->where('survey', true);//->where('is_sealed', false);
    }


    /**
     * Define a relationship to retrieve the non-sealed courses associated with the personnel.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function activeCourses()
    {
        return $this->hasManyThrough(Course::class, PersonnelCourse::class, 'personnel_id', 'id', 'id', 'course_id')
            ->where('is_sealed', false);
    }

    /**
     * Define a relationship to retrieve all courses associated with the personnel.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function allCourses()
    {
        return $this->hasManyThrough(Course::class, PersonnelCourse::class, 'personnel_id', 'id', 'id', 'course_id');
    }

    public function studentAdvisors(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentAdvisor::class);
    }

    public function students(): \Illuminate\Database\Eloquent\Relations\hasManyThrough
    {
        return $this->hasManyThrough(Student::class, StudentAdvisor::class, 'personnel_id', 'id', 'id', 'student_id');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'person');
    }

    /**
     * Get the total lecture hours for the personnel.
     *
     * @return int
     */
    public function getTotalLectureHoursAttribute()
    {
        $lectureHoursArray = $this->allCourses->where('semester_id', app('currentSemester')->id)->pluck('lecture_hour_per_week')->toArray();

        $totalLectureHours = array_sum($lectureHoursArray);

        return $totalLectureHours;
    }
    /**
     * Get the total seminar hours for the personnel.
     *
     * @return int
     */
    public function getTotalSeminarHoursAttribute()
    {
        $seminarHoursArray = $this->allCourses->where('semester_id', app('currentSemester')->id)->pluck('seminar_hour_per_week')->toArray();

        $totalSeminarHours = array_sum($seminarHoursArray);

        return $totalSeminarHours;
    }

    /**
     * Get the total laborator hours for the personnel.
     *
     * @return int
     */
    public function getTotalLabHoursAttribute()
    {
        $labHoursArray = $this->allCourses->where('semester_id', app('currentSemester')->id)->pluck('lab_hour_per_week')->toArray();

        $totalLabHours = array_sum($labHoursArray);

        return $totalLabHours;
    }

    /**
     * Get the total hours for the personnel.
     *
     * @return int
     */
    public function getTotalHoursAttribute()
    {
       return $this->totalLectureHours + $this->totalSeminarHours + $this->totalLabHours;
    }

    /**
     * Check if the personnel has any active appointments.
     *
     * @return bool
     */
    public function getHasActiveAppointmentAttribute()
    {
        $activeAppointments = $this->appointments()->active()->get();

        if (!$activeAppointments->isEmpty()) {
            return true;
        }

        return false;
    }

    /**
     * Check if the personnel is a lecturer or assistant based on active appointments.
     *
     * @return bool
     */
    public function getIsLecturerOrAssistantAttribute()
    {
        $activeAppointments = $this->appointments()
            ->active()
            ->whereIn('personnel_role_id', [19, 20])
            ->get();

        return !$activeAppointments->isEmpty();
    }

    /**
     * Check if the personnel is a lecturer or assistant based on active appointments.
     *
     * @return bool
     */
    public function getIsHeadOfCurriculumAttribute()
    {
        $activeAppointments = $this->appointments()
            ->active()
            ->where('school_unit_id', 7)
            ->get();

        return !$activeAppointments->isEmpty();
    }

    public function getIsDepartmentHeadAttribute()
    {
        $activeAppointments = $this->appointments()
            ->active()
            ->where('personnel_role_id', 5)
            ->get();

        return !$activeAppointments->isEmpty();
    }

    public function getIsDepartmentCoordinatorAttribute()
    {
        $activeAppointments = $this->appointments()
            ->active()
            ->where('personnel_role_id', 6)
            ->get();

        return !$activeAppointments->isEmpty();
    }

    public function getIsItOfficeAttribute()
    {
        $activeAppointments = $this->appointments()
            ->active()
            ->where('school_unit_id', 1)
            ->get();

        return !$activeAppointments->isEmpty();
    }

    public function getIsAdvisorAttribute(){
        return $this->students()->where('status', 'ongoing')->exists();
    }

    public function getHasBachelorCourseRegistrationPeriodAttribute()
    {
        if ( !$this->is_advisor ) {
            return false;
        }

        $currentSemesterId = app('latestSemester')->id;
        
        $registrationPeriod = SemesterCourseRegistration::query()
            ->where('semester_id', $currentSemesterId)
            ->where('study_program_type', 'bachelor')
            ->where('user_type', 'App\Models\Personnel')
            ->where('type', 'registration')
            ->orderBy('id', 'desc')
            ->first(); 

        if ($registrationPeriod) {
            return $registrationPeriod->start_date <= now() && now() <= $registrationPeriod->end_date;
        }

        return false;
    }

    public function getHasMasterCourseRegistrationPeriodAttribute()
    {
        if ( !$this->is_advisor ) {
            return false;
        }

        $currentSemesterId = app('currentSemester')->id;
        
        $registrationPeriod = SemesterCourseRegistration::query()
            ->where('semester_id', $currentSemesterId)
            ->where('study_program_type', 'master')
            ->where('user_type', 'App\Models\Personnel')
            ->where('type', 'registration')
            ->orderBy('id', 'desc')
            ->first(); 

        if ($registrationPeriod) {
            return $registrationPeriod->start_date <= now() && now() <= $registrationPeriod->end_date;
        }

        return false;
    }

    public function getHasBachelorAddAndDropPeriodAttribute()
    {
        if ( !$this->is_advisor ) {
            return false;
        }

        $currentSemesterId = app('currentSemester')->id;
        
        $addAndDropPeriod = SemesterCourseRegistration::query()
            ->where('semester_id', $currentSemesterId)
            ->where('study_program_type', 'bachelor')
            ->where('user_type', 'App\Models\Personnel')
            ->where('type', 'add_drop')
            ->orderBy('id', 'desc')
            ->first(); 

        if ($addAndDropPeriod) {
            return $addAndDropPeriod->start_date <= now() && now() <= $addAndDropPeriod->end_date;
        }

        return false;
    }

    public function getHasMasterAddAndDropPeriodAttribute()
    {
        if ( !$this->is_advisor ) {
            return false;
        }

        $currentSemesterId = app('currentSemester')->id;
        
        $addAndDropPeriod = SemesterCourseRegistration::query()
            ->where('semester_id', $currentSemesterId)
            ->where('study_program_type', 'master')
            ->where('user_type', 'App\Models\Personnel')
            ->where('type', 'add_drop')
            ->orderBy('id', 'desc')
            ->first(); 

        if ($addAndDropPeriod) {
            return $addAndDropPeriod->start_date <= now() && now() <= $addAndDropPeriod->end_date;
        }

        return false;
    }

    public function getHasCourseRegistrationOrAddDropPeriodAttribute()
    {
        return $this->has_bachelor_course_registration_period 
            || $this->has_master_course_registration_period 
            || $this->has_bachelor_add_and_drop_period 
            || $this->has_master_add_and_drop_period;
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
