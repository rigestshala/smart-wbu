<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Laravel\Scout\Searchable;

class Course extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    public $fillable = [
        'semester_id',
        'department_id',
        'code',
        'name',
        'type',
        'semester_order',
        'lecture_hour_per_week',
        'seminar_hour_per_week',
        'lab_hour_per_week',
        'credit',
        'ects',
        'midterm_count',
        'quiz_count',
        'project_count',
        'term_project_count',
        'lab_count',
        'attendance_count',
        'attendance_percent',
        'midterm_percent',
        'quiz_percent',
        'project_percent',
        'term_project_percent',
        'lab_percent',
        'final_percent',
        'off_classroom_study_count',
        'off_classroom_study_hour',
        'assignment_count',
        'assignment_hour',
        'midterm_hour',
        'final_hour',
        'other_count',
        'other_hour',
        'classroom_hours',
        'name_en',
        'old_id',
        'grades_finalized',
        'is_sealed',
        'ref_id',
        'version_id',
        'is_locked',
        'section_order',
        'comment',
    ];

    protected function getTranslatedNameAttribute() : string
    {
        $locale = App::getLocale();
        return $this->attributes[$locale == 'en' ? 'name_en' : 'name'];
    }

    protected function getTranslatedSyllabusAttribute()
    {
        $locale = App::getLocale();
        return $locale == 'en' ? $this->syllabusEn : $this->syllabusAlb;
    }

    public function getTranslatedLevelAttribute()
    {
        $locale = 'sq';
        $programTypes = config('study_programs');
        $translations = config('study_programs.translations');

        $courseProgramIds = $this->students->pluck('study_program_id')->unique();

        if ($courseProgramIds->isEmpty()) {
            return $this->version->level;
        }

        foreach ($programTypes as $type => $programIds) {
            if ($courseProgramIds->intersect($programIds)->isNotEmpty()) {
                return $translations[$locale][$type] ?? $type;
            }
        }

        return $this->version->level;
    }


    public function semester(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function version(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CourseDefinitionVersion::class, 'version_id');
    }


    public function finalGradeData(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(FinalGradeData::class);
    }

    public function finalGrade(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentFinalGrade::class);
    }

    public function surveyOverallStatistics(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CourseSurveyStatistics::class);
    }

    /**
     * The personnel that belong to the course.
     */

    // public function languages(){
    //     // set_time_limit(1000);
    //     return $this->hasMany(CourseLanguage::class);
    // }
    public function languages(){
        // set_time_limit(1000);
        return $this->hasManyThrough(Language::class, CourseLanguage::class, 'course_id', 'id', 'id', 'language_id');
    }

    public function personnel()
    {
        return $this->hasManyThrough(Personnel::class, PersonnelCourse::class, 'course_id', 'id', 'id', 'personnel_id');
    }

    public function sessions()
    {
        return $this->hasManyThrough(ExamSession::class, CourseExamSession::class, 'course_id', 'id', 'id', 'exam_session_id');
    }

    public function lecturer()
    {
        return $this->hasOneThrough(Personnel::class, PersonnelCourse::class, 'course_id', 'id', 'id', 'personnel_id')
            ->where('role_type', 'lecturer');
    }

    public function assistant()
    {
        return $this->hasOneThrough(Personnel::class, PersonnelCourse::class, 'course_id', 'id', 'id', 'personnel_id')
            ->where('role_type', 'assistant');

    }

    public function exams(): \Illuminate\Database\Eloquent\Relations\hasMany
    {
        return $this->hasMany(CourseExam::class);
    }

    public function getStartYearAttribute()
    {
        return $this->version?->start_year;
    }

    public function syllabuses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Syllabus::class);
    }
    public function syllabusAlb(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Syllabus::class)->where('lang_id', 1);
    }
    public function syllabusEn(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Syllabus::class)->where('lang_id', 2);
    }

    // public function getSyllabusEnAttribute()
    // {
    //     if(false)
    //     {
    //         $syllabusEn =  $this->syllabusEn()->first();
    //         $desc = $syllabusEn?->course_desc;

    //         if($desc && strlen($desc) > 0) return $this->syllabusEn()->first();
    //     }

    //     foreach(Course::where('version_id', $this->version_id)->orderByDesc('semester_id')->get() as $c)
    //     {
    //         $s = $c->syllabusEn()->first();
    //         $desc = $s ? $s->course_desc : '';
    //         if($desc && strlen($desc) > 0) return $c->syllabusEn()->first();
    //     }
    //     return $this->syllabusEn()->first();
    // }

    protected function getTruncatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        $name = $locale == 'en' ? $this->attributes['name_en'] : $this->attributes['name'];

        // Check if the name is longer than 20 characters
        if (mb_strlen($name) > 40) {
            // Use mb_substr to properly handle UTF-8 characters
            return mb_substr($name, 0, 20) . '...' . mb_substr($name, -20);
        }

        return $name;
    }

    public function getSyllabusLockedAttribute()
    {
        return $this->syllabuses->every(fn($s) => $s->is_locked === true);
    }

    public function getDescriptionAlbAttribute()
    {
        return $this->syllabusAlb()->where('lang_id', 1)->pluck('course_desc')->first();
    }

    public function getDescriptionEnAttribute()
    {
        return $this->syllabusEn()->where('lang_id', 2)->pluck('course_desc')->first();
    }

    public function getObjectiveAlbAttribute()
    {
        return $this->syllabusAlb()->where('lang_id', 1)->pluck('course_objective')->first();
    }

    public function getObjectiveEnAttribute()
    {
        return $this->syllabusEn()->where('lang_id', 2)->pluck('course_objective')->first();
    }

    public function getCoreConceptsAlbAttribute()
    {
        return $this->syllabusAlb()->where('lang_id', 1)->pluck('basic_concepts')->first();
    }

    public function getCoreConceptsEnAttribute()
    {
        return $this->syllabusEn()->where('lang_id', 2)->pluck('basic_concepts')->first();
    }


    /**
     * Define a relationship between Course and StudentExamGrade models.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function studentExamGrades()
    {
        return $this->hasMany(StudentExamGrade::class);
    }


    /**
     * Get the percentage of grades entered for a specific exam.
     *
     * @param int $examId The ID of the exam
     * @return float The percentage of students with grades entered
     */
    public function getExamGradeStatusPercent($examId)
    {
        $existingStudentExamGradeNr = $this->studentExamGrades()
            ->where('exam_id', $examId)
            ->count();

        $studentTotalNr = $this->students()->count();

        $statusPercent = $existingStudentExamGradeNr / $studentTotalNr * 100;

        return number_format($statusPercent, 2);
    }


    /**
     * Check if the lecturer has started putting grades but has not finished yet.
     *
     * @return bool True if the lecturer has started but not finished, false otherwise
     */
    public function getLecturerHasFinishedGradesAttribute()
    {
        $exams = $this->exams()->get();

        foreach ($exams as $exam) {
            $statusPercent = $this->getExamGradeStatusPercent($exam->id);

            if ($statusPercent < 100.00) {
                return false;
            }
        }

        return true;
    }


   /**
     * Check if the lecturer has started to put grades.
     *
     * @return bool True if the lecturer has started, false otherwise
     */
    public function getLecturerHasStartedGradesAttribute()
    {
        $exams = $this->exams()->get();

        foreach ($exams as $exam) {
            $statusPercent = $this->getExamGradeStatusPercent($exam->id);

            if ($statusPercent > 0.00) {
                return true;
            }
        }

        return false;
    }





    /**
     * Get the languages of the course in Albanian names.
     *
     * @return string  The languages in Albanian names
     */
    public function getLanguagesAlbAttribute()
    {
        $studyProgram = $this->version->curriculaVersions->first()->studyProgram;
        $languages = $studyProgram->languages;

        if ($languages->count() > 1) {
            return $languages->pluck('name_sh')->implode(', ');
        }

        return $languages->first()->name_sh;
    }

    /**
     * Get the languages of the course in English names.
     *
     * @return string  The languages in English names
     */
    public function getLanguagesEnAttribute()
    {
        $studyProgram = $this->version->curriculaVersions->first()->studyProgram;
        $languages = $studyProgram->languages;

        if ($languages->count() > 1) {
            return $languages->pluck('name')->implode(', ');
        }

        return $languages->first()->name;
    }


    /**
     * The students that belong to the course throught studentCourse.
     */
    public function students()
    {
        return $this->hasManyThrough(Student::class, StudentCourse::class, 'course_id', 'id', 'id', 'student_id');
    }

    public function getApprovedStudentsAttribute() {
        if ($this->semester_id == app('latestSemester')->id) {
            return $this->students->filter(fn($s) => $s->has_register_latest_semester_courses )->unique();        
        }
        return $this->students->filter(fn($s) => $s->has_register_semester_courses )->unique();
    }

    public function studentRegistrations()
    {
        return $this->hasMany(StudentCourse::class);
    }

    /**
     * The semesters that belong to the course.
     */
    public function semesters()
    {
        return $this->belongsToMany(Semester::class, 'student_courses',  'course_id', 'semester_id');
    }

    public function attendances()
    {
        return $this->hasMany(CourseAttendance::class);
    }

    public function textbooks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseTextbook::class)->orderBy('order');
    }

    public function references(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseReference::class)->orderBy('order');
    }

    /**
     * Determine if the course grades are finalized by student affairs office.
     *
     * @return bool  if the course grades are finalized by student affairs office.
     */
    public function getIsFinalizedAttribute()
    {
        $studentFinalGrades = StudentFinalGrade::where('course_id', $this->id)->get();

        return $studentFinalGrades->isNotEmpty();
    }

    /**
     * Get the program level (type) of the first student associated with the course.
     * 
     * If there are no students enrolled in the course, the method will return null.
     *
     * @return string|null The program level type (study program type) if students exist, otherwise null.
     */
    public function getProgramsAttribute()
    {
        if ($this->students->isEmpty()) {
            return null; 
        }

        $programIds = $this->students->pluck('study_program_id')->unique();

        $programs = StudyProgram::find($programIds);

        return $programs;
    }


    public function getSyllabusStatusAttribute(): array
    {
        $errors = [];

        $syllabusAlb = $this->syllabusAlb()->first();
        $syllabusEn = $this->syllabusEn()->first();

        // dd(trim($syllabusAlb->course_desc) === '');

        // Check if both syllabuses exist
        if (!$syllabusAlb || !$syllabusEn) {
            $errors[] = 'Syllabus missing (Albanian or English)';
            return $errors; // Early return since we can't check further
        }

        // Helper function
        $isEmpty = fn($value) => is_null($value) || trim($value) === '';

        // Check descriptions
        if ($isEmpty($syllabusAlb->course_desc) || $isEmpty($syllabusEn->course_desc)) {
            // dd(1);
            $errors[] = 'Course description missing (AL or EN)';
        }

        // Check objectives
        if ($isEmpty($syllabusAlb->course_objective) || $isEmpty($syllabusEn->course_objective)) {
            $errors[] = 'Course objectives missing (AL or EN)';
        }

        // Check outcomes (must have at least one with non-empty text)
        $hasValidOutcomesAlb = $syllabusAlb->outcomes->contains(fn($o) => !$isEmpty($o->text));
        $hasValidOutcomesEn = $syllabusEn->outcomes->contains(fn($o) => !$isEmpty($o->text));

        if (!$hasValidOutcomesAlb || !$hasValidOutcomesEn) {
            $errors[] = 'Learning outcomes missing or empty (AL or EN)';
        }

        // Check outlines (must have at least one with non-empty text)
        $hasValidOutlinesAlb = $syllabusAlb->outlines->contains(fn($o) => !$isEmpty($o->text));
        $hasValidOutlinesEn = $syllabusEn->outlines->contains(fn($o) => !$isEmpty($o->text));

        if (!$hasValidOutlinesAlb || !$hasValidOutlinesEn) {
            $errors[] = 'Weekly outlines missing or empty (AL or EN)';
        }

        return empty($errors) ? ['ok'] : $errors;
    }


    /**
     * Get the program level (type) of the first student associated with the course.
     * 
     * If there are no students enrolled in the course, the method will return null.
     *
     * @return string|null The program level type (study program type) if students exist, otherwise null.
     */
    public function getProgramLevelAttribute()
    {
        if ($this->students->isEmpty()) {
            return null; 
        }

        $level = $this->students->first()->studyProgram->type;

        return $level;
    }

    public function getDurationHoursAttribute()
    {
        return $this->lecture_hour_per_week + $this->seminar_hour_per_week + $this->lab_hour_per_week;
    }

    public function getTotalEvaluationPercentAttribute()
    {
        return ($this->midterm_count * $this->midterm_percent)
                + ($this->quiz_count * $this->quiz_percent)
                + ($this->project_count * $this->project_percent)
                + ($this->term_project_count * $this->term_project_percent)
                + ($this->lab_count * $this->lab_percent)
                + ($this->attendance_count * $this->attendance_percent);
    }

    public function getTotalWorkloadAttribute()
    {
        return (16 * $this->duration_hours)
                + ($this->off_classroom_study_count * $this->off_classroom_study_hour)
                + ($this->assignment_count * $this->assignment_hour)
                + ($this->midterm_count * $this->midterm_hour)
                + $this->final_hour
                + ($this->other_count * $this->other_hour);
    }

    public function getTotalWorkloadOverTwentyFiveAttribute()
    {
        return $this->total_workload / 25;
    }
    public function getTotalEvaluationAttribute()
    {
        return $this->total_evaluation_percent + $this->final_exam_percent;
    }

    public function getFinalExamPercentAttribute()
    {
        return 100 - $this->total_evaluation_percent;
    }

    public function getTotalLectureHoursAttribute()
    {
        return 16 * $this->lecture_hour_per_week;
    }

    public function toSearchableArray(): array
    {
        return array_merge($this->only('id', 'code', 'name', 'name_en', 'semester_id', 'section_order'),
            ['lecturer' => $this->lecturer?->setAppends(['fullName'])->only(['id', 'photo', 'fullName', 'email'])],
            ['assistant' => $this->assistant?->setAppends(['fullName'])->only(['id', 'photo', 'fullName', 'email'])],
            ['startYear' => $this->startYear],
        );
    }
}
