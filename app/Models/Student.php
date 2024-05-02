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
use Str;

class Student extends Model
{
    use HasFactory, SoftDeletes, HasFullName, Searchable, StringGender;

    public static $gender = ['female', 'male'];

    public static $marital_status = ['single', 'married'];

    public static $document = ['passport' => 'Passport', 'id' => 'ID Card'];

    public static $status = ['ongoing', 'terminated', 'on exchange', 'graduated'];

    public static $blood = ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    protected $fillable = [
        'first_name',
        'last_name',
        'father_name',
        'email',
        'gender',
        'photo',
        'birthdate',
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
        'personal_email',
        'phone',

        'father_phone',
        'father_profession',
        'father_current_occupation',
        'mother_phone',
        'mother_profession',
        'mother_current_occupation',
        'home_phone',

        'address',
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
        'reg_reason',
        'reg_score',
        'graduated_from_beder',

        'discount_percent',
        'scholarship_id',
        'scholarship_percent',
        'actual_fee',
        'calculated_fee',
        'status'
    ];

    protected $dates = ['reg_date', 'birthdate'];

    protected static function booted()
    {
        static::creating(function ($student) {
            $student->email = $student->generate_email(Carbon::now()->year);
            $student->number = $student->generate_number();
            if (app('env') == 'production') {
                $student->addGoogleUser();
                $student->addUserToOngoingGoogleGroup();
            }
        });

        static::created(function($student){
            $student->createUser(); 
            SendStudentGmailAccountConfirmation::dispatch($student);
            $student->calculateAndSetFees();
        });
    }

    private function calculateAndSetFees()
    {
        // Get student scholarship percentage and study program fee
        $studentScholarshipPercent = $this->scholarship_percent;
        $studentStudyProgramFee = $this->studyProgram->fee->fee ?? null;

        // Check if the study program fee exists
        if ($studentStudyProgramFee === null) {
            throw new \Exception('Study program fee does not exist.');
        }

        // Check if the student is not Albanian
        if($this->citizenship != 3)
        {
            $studentStudyProgramFee = 3000;
        }

        $studentScholarshipAmount = (($studentScholarshipPercent) / 100 ) * $studentStudyProgramFee;
        $studentCalculatedFee = $studentStudyProgramFee - $studentScholarshipAmount;

        // Calculate and set actual fee and calculated fee
        $this->update([
            'actual_fee' => $studentStudyProgramFee,
            'calculated_fee' => $studentCalculatedFee,
        ]);

        StudentFee::create([
            'student_id' => $this->id,
            'year_id' => app('currentAcademicYear')->id,
            'scholarship_percent' => $studentScholarshipPercent,
            'scholarship_amount' => $studentScholarshipAmount,
            'official_amount' => $studentStudyProgramFee,
            'total_amount' => $studentCalculatedFee,
            'remaining_amount' => $studentCalculatedFee,
        ]);
    }

    /**
     * Create a new user account for the student.
     */
    private function createUser()
    {
        $randomPassword = $this->generateRandomPassword();

        User::create([
            'email' => $this->email,
            'password' => Hash::make($randomPassword),
            'person_id' => $this->id,
            'person_type' => 'App\Models\Student',
            'last_login' => Carbon::now(),
            'notified_email' => true,
        ]);
    }

    /**
     * Generates a random password of a specified length, using a set of characters.
     *
     * @param int|null $length The length of the generated password (default: 12)
     * @return string The generated random password
     */
    private function generateRandomPassword($length = null)
    {
        $length = $length ?? 12; // Set default value if $length is not provided
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%&?';
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $password;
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

    /**
     * Course registrations payment for current semester that belong to the student.
     */
    public function currentSemesterPayment()
    {
        return $this->hasOne(StudentRegistrationPayment::class)->where('semester_id', app('currentSemester')->id);
    }

    /**
     * All surveys that belong to the student.
     */
    public function surveys()
    {
        return $this->hasMany(StudentSurvey::class);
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
     * The documents and financial status for student course registration.
     */
    public function getRegistrationBlocksAttribute()
    {
        $documentStatus = $this->documents->where('is_required', true)->where('is_available', false)->isEmpty();

        // TODO: fix this
        // $financeStatus = $this->financeStatus->status === true;

        $blocks = [];
        
        // if(!$financeStatus){
        //     $blocks[] = ["You have problem with finance.", "payment problem"];
        // }
        // if (!$documentStatus) {
        //     $blocks[] = ["You have problem with documents.", "documents problem"];
        // }

        return $blocks;
    }

    public function getCanRegisterAttribute()
    {
        return empty($this->registrationBlocks);
    }
    
    /**
     * Calculate the total number of semesters attended by the student.
     * This method computes the sum of semesters from the courses taken by the student.
     * 
     * @return int|null The total semester count, or null if no data is available.
     */
    public function getSemesterCountAttribute()
    {
        $courseDefinitionVersionSemesters = $this->studyProgram->curricula->courses
            ->mapWithKeys(fn($c) => [$c->id => $c->pivot->semester]);
            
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

        $semesters = $this->semesterCount;

        $class = (int) ceil($semesters / 2);

        return $class;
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


    // public function getAdvisorAttribute()
    // {
    //     return StudentAdvisor::with('personnel')->where('student_id', $this->id)->first();
    // }

    public function getScholarshipAmountAttribute()
    {
        return ($this->scholarship_percent / 100) * $this->studyProgram->fee->fee;
    }

    public function getAmountToBePaidAttribute()
    {
        return $this->studyProgram->fee->fee - $this->scholarship_amount;
    }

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
        return $this->hasOne(StudentCourseRegistration::class)->where('semester_id', app('currentSemester')->id);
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
        $currentSemester = app('currentSemester'); 

        $courseRegDate = $this->semesterCourseRegistration->created_at;

        $weekCount = $currentSemester->weeks()->where('type', $course->version->level)->where('start_date', '>', $courseRegDate)->count();

        $maxPossibleAttendance = ($course->lecture_hour_per_week + $course->seminar_hour_per_week + $course->lab_hour_per_week) * $weekCount;

        $attendances = \DB::table('course_attendances') ->where('student_id', $this->id)->where('course_id', $course->id)->get();

        $currentStudentAttendance = 0;
        foreach ($attendances as $attendance) {
            $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours + $attendance->lab_hours;
        }
     
        $attendancePercent = number_format(($currentStudentAttendance / $maxPossibleAttendance) * 100, 2);

        return $attendancePercent;
    }

    public function hasSufficientAttendance($course)
    {
        if ($course->version->level === 'bachelor') {
            return $this->getAttendancePercent($course) >= config('app.attendance_required_percent_bachelor');
        }
        return $this->getAttendancePercent($course) >= config('app.attendance_required_percent_master');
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

        $email = str_replace(array_keys($doubleLetters), $doubleLetters, $first_name_short) . $last_name . $year . '@beder.edu.al';

        $emailExists = Student::where('email', $email)->count() > 0;

        if ($emailExists) {
            if ($first_name_short == $first_name) {
                throw new \Error('Could not generate a unique email for student');
            }

            return $this->generate_email($year_orig, $count + 1);
        }

        return $email;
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
            $service->members->insert('ongoing-bachelor@beder.edu.al', $member);
        } else if ($this->studyProgram->type == 'master') {
            $service->members->insert('ongoing-master@beder.edu.al', $member);
        }
    }

    public function removeUserFromOngoingGoogleGroup()
    {
        $service = new \Google\Service\Directory((new GoogleService)->client);

        try {
            if ($this->studyProgram->type == 'bachelor') {
                $service->members->delete('ongoing-bachelor@beder.edu.al', $this->email);
            } else if ($this->studyProgram->type == 'master') {
                $service->members->delete('ongoing-master@beder.edu.al', $this->email);
            }
            return true;
        } catch (\Exception $e) {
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
            $this->only('first_name', 'last_name', 'study_program_id', 'status'),
            ['program_type' => $this->studyProgram->type],
            ['reg_year' => $this->reg_date->year],
            ['current_class' => $this->current_class],
        );
    }
}
