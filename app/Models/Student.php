<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    public static $gender = ['Male', 'Female'];

    public static $marital_status = ['Single', 'Married'];

    public static $document = ['Passport','ID Card'];

    public static $blood = ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'];

    public static $reg_reasons = ['Admission Exam', 'GPA', 'OSYM', 'SAT'];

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
        'matricullation_number',
        'reg_date',
        'reg_reason',
        'reg_score',
        'is_graduated_beder',
    ];

    protected static function booted()
    {
        static::creating(function ($student) {
            $student->email = $student->generate_email(Carbon::now()->year);
            $student->number = $student->generate_number($student->id, $student->studyProgram->department_id, $student->studyProgram->master_type);
        });
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function highSchool()
    {
        $highSchoolKey = array_search( 'high school', StudentPreviousEducation::$education_types);

        return $this->hasOne(StudentPreviousEducation::class)
            ->where('education_type', $highSchoolKey);
    }

    public function previousUniversity()
    {
        $highSchoolKey = array_search( 'high school', StudentPreviousEducation::$education_types);

        return $this->hasOne(StudentPreviousEducation::class)
            ->whereNot('education_type', $highSchoolKey);
    }

    public function languageInfo():\Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentLanguageInfo::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function studyProgram(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function user()
    {
        return $this->morphOne(User::class, 'person');
    }

    public function generate_email($year_orig, $count=1)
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

        if( $emailExists )
        {
            if( $first_name_short == $first_name )
            {
                throw new \Error('Could not generate a unique email for student');
            }

            return $this->generate_email($year_orig, $count + 1);
        }

        return $email;
    }

    public function generate_number($student_id, $department_id, $master_type)
    {

        $faculty_id = Department::all()->where('id', $department_id)->whereNull('deleted_at')->pluck('faculty_id');
        $year = Carbon::now()->year;

        $total = DB::table('students as s')
            ->join('study_programs as p', 'p.id', '=', 's.study_program_id')
            ->where('p.department_id', $department_id)
            ->where(DB::raw("to_char(s.reg_date,'YYYY')"), strval($year))
            ->where('s.id','!=', $student_id)
            ->whereNull('p.deleted_at')
            ->count(); 

        $m_type = $master_type == null ? 0 : ( $master_type == 'science' ? 1 : 2);
       
        $student_number = Carbon::now()->format('y') . $faculty_id[0] . '0' . $department_id . $m_type . str_pad(($total+1), 3, "0", STR_PAD_LEFT);

        $student_number_exists = Student::all()->where('number', $student_number)->whereNull('deleted_at');

        if (!empty($student_number_exists->toArray())){

                return $this->generate_number($student_id, $department_id, $master_type);

        } else {

                return $student_number;

        }

    }

}
