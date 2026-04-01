<?php

namespace App\Models;

use App\Custom\HasFullName;
use App\Custom\StringGender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\GoogleService;
use App\Http\Requests\StudentPostRequest;
use App\Jobs\RegistrationProcess\SendStudentGmailAccountConfirmation;
use Laravel\Scout\Searchable;
use App\Models\StudentCourseRegistration;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Jobs\AddGoogleUserJob;
use App\Jobs\AddUserToOngoingGoogleGroupJob;

class Student extends Model
{
    use HasFactory, SoftDeletes, HasFullName, Searchable, StringGender;

    public static $gender = ['female', 'male'];

    public static $marital_status = ['single', 'married'];

    public static $document = ['passport' => 'Passport', 'id' => 'ID Card'];

    public static $status = ['ongoing', 'terminated', 'on exchange', 'graduated'];

    public static $blood = ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    protected $fillable = [
        'number',
        'first_name',
        'last_name',
        'email',
        'gender',
        'photo',
        'birthdate',
        'birthplace_zone',
        'birthplace_district',
        'birthplace_municipality',
        'birthplace_city',
        'birthplace_country_id',
        'id_document_type',
        'id_personal_number',
        'marital_status',
        'blood',
        'citizenship',
        'second_citizenship',
        'citizenship_str',
        'citizenship_str_en',
        'personal_email',
        'phone',

        'father_name',
        'father_phone',
        'father_profession',
        'father_current_occupation',
        'mother_phone',
        'mother_profession',
        'mother_current_occupation',
        'legal_guardian_phone',
        'home_phone',

        'address',
        'address_zone',
        'address_city',
        'address_district',
        'address_municipality',
        'address_country_id',

        'family_address',
        'family_address_city',
        'family_address_district',
        'family_address_municipality',
        'family_address_country_id',

        'study_program_id',
        'matriculation_number',
        'matriculation_register_no',
        'reg_date',
        // 'reg_reason',
        'is_alumni',

        'discount_percent',
        'scholarship_id',
        'scholarship_percent',
        'scholarship_amount',
        'program_fee',
        'calculated_fee',
        'status'
    ];

    protected $dates = ['reg_date', 'birthdate'];

    protected static function booted()
    {
        static::creating(function ($student) {
            // $student->email = $student->generate_email(Carbon::now()->year);
            // $student->number = $student->generate_number();
        });

        static::created(function($student){
            // $student->createUser();
            if (app('env') == 'production') {
                // SendStudentGmailAccountConfirmation::dispatch($student);
                // AddGoogleUserJob::dispatch($student);
                // AddUserToOngoingGoogleGroupJob::dispatch($student);
            }
        });
    }

    /**
     * Create a new user account for the student.
     */
    private function createUser()
    {
        $randomPassword = Str::random(12);

        User::create([
            'email' => $this->email,
            'password' => Hash::make($randomPassword),
            'person_id' => $this->id,
            'person_type' => 'App\Models\Student',
            'last_login' => Carbon::now(),
            'notified_email' => true,
        ]);
    }

    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    public function scopeGraduated($query)
    {
        return $query->where('status', 'graduated');
    }

    public function scopeTerminated($query)
    {
        return $query->where('status', 'terminated');
    }

    public function familyCountry()
    {
        return $this->belongsTo(Country::class, 'family_address_country_id');
    }

    public function birthplaceCountry()
    {
        return $this->belongsTo(Country::class, 'birthplace_country_id');
    }

    public function addressCountry()
    {
        return $this->belongsTo(Country::class, 'address_country_id');
    }

    /**
     * The courses that belong to the student.
     */
    public function courses()
    {
        return $this->hasManyThrough(Course::class, StudentCourse::class, 'student_id', 'id', 'id', 'course_id');
    }

    public function coursesWithPivot()
    {
        return $this->belongsToMany(Course::class, 'student_courses')
            ->whereNull('student_courses.deleted_at')
            ->withPivot('repeat_type');
    }

    /**
     * The courses that the student is enrolled in.
     */
    public function enrolledCourses()
    {
        return $this->hasMany(StudentCourse::class, 'student_id');
    }

    /**
     * Get the attendance percent for a specific course.
     *
     * @param \App\Models\Course $course
     * @return float
     */
    public function getAttendancePercent(Course $course)
    {
        $key = 'attendance_percent_' . $course->id . '_' . $this->id;

        return $this->generateAttendancePercent($course);
        return Cache::rememberForever($key, function () use ($course) {
            return $this->generateAttendancePercent($course);
        });         
    }

    /**
     * Get the courses that belong to the student for the current semester.
     */
    public function getSemesterCoursesAttribute()
    {
        return $this->courses->where('semester_id', app('currentSemester')->id);
    }

    /**
     * All course registrations that belong to the student.
     */
    public function allCourseRegistrations()
    {
        return $this->hasMany(StudentCourse::class);
    }

    /**
     * All course registrations payments that belong to the student.
     */
    public function allCourseRegistrationPayments()
    {
        return $this->hasMany(StudentRegistrationPayment::class);
    }

    public function semesterPayment($semesterId)
    {
        return $this->hasOne(StudentRegistrationPayment::class)->where('semester_id', $semesterId);
    }

    /**
     * Course registrations payment for current semester that belong to the student.
     */
    public function currentSemesterPayment()
    {
        return $this->hasOne(StudentRegistrationPayment::class)->where('semester_id', app('currentSemester')->id);
    }

    public function latestSemesterPayment()
    {
        return $this->hasOne(StudentRegistrationPayment::class)->where('semester_id', app('latestSemester')->id);
    }

    
    public function transfer()
    {
        return $this->hasOne(StudentTransfer::class);
    }

    /**
     * All surveys that belong to the student.
     */
    public function surveys()
    {
        return $this->hasMany(StudentSurvey::class);
    }

    public function semesterSurvey()
    {
        return $this->hasOne(StudentSurvey::class)->where('semester_id', app('currentSemester')->id);
    }

    /**
     * Check if the student has completed the survey for a specific course and semester.
     */
    public function hasCompletedSurvey($courseId, $personnelId, $semesterId)
    {
        return $this->surveys()
            ->where('course_id', $courseId)
            ->where('personnel_id', $personnelId)
            ->where('semester_id', $semesterId)
            ->whereHas('results')->exists();
    }

    /**
     * The semesters that belong to the course.
     */
    public function semesters()
    {
        return $this->belongsToMany(Semester::class, 'student_courses',  'student_id', 'semester_id');
    }

    /**
     * The semesters that belong to the course.
     */
    public function termination()
    {
        return $this->hasOne(StudentTermination::class);
    }
    /**
     * The transcripts that belong to the student.
     */
    public function transcripts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentTranscript::class);
    }

    /**
     * The last transcript that belongs to the student.
     */
    public function lastTranscript(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentTranscript::class)->latestOfMany();
    }

    public function advisor(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentAdvisor::class);
    }

    public function graduation(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentGraduation::class);
    }

    public function diploma(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentDiploma::class);
    }

    public function scholarship(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function examGrades(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentExamGrade::class);
    }

    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseAttendance::class);
    }

    public function fees(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentFee::class);
    }

    /**
     * Get the latest fee record for the current academic year.
     */
    public function currentYearFee(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentFee::class)
            ->where('official_amount', '<>', 0.00)
            ->where('year_id', app('currentAcademicYear')->id)
            ->latest('id');
    }

    public function nationality()
    {
        // TODO: should be citizenship, but only after migration is updated to have citizenship_id
        return $this->belongsTo(Country::class, 'citizenship');
    }

    public function secondNationality()
    {
        return $this->belongsTo(Country::class, 'second_citizenship');
    }

    /**
     * The academic year when the student was registered.
     */
    public function getAcademicYearAttribute()
    {
        return AcademicYear::where('start_date', '<=', $this->reg_date)
            ->where('end_date', '>', $this->reg_date)
            ->first();
    }

    /**
     * Current academic year of the student.
     */
    public function getActualAcademicYearAttribute()
    {
        if ($this->semesters->isNotEmpty()) {
            // If student has semesters, get the academic year of the most recent semester
            return $this->semesters->sortByDesc('id')->first()->academicYear->name;
        } else {
            // If student doesn't have semesters, use the regular academic year attribute
            return $this->academicYear->name;
        }
    }

    /**
     * Translated student status depending on locale.
     */
    public function getTranslatedStatusAttribute(): string
    {
        $translations = [
            'graduated' => __('diplomuar'),
            'ongoing' => __('në vijim'),
            'terminated' => __('çregjistruar'),
            'on exchange' => __('në shkëmbim'),
        ];

        $status = $translations[$this->status] ?? $this->status;

        return app()->getLocale() === 'sq' ? $status : $this->status;
    }

    /**
     * Translated gender depending on locale.
     */
    public function getTranslatedGenderAttribute(): string
    {
        $genderMap = [
            'sq' => [
                true => 'mashkull',
                false => 'femër',
            ],
            'default' => [
                true => 'male',
                false => 'female',
            ],
        ];

        $locale = app()->getLocale();
        $translations = $genderMap[$locale] ?? $genderMap['default'];

        return $translations[$this->gender] ?? 'unknown';
    }


    /**
     * The academic year when the student was registered.
     */
    public function getRegistrationRoundAttribute()
    {
        if ($this->studyProgram->type === 'master') {
            return '-';
        }
    
        return $this->reg_date < '2024-09-14' ? 1 : 2;
    }

    /**
     * The academic year when the student was registered.
     */
    public function getRegistrationPhaseAttribute()
    {
        if ($this->studyProgram->type === 'master') {
            return '-';
        }

        $startDate = $this->registration_round == 1 ? Carbon::create(2024, 8, 30) : Carbon::create(2024, 9, 28);
        $endDate = $this->registration_round == 1 ? Carbon::create(2024, 9, 13) : Carbon::create(2024, 10, 7);
        
        $registrationDate = Carbon::parse($this->reg_date);

        // Check if the registration date is within the registration period
        if ($registrationDate->lt($startDate) || $registrationDate->gt($endDate)) {
            return '-';
        }

        // Calculate the phase
        $daysDifference = $startDate->diffInDays($registrationDate);
        $phase = intdiv($daysDifference, 2) + 1;

        return $phase;
    }

    /**
     * The documents and financial status for student course registration.
     */
    public function getRegistrationBlocksAttribute()
    {
        $blocks = [];

        // Check if the current semester payment status is available and if it's not paid
        $financeStatus = optional($this->latestSemesterPayment)->payment_status;
        if (!$financeStatus) {
            $blocks[] = [
                'message' => "Finance problem: Contact the finance office.",
                'status' => "finance problem"
            ];
        }

        // Check if all required documents are available
        if (!$this->document_status) {
            $blocks[] = [
                'message' => "Document problem: Contact the registrar's office.",
                'status' => "document problem"
            ];
        }

        return $blocks;
    }

    /**
     * Determine if the student can register.
     */
    public function getCanRegisterAttribute()
    {
        return empty($this->registrationBlocks);
    }

    /**
     * Check the document status for the student.
     */
    public function getDocumentStatusAttribute()
    {
        return $this->documents->where('is_required', true)->where('is_available', false)->isEmpty();
    }


    /**
     * Retrieve the courses associated with the curriculum for the student's registration year.
     * This method returns the courses included in the curriculum that matches the student's registration year.
     * 
     * @return \Illuminate\Database\Eloquent\Collection|null The courses associated with the curriculum, or null if no matching curriculum is found.
     */
    public function getCurriculumCoursesAttribute()
    {
        $studentCurriculum = $this->studyProgram?->curriculums()
            ->where('start_year', '<=', $this->reg_date->year)
            ->orderBy('start_year', 'desc')
            ->first(); 

        return $studentCurriculum->courses;
    }

    
    /**
     * Calculate the total number of semesters attended by the student.
     * This method computes the sum of semesters from the courses taken by the student.
     * 
     * @return int|null The total semester count, or null if no data is available.
     */
    public function getSemesterCountAttribute()
    {
        $courseDefinitionVersionSemesters = $this->curriculum?->courses
            ->mapWithKeys(fn($c) => [$c->id => $c->pivot->semester]);

        // dd($courseDefinitionVersionSemesters);
            
        $allAttendedSemesters = $this->courses->map(function($c) use ($courseDefinitionVersionSemesters) {
            $courseId = $c->version_id;
            return $courseDefinitionVersionSemesters[$courseId] ?? 0; // TODO: watch this carefully
        });


        return $allAttendedSemesters->max();
    }

    /**
     * Calculate the current academic class of the student based on academic years attended.
     * Each academic year consists of 2 semesters. This method rounds the result up.
     * 
     * @return int The current academic class of the student, or 0 if the student is graduated or terminated.
     */
    public function getCurrentClassAttribute()
    {
        if ($this->status === 'graduated' || $this->status === 'terminated'){
            return 0;
        }

        $classMap = [
            'e.pashaj25@wbu.edu.al' => 1,
            'f.agalliu25@wbu.edu.al' => 3,
            'a.lisaj25@wbu.edu.al' => 2,
            'b.bayar25@wbu.edu.al' => 3,
            'e.bejleri25@wbu.edu.al' => 2,
            'g.kaba25@wbu.edu.al' => 2,
            'a.mlloja25@wbu.edu.al' => 2,
            'a.hasanaj25@wbu.edu.al' => 1,
            'd.kaceli25@wbu.edu.al' => 3,
            'j.osmani25@wbu.edu.al' => 3,
            'f.idrizi25@wbu.edu.al' => 3,
            'g.ndregjoni25@wbu.edu.al' => 3,
            'k.cota25@wbu.edu.al' => 2,
            'j.lisha25@wbu.edu.al' => 2,
            'g.duzha25@wbu.edu.al' => 3,
            'a.cekani25@wbu.edu.al' => 3,
            'a.gjona25@wbu.edu.al' => 3,
            'a.shehi25@wbu.edu.al' => 3,
            'k.cekrezi25@wbu.edu.al' => 3,
            'b.dulla25@wbu.edu.al' => 3,
            'g.neli25@wbu.edu.al' => 2,
            'a.doci25@wbu.edu.al' => 3,
            'e.todori25@wbu.edu.al' => 3,
            'i.mema25@wbu.edu.al' => 3,
            'i.shema25@wbu.edu.al' => 1,
            'k.fype25@wbu.edu.al' => 3,
            'e.lilo25@wbu.edu.al' => 3,
            'm.mbjeshova25@wbu.edu.al' => 3,
            'a.qefalia25@wbu.edu.al' => 2,
            's.veliu24@wbu.edu.al' => 1,

            'k.bajraktari23@wbu.edu.al' => 2,
            'm.bulku23@wbu.edu.al' => 2,
            'f.hoxha24@wbu.edu.al' => 3,
            'h.picari22@wbu.edu.al' => 3,


            // updated on 21 Dec 2025

            "a.dauti24@wbu.edu.al" => 1,
            "a.bele24@wbu.edu.al" => 1,
            "k.doci24@wbu.edu.al" => 1,
            "k.durbaku24@wbu.edu.al" => 1,
            "l.kermezi24@wbu.edu.al" => 1,
            "s.zela23@wbu.edu.al" => 2,
            "b.karakaya23@wbu.edu.al" => 2,
            "b.bani24@wbu.edu.al" => 1,
            "s.lami24@wbu.edu.al" => 1,
            "n.andrea22@wbu.edu.al" => 3,
            "p.cela24@wbu.edu.al" => 1,
            "e.tota24@wbu.edu.al" => 1,
            "q.braushi24@wbu.edu.al" => 1,
            "m.inci23@wbu.edu.al" => 1,
            "s.avarachan24@wbu.edu.al" => 1,
            "a.peeter24@wbu.edu.al" => 1,
            "j.santy24@wbu.edu.al" => 1,
            "m.bulku23@wbu.edu.al" => 2,
            "k.bajraktari23@wbu.edu.al" => 2,
            "e.duka22@wbu.edu.al" => 3,
            "e.shabani24@wbu.edu.al" => 1,
            "xh.konomi24@wbu.edu.al" => 1,
            "j.vataj24@wbu.edu.al" => 1,
            "b.zisi24@wbu.edu.al" => 1,
            "r.bucpapaj24@wbu.edu.al" => 1,
            "k.rreceku24@wbu.edu.al" => 1,
            "u.luzo22@wbu.edu.al" => 3,
            "d.kajo22@wbu.edu.al" => 3,
            "n.manakkodan24@wbu.edu.al" => 1,
            "sh.qylafku24@wbu.edu.al" => 1,
            "l.kapedani24@wbu.edu.al" => 1,
            "k.papa22@wbu.edu.al" => 2,
            "s.stroka22@wbu.edu.al" => 2,
            "l.shehu22@wbu.edu.al" => 2,
            "g.greva22@wbu.edu.al" => 1,
            "e.shehu23@wbu.edu.al" => 2,
            "e.hoxhaj23@wbu.edu.al" => 2,
            "xh.asllanaj23@wbu.edu.al" => 2,
            "i.hysaj23@wbu.edu.al" => 2,
            "e.bica23@wbu.edu.al" => 2,
            "j.cujaj22@wbu.edu.al" => 2,
            "b.sherri23@wbu.edu.al" => 2,

            // Updated on Feb 25 2026

            'a.tusha24@wbu.edu.al' => 3,

        ];

        if(isset($classMap[$this->email])){
            return $classMap[$this->email];
        }

        //$semesters = $this->semesterCount;
        $semesters = 0;

        if(strpos($this->email, '22') !== false){
                $semesters = 6;
        }
        elseif(strpos($this->email, '23') !== false){
                $semesters = 4;
        }
        elseif(strpos($this->email, '24') !== false || $this->email == 'g.xhabafti@wbu.edu.al'){
                $semesters = 2;
        }
        elseif(strpos($this->email, '25') !== false){
                $semesters = 0;
        }

        $class = (int) ceil($semesters / 2) + 1;


        $transcript = (new \App\Services\WBU\TranscriptManager)->getTranscript($this);

        $transcriptTotals = $transcript->getTranscriptTotals();
        $ectsCompleted = $transcriptTotals['overall_ects_comp'];

        // $class = (int) ceil($ectsCompleted / 60);

        // print($class . "\n");
        if(str_contains($this->studyProgram->name, "Integ")){
            // TODO: fix this
            $average = $transcriptTotals['total_overten_average'];
            // print($average . "\n");
            if($average < 6 && $semesters > 0){
                $class = $class - 1;
            }
        }

        return max($class, 1);
    }



    public function getIsNewAttribute(){
        return $this->semester_count < 2;
    }

    /**
     * Determine if the person is a bachelor student.
     *
     * @return bool
     */
    public function getIsBachelorAttribute()
    {
        return $this->studyProgram->type === "bachelor";
    }

    public function getProgramLangsAttribute()
    {
        //returns the closest start year of program lang to the student's registration year
        $programLanguage = \App\Models\StudyProgramLanguage::select('start_year')
            ->where('study_program_id', $this->study_program_id)
            ->where('start_year', '<=', $this->reg_date->year)
            ->orderBy('start_year', 'desc')->first();
            
        //returns language id's related to the start year above
        $studentProgramLangIds = \App\Models\StudyProgramLanguage::where('start_year', $programLanguage->start_year)
            ->where('study_program_id', $this->study_program_id)->pluck('language_id');

        return Language::whereIn('id', $studentProgramLangIds)->get();
    }

    public function getProgramLanguagesAttribute()
    {
        $curriculaStartYear = $this->curriculum->start_year;
        return $this->studyProgram->languages()->wherePivot('start_year', '<=', $curriculaStartYear)->get();
    }

    public function getProgramLanguageAttribute()
    {
        $curriculaStartYear = $this->curriculum->start_year;
        return $this->studyProgram
            ->languages()
            ->wherePivot('start_year', '<=', $curriculaStartYear)
            ->orderBy('start_year', 'desc')
            ->first();
    }



    // public function getAdvisorAttribute()
    // {
    //     return StudentAdvisor::with('personnel')->where('student_id', $this->id)->first();
    // }

    // public function getScholarshipAmountAttribute()
    // {
    //     return ($this->scholarship_percent / 100) * $this->studyProgram->fee?->fee;
    // }

    // public function getAmountToBePaidAttribute()
    // {
    //     return $this->studyProgram->fee->fee - $this->scholarship_amount;
    // }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function previousEducation(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentPreviousEducation::class);
    }

    public function highSchool()
    {
        return $this->hasOne(StudentPreviousEducation::class)
            ->where('education_type', 'high school');
    }

    public function previousUniversity()
    {
        // TODO: User whereNot after inverters are removed
        // ->whereNot('education_type', 'high school');
        return $this->hasOne(StudentPreviousEducation::class)
            ->where('education_type', '<>', 'high school');
    }

    public function languageInfo(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentLanguageInfo::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    /**
     * The courses that belong to the student.
     */
    public function documentTypes()
    {
        return $this->hasManyThrough(StudentDocumentType::class, StudentDocument::class, 'student_id', 'id', 'id', 'document_type_id');
    }

    public function studyProgram(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'person');
    }

    public function courseRegistrations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentCourseRegistration::class);
    }

    public function semesterCourseRegistration(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentCourseRegistration::class)->where('semester_id', app('currentSemester')->id)->latest('id');
    }

    public function latestSemesterCourseRegistration(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentCourseRegistration::class)->where('semester_id', app('latestSemester')->id)->latest('id');
    }

    public function courseRegistrationForSemester(Semester $semester): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentCourseRegistration::class)
                    ->where('semester_id', $semester->id)
                    ->latest('id');
    }

    public function normalGrades(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentFinalGrade::class);
    }


    public function getHasCourseRegistrationPeriodAttribute()
    {
        if ($this->status != 'ongoing') {
            return false;
        }

        $currentSemesterId = app('currentSemester')->id;
        $studyProgramType = $this->studyProgram->type;
        
        $registrationPeriod = SemesterCourseRegistration::query()
            ->where('semester_id', $currentSemesterId)
            ->where('study_program_type', $studyProgramType)
            ->where('user_type', 'App\Models\Student')
            ->where('type', 'registration')
            ->orderBy('id', 'desc')
            ->first(); 

        if ($registrationPeriod) {
            return $registrationPeriod->start_date <= now() && now() <= $registrationPeriod->end_date;
        }

        return false;
    }

    public function getHasAddAndDropPeriodAttribute()
    {
        if ($this->status != 'ongoing') {
            return false;
        }
        
        $currentSemesterId = app('currentSemester')->id;
        $studyProgramType = $this->studyProgram->type;
        
        $addAndDropPeriod = SemesterCourseRegistration::query()
            ->where('semester_id', $currentSemesterId)
            ->where('study_program_type', $studyProgramType)
            ->where('user_type', 'App\Models\Student')
            ->where('type', 'add_drop')
            ->orderBy('id', 'desc')
            ->first(); 

        if ($addAndDropPeriod) {
            return $addAndDropPeriod->start_date <= now() && now() <= $addAndDropPeriod->end_date;
        }

        return false;
    }


    public function getHasRegisterSemesterCoursesAttribute()
    {
        $semesterCourseRegistration = $this->semesterCourseRegistration;
    
        if (!$semesterCourseRegistration) {
            return false;
        }
    
        $isCourseRegistrationApproved = $semesterCourseRegistration->course_reg_status === 'approved' 
                                        && $semesterCourseRegistration->course_reg_updated_by === 'advisor';
    
        $isAddDropApproved = $semesterCourseRegistration->add_drop_status === 'approved' 
                             && $semesterCourseRegistration->add_drop_updated_by === 'advisor';
    
        return $isCourseRegistrationApproved || $isAddDropApproved;
    }

    public function getHasRegisterLatestSemesterCoursesAttribute()
    {
        $semesterCourseRegistration = $this->latestSemesterCourseRegistration;
    
        if (!$semesterCourseRegistration) {
            return false;
        }
    
        $isCourseRegistrationApproved = $semesterCourseRegistration->course_reg_status === 'approved' 
                                        && $semesterCourseRegistration->course_reg_updated_by === 'advisor';
    
        $isAddDropApproved = $semesterCourseRegistration->add_drop_status === 'approved' 
                             && $semesterCourseRegistration->add_drop_updated_by === 'advisor';
    
        return $isCourseRegistrationApproved || $isAddDropApproved;
    }

    public function hasRegisteredCoursesForSemester(Semester $semester)
    {
        $semesterCourseRegistration = $this->courseRegistrations()->where('semester_id', $semester->id)
            ->orderBY('created_at', 'desc')
            ->orderBy('updated_at', 'desc')
            ->first();

        
        // if($this->id == 826){
        // if($this->id == 324){
        //     $semesterCourseRegistration = $this->courseRegistrations()->where('semester_id', $semester->id)
        //         ->orderBY('created_at', 'desc')
        //         ->orderBy('updated_at', 'desc')
        //         ->get();
        //     dd($semesterCourseRegistration);
        // }
    
        if (!$semesterCourseRegistration) {
            return false;
        }
    
        $isCourseRegistrationApproved = $semesterCourseRegistration->course_reg_status === 'approved' 
                                        && $semesterCourseRegistration->course_reg_updated_by === 'advisor';
    
        $isAddDropApproved = $semesterCourseRegistration->add_drop_status === 'approved' 
                             && $semesterCourseRegistration->add_drop_updated_by === 'advisor';
    
        // if($this->id == 324){
        //     dd(  $isCourseRegistrationApproved || $isAddDropApproved);
        // }

        return $isCourseRegistrationApproved || $isAddDropApproved;
    }

    public function getIsWaitingForAdvisorApprovalAttribute()
    {
        $semesterCourseRegistration = $this->latestSemesterCourseRegistration;
        
        if (!$semesterCourseRegistration) {
            return false;
        }

        $isWaiting = ($semesterCourseRegistration->course_reg_status === 'waiting' && $semesterCourseRegistration->course_reg_updated_by === 'student') ||
                    ($semesterCourseRegistration->add_drop_status === 'waiting' && $semesterCourseRegistration->add_drop_updated_by === 'student');

        return $isWaiting;
    }

    public function getIsWaitingOnAddAndDropAttribute()
    {
        $semesterCourseRegistration = $this->latestSemesterCourseRegistration;
        
        if (!$semesterCourseRegistration) {
            return false;
        }

        $isWaiting = ($semesterCourseRegistration->add_drop_status === 'waiting' && $semesterCourseRegistration->add_drop_updated_by === 'student');

        return $isWaiting;
    }

    public function getIsRejectedByAdvisorAttribute()
    {
        $semesterCourseRegistration = $this->latestSemesterCourseRegistration;
        
        if (!$semesterCourseRegistration) {
            return false;
        }

        $isRejected = ($semesterCourseRegistration->course_reg_status === 'rejected' && $semesterCourseRegistration->course_reg_updated_by === 'advisor') ||
                    ($semesterCourseRegistration->add_drop_status === 'rejected' && $semesterCourseRegistration->add_drop_updated_by === 'advisor');

        return $isRejected;
    }

    


    public function getFinalGradesAttribute() {
        $grades = $this->normalGrades->load('course.version');

        // if($this->isTransferred)
        if(true)
        {
            $transferGrades = $this->transferGrades
                ->load('course.version')
                ->transform(function($g){
                    $g->setAttribute('transfer', true);
                    return $g;
                });

            $grades = collect($grades)->merge($transferGrades);
        }
        
        return $grades;
    }

    public function getAlbanianMaritalStatusAttribute() {
        if ($this->gender) {
            return $this->marital_status ? "I Martuar" : "Beqar";
        } else {
            return $this->marital_status ? "E Martuar" : "Beqare";
        }
    }

    public function getTranslatedMaritalStatusAttribute() {
        if (app()->getLocale() == 'en') {
            return $this->marital_status ? 'Married' : 'Single';
        }
        return  $this->albanian_marital_status;
    }

    public function getTranslatedBirthplaceZoneAttribute() {
        if ($this->reg_date->year > 2023) {
            return $this->birthplace_zone ? 'Qytet' : 'Fshat';
        }
        return $this->birthplace_district;
    }

    public function getTranslatedAddressZoneAttribute() {
        if (app()->getLocale() == 'en') {
            return $this->address_zone ? 'City' : 'Village';
        }
        return $this->address_zone ? 'Qytet' : 'Fshat';
    }

    public function getTranslatedDocumentTypeAttribute() {
        if (app()->getLocale() == 'en') {
            return $this->id_document_type == 'id' ? 'Id card' : 'Passport';
        }
        return $this->id_document_type == 'id' ? 'Kartë identiteti' : 'Pasaportë';
    }

    public function transferGrades()
    {
        return $this->hasManyThrough(StudentTransferCourse::class, StudentTransfer::class, 'student_id', 'transfer_id', 'id', 'id')->where('course_id', '>', 0);
    }

    public function coursesWithFinalGrades(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'student_final_grades', 'student_id', 'course_id')->withPivot('course_type', 'grade_point', 'grade_letter', 'grade_over_four', 'grade_type', 'is_na');
    }

    public function finalGrades(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentFinalGrade::class);
    }

    public function getCurriculumAttribute()
    {
        return $this->studyProgram->curriculums()
            ->where('start_year', '<=', $this->reg_date->year)
            ->orderBy('start_year', 'desc')
            ->first();
    }

    public function generateAttendancePercent($course)
    {
        $semester = $course->semester;

        // if(!\Gate::check('student')) {
        return $this->getWbuAttendancePercent($course, 'lecture_and_seminar');
            // dd($this->semesterCourses->where('id', $course->id)->first()->laravel_through_key);
            // dd(\App\Models\StudentCourse::find($this->semesterCourses->where('id', $course->id)->first()->id)->laravel_through_key);
        // }
        // if(->where('course.id', $course->id)->first() !== null) {
        //     dd($course);
        // }
        
        $courseRegDate = $this->courseRegistrationForSemester($semester)->first()->created_at;

        $weekCount = $semester->weeks()->where('type', $course->version->level)->where('end_date', '>=', $courseRegDate)->count();

        $maxPossibleAttendance = ($course->lecture_hour_per_week + $course->seminar_hour_per_week + $course->lab_hour_per_week + $course->practice_hour_per_week) * $weekCount;

        if ($maxPossibleAttendance == 0) {
            return number_format(100.00, 2);
        }
        
        $attendances = \DB::table('course_attendances')->where('student_id', $this->id)->where('course_id', $course->id)->whereNull('deleted_at')->get();

        $currentStudentAttendance = 0;
        foreach ($attendances as $attendance) {
            $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours + $attendance->lab_hours;
        }
    
        $attendancePercent = number_format(($currentStudentAttendance / $maxPossibleAttendance) * 100, 2);

        return $attendancePercent;
    }

    public function hasSufficientAttendance($course)
    {
        $attendance = $this->getAttendancePercent($course);
        $attendance = (float) str_replace('[R-ex] ', '', $attendance);

        if($this->studyProgram->qualificationLevel === 'Integrated Second Cycle' || $this->studyProgram->type === 'master') {
            return $attendance >= 80;
        }
        else { // bachelor
            return $attendance >= 75;
        }

        // if ($course->version->level === 'bachelor') {
        //     return $this->getAttendancePercent($course) >= config('app.attendance_required_percent_bachelor');
        // }
        // return $this->getAttendancePercent($course) >= config('app.attendance_required_percent_master');
    }

    public function getFinalGrades($course) {
        $student = $this;
        return $this->courses
            ->groupBy('version_id')
            ->get($course->version_id) 
            ->map(  function($c) use ($student) {
                return StudentFinalGrade::where(['student_id' => $student->id, 'course_id' => $c->id])->get(); 
            })
            ->flatten()
            ->sortByDesc('course_id');
    }

    public function getWbuAttendancePercent($course, $type) {

        $semester = $course->semester;

        if($this->courseRegistrationForSemester($semester)->first() === null) {
            return 0;
            throw new \Exception("Course registration not found for semester " . $semester->id . " student ". $this->id . " course " . $course->id);
        }
        $courseRegDate = $this->courseRegistrationForSemester($semester)->first()->created_at;
        $weekIds = CourseAttendance::where('course_id', $course->id)->get()->pluck('week_id')->unique();

        // dd($weekIds);
        $courseRegistration = \DB::table('student_courses')
            ->where('student_id', $this->id)
            ->where('course_id', $course->id)
            ->where('semester_id', $semester->id)
            ->whereNull('deleted_at')
            ->first();

        if($courseRegistration?->repeat_type === 'repeat-exempt') return '[R-ex] ' . 100 ;

        $currentStudentAttendance = 0;

        // filter only weeks with at least one attendance record
       $positiveWeekAttendances = \DB::table('course_attendances')
            ->select(
                'week_id',
                \DB::raw('SUM(lecture_hours) as lecture_hours'),
                \DB::raw('SUM(seminar_hours) as seminar_hours'),
                \DB::raw('SUM(lab_hours) as lab_hours'),
                \DB::raw('SUM(practice_hours) as practice_hours')
            )
            ->where('course_id', $course->id)
            ->whereIn('week_id', $weekIds)
            ->where(function($query){
                $query->where('lecture_hours', '>', 0)
                    ->orWhere('seminar_hours', '>', 0)
                    ->orWhere('lab_hours', '>', 0)
                    ->orWhere('practice_hours', '>', 0);
            })
            ->whereNull('deleted_at')
            ->groupBy('week_id')
            ->get();

        $attendances = \DB::table('course_attendances')
            ->where('student_id', $this->id)
            ->where('course_id', $course->id)
            ->whereIn('week_id', $weekIds)
            ->whereNull('deleted_at')->get();

        $weekCount = $semester->weeks()->where('type', $course->version->level)
            ->where('end_date', '>', $courseRegDate)
            ->whereIn('id', $weekIds)
            ->count();

        $totalWeekCount = $semester->weeks()->where('type', $course->version->level)
            ->count();

        $maxCourseAttendance = ($course->lecture_hour_per_week + $course->seminar_hour_per_week + $course->lab_hour_per_week + $course->practice_hour_per_week) * $totalWeekCount;
        // $maxCourseAttendance = ceil($maxCourseAttendance);
        
        $maxPossibleAttendance = ($course->lecture_hour_per_week + $course->seminar_hour_per_week + $course->lab_hour_per_week + $course->practice_hour_per_week) * $weekCount;
        // $maxPossibleAttendance = floor($maxPossibleAttendance);

        

        // if(isset($_GET['rigest']) && $this->email == 'a.aliaj24@wbu.edu.al') {
        //     dd([
        //         'maxCourseAttendance' => $maxCourseAttendance,
        //         'maxPossibleAttendance' => $maxPossibleAttendance,
        //         'level' => $course->version->level,
        //         'weekCount' => $weekCount,
        //         'weekIds' => $weekIds,
        //         // 'courseRegDate' => $courseRegDate,
        //     ]);
        // }


        if ($maxPossibleAttendance == 0 || $maxCourseAttendance == 0) {
            return number_format(100.00, 2);
        }

        foreach ($attendances as $attendance) {
            $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours + $attendance->lab_hours + $attendance->practice_hours;
        }

        $absencesSoFar = $maxPossibleAttendance - $currentStudentAttendance;
        if($absencesSoFar < 0) $absencesSoFar = 0;

        if(isset($_GET['rigest']) && $this->email === 'a.aliaj24@wbu.edu.al') {
            dd([
                'studentId' => $this->id,
                'regDate' => $courseRegistration,
                'attendances' => $attendances,
                'level' => $course->version->level, 
                'weekCount' => $weekCount, 
                'totalWeekCount' => $totalWeekCount, 
                'maxCourseAttendance' => $maxCourseAttendance, 
                'maxPossibleAttendance' => $maxPossibleAttendance,
                'currentStudentAttendance' => $currentStudentAttendance,
                'absencesSoFar' => $absencesSoFar,
            ]);
        }
        
        // if($this->email == 'k.mesiti25@wbu.edu.al'){
        //     dd([
        //         'studentId' => $this->id,
        //         'maxPossibleAttendance' => $maxPossibleAttendance,
        //         'maxCourseAttendance' => $maxCourseAttendance,
        //         'weekCount' => $weekCount,
        //         'totalWeekCount' => $totalWeekCount,
        //         // 'attendances' => $attendances,
        //         'currentStudentAttendance' => $currentStudentAttendance,
        //         'absencesSoFar' => $absencesSoFar,
        //     ]);
        // }


        // return number_format(100 - (($absencesSoFar / ($maxPossibleAttendance + 8)) * 100), 2);
        return number_format(100 - (($absencesSoFar / $maxCourseAttendance) * 100), 2);
        
        // if($type === 'lecture_and_seminar') {
        //     $maxPossibleAttendance = ($course->lecture_hour_per_week + $course->seminar_hour_per_week) * $weekCount;

        //     foreach ($attendances as $attendance) {
        //         $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours;
        //     }
        // }
        // else if($type === 'lab_and_practice') {
        //     $maxPossibleAttendance = ($course->lab_hour_per_week + $course->practice_hour_per_week) * $weekCount;

        //     foreach ($attendances as $attendance) {
        //         $currentStudentAttendance += $attendance->lab_hours + $attendance->practice_hours;
        //     }
        // }
        // else {
        //     return 'Invalid attendance type';
        // }


        
        $attendancePercent = number_format(($currentStudentAttendance / $maxPossibleAttendance) * 100, 2);

        return $attendancePercent;

    }

    public function generate_email($year_orig, $count = 1)
    {
        $first_name = \Str::of($this->first_name)->squish();
        $last_name = \Str::of($this->last_name)->squish();
        $year = \Str::of($year_orig)->substr(-2);

        $first_name = preg_replace("/[^[:alpha:][:space:]]/ui", '', $first_name);
        $last_name = preg_replace("/[^[:alpha:][:space:]]/ui", '', $last_name);

        $first_name = \Str::of($first_name)
            ->ascii()
            ->lower()
            ->explode(' ')
            ->first();

        $last_name = \Str::of($last_name)
            ->ascii()
            ->lower()
            ->explode(' ')
            ->last();

        $doubleLetters = ['dh', 'gj', 'll', 'nj', 'rr', 'sh', 'th', 'xh', 'zh'];

        $first_name = str_replace($doubleLetters, array_keys($doubleLetters), $first_name);
        $first_name_short = \Str::of($first_name)->substr(0, $count);

        $email = str_replace(array_keys($doubleLetters), $doubleLetters, $first_name_short) . '.' . $last_name . $year . '@wbu.edu.al';

        $emailExists = Student::where('email', $email)->count() > 0;

        if ($emailExists) {
            if ($first_name_short == $first_name) {
                throw new \Error('Could not generate a unique email for student');
            }

            return $this->generate_email($year_orig, $count + 1);
        }

        return $email;
    }

    public function getAverage()
    {
        $average = \DB::table('scholarship_averages')
            ->whereNull('deleted_at')
            ->where('student_id', $this->id)
            ->first();

        if ($average) {
            return $average->average;
        }

        return null;
    }

    public function generate_number($count = 1)
    {

        $faculty_id = $this->studyProgram->department->faculty->id;

        $total = Department::where('id', $this->studyProgram->department->id)
            ->with(['studyPrograms.students' => fn ($query) => $query->whereYear('reg_date', $this->reg_date->year)])
            ->get()
            ->pluck('studyPrograms')
            ->flatten()
            ->pluck('students')
            ->where('id', '<>', $this->id)
            ->flatten()
            ->count();

        $master_map = ['science' => 1, 'professional' => 2];
        $m_type = $this->master_type == null ? 0 : $master_map[$this->master_type];

        $student_number = $this->reg_date->format('y') . $faculty_id . '0' . $this->studyProgram->department->id . $m_type . Str::padLeft(($total + $count), 3, "0");

        if (Student::where('number', $student_number)->exists()) {
            return $this->generate_number($count + 1);
        }

        return $student_number;
    }

    public function addGoogleUser()
    {
        $service = new \Google\Service\Directory((new GoogleService)->client);
        $user = new \Google\Service\Directory\User;

        $user->setGender(strtolower(Student::$gender[$this->gender]));

        $userName = new \Google\Service\Directory\UserName;
        $userName->setGivenName($this->first_name);
        $userName->setFamilyName($this->last_name);
        $user->setName($userName);

        $user->setPrimaryEmail($this->email);
        $user->setPassword($this->phone);
        $user->setChangePasswordAtNextLogin(true);

        //TODO: Add laravel jobs Queueable to create user

        $service->users->insert($user);
    }

    public function examCode()
    {
        $currentSemesterId = app('currentSemester')->id;
        $currentSemesterId = 15;
        return $this->hasOne(StudentExamCode::class)->where('semester_id', $currentSemesterId);
    }
    
    public function addUserToOngoingGoogleGroup()
    {
        $service = new \Google\Service\Directory((new GoogleService)->client);
        $member = new \Google\Service\Directory\Member([
            'email' => $this->email,
            'kind' => 'admin#directory#member',
            'role' => 'MEMBER',
            'type' => 'USER'
        ]);

        if ($this->studyProgram->type == 'bachelor') {
            $service->members->insert('ongoing-bachelor@wbu.edu.al', $member);
        } else if ($this->studyProgram->type == 'master') {
            $service->members->insert('ongoing-master@wbu.edu.al', $member);
        }
    }

    public function removeUserFromOngoingGoogleGroup()
    {
        $service = new \Google\Service\Directory((new GoogleService)->client);

        try {
            if ($this->studyProgram->type == 'bachelor') {
                $service->members->delete('ongoing-bachelor@wbu.edu.al', $this->email);
            } else if ($this->studyProgram->type == 'master') {
                $service->members->delete('ongoing-master@wbu.edu.al', $this->email);
            }
            return true;
        } catch (\Google\Service\Exception $e) {
            if ($e->getCode() == 404) {
                // Member not found, continue without error
                return true;
            }
            // Log other exceptions if needed
            \Log::error($e->getMessage());
            app('sentry')->captureException($e);
            return false;
        }
    }




    public function isFieldRequired($field)
    {
        $rules = (new StudentPostRequest)->rules();

        $rule = $rules[$field] ?? null;
        if ($rule === null) return false;

        $rulesArray = is_array($rule) ? $rule : explode("|", $rule);
        return in_array('required', $rulesArray);
    }

    public function toSearchableArray()
    {
        return
        array_merge(
            $this->only('first_name', 'last_name', 'study_program_id', 'status', 'number'),
            ['program_type' => $this->studyProgram()->withTrashed()->first()->type],
            ['department_id' => $this->studyProgram?->department_id],
            ['reg_year' => $this->reg_date->year],
            ['current_class' => $this->currentClass],
        );
    }
}
