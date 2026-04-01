<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Personnel\Lecturer\CourseFinalize as CourseFinalize;
use App\Http\Controllers\Personnel\Lecturer\Courses;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\SyllabusController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\Student\Index as StudentIndex;


use App\Http\Controllers\Student\Courses\Index as StudentCourses;
use App\Http\Controllers\Student\Courses\Syllabus as StudentCourseSyllabus;
use App\Http\Controllers\Student\Courses\Attendance as StudentCourseAttendance;
use App\Http\Controllers\Student\Courses\Exams as StudentCourseExams;
use App\Http\Controllers\Student\Courses\Grades as StudentCourseGrades;


use App\Http\Controllers\Personnel\StudentAffairs\Student\Edit as StudentEdit;
use App\Http\Controllers\Personnel\StudentAffairs\Student\Show as StudentShow;
use App\Http\Controllers\Personnel\StudentAffairs\Student\Update as StudentUpdate;
use App\Http\Controllers\Personnel\StudentAffairs\GradesFinalization as GradesFinalization;
use App\Http\Controllers\Personnel\StudentAffairs\GradesFinalizationAction as GradesFinalizationAction;
use App\Http\Controllers\Personnel\StudentAffairs\CourseUnblock as CourseUnblock;
use App\Http\Controllers\StudentExamGradeController;
use App\Http\Controllers\SurveyController;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use App\Services\GoogleService;


Route::get('/student/{admission}/register/', [StudentController::class, 'create'])->name('api.student.register');
Route::get('/user', fn() => Auth::user())->name('api.auth.user');
Route::get('/study-program', function(){
    $student = Auth::user()->person;
    $curriculaCourses = $student->curriculum->courses;
    
    $evaluationSystem = EvaluationSystem::student($student);

    $studentGrades = App\Models\StudentFinalGrade::where('student_id', $student->id)->get()
        ->map(fn($g) => $evaluationSystem->grade($g));
    // $studentGrades = collect([]);
    
    // Fake failed grades
    $fakeFailedGrades = $studentGrades->reverse()->pop(3);
    $fakeFailedGrades->each(function($fg) use ($studentGrades) {
        $evaluation = $fg->evaluation;
        $evaluation['passed'] = false;
        $fg->setAttribute('evaluation', $evaluation);
        $studentGrades->push($fg);
    });

    $availableCurrentSemesterCourses = App\Models\Course::query()
        ->with('lecturer')
        ->where(['semester_id' => 73])
        ->whereIn('version_id', $curriculaCourses->pluck('pivot.course_definition_version_id'))
        ->get();
    
    $passedCourses = $studentGrades
        ->filter(fn($g) => $g->evaluation['passed'])->pluck('course_id')
        ->map(fn($courseId) => App\Models\Course::find($courseId));
    
    $failedCourses = $studentGrades
        ->filter(fn($g) => $g->evaluation['passed'] === false)->pluck('course_id')
        ->map(fn($courseId) => App\Models\Course::find($courseId));
    
    
    $groupedCurriculaCourses = $curriculaCourses->groupBy(function($cc) use ($failedCourses, $passedCourses, $availableCurrentSemesterCourses) {
        $ccVersionId = $cc->pivot->course_definition_version_id;
        if(!$availableCurrentSemesterCourses->pluck('version_id')->contains($ccVersionId)) return 'unavailable';
        if($failedCourses->pluck('version_id')->contains($ccVersionId)) return 'failed';
        if($passedCourses->pluck('version_id')->contains($ccVersionId)) return 'passed';
        return 'available';
    });

    $groupedCurriculaCourses = collect($groupedCurriculaCourses)->only(['failed', 'available']);

    foreach($groupedCurriculaCourses->keys() as $type) {
        $groupedCurriculaCourses[$type] = $groupedCurriculaCourses[$type]
            ->map(function($c) use ($availableCurrentSemesterCourses) {
                $availableCourses = $availableCurrentSemesterCourses->where('version_id', $c->pivot->course_definition_version_id)->values();
                return $availableCourses->map(fn($ac) => $ac->setAttribute('curricula', $c));
            })
            ->sortByDesc('code');
    }

    return $groupedCurriculaCourses->map(function($c) {
        return $c->sortBy(fn($x) => $x[0]->code)->values();
     });
})->name('api.student.course-registration');


Route::middleware(['auth'])->group(function () {
    Route::post('syllabus/{course}/checked', function(\App\Models\Course $course) {
        request()->validate([
            'course_id' => 'exists:courses,id',
            'checked' => 'boolean',
        ]);

        $checked = request()->input('checked');

            \DB::table('syllabus_evaluations')
                ->where('course_id', $course->id)
                ->whereNULL('deleted_at')
                ->update([
                    'deleted_at' => now()
                ]);

        \DB::table('syllabus_evaluations')->insert([
            'course_id' => $course->id,
            'checked' => $checked,
            'checked_by' => auth()->user()?->person->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'checked' => $checked,
            'checked_by' => $course->syllabusCheckedBy,
        ]);
    });
});

Route::get('/semesters', function() {
    return \App\Models\Semester::all();
});

Route::get('/curricula/study-programs', function() {
    App::setLocale('sq');
    $studyPrograms = \App\Models\StudyProgram::query()
        ->with('department', 'curriculums')
        ->get()
        ->makeHidden([
            'created_at', 'updated_at', 'deleted_at', 'old_id']);
    return $studyPrograms;
})->name('api.curricula.study-programs');

Route::get('/curricula/assignments', function() {
    // $semester = \App\Models\Semester::find(15); //app('latestSemester');
    $semester = \App\Models\Semester::find(16); //app('latestSemester');

    $assignedCourses = \DB::table('courses')
        ->where('courses.semester_id', $semester->id)
        ->leftJoin('personnel_courses', function ($join) {
            $join->on('courses.id', '=', 'personnel_courses.course_id')
                ->whereNull('personnel_courses.deleted_at');
        })
        ->leftJoin('personnel', 'personnel_courses.personnel_id', '=', 'personnel.id')
        ->select(
            'courses.*', 'personnel.email', 'personnel.first_name', 'personnel.last_name', 'personnel_courses.role_type', 
            'personnel_courses.*',
            'personnel_courses.id as assignment_id',
            'courses.id as course_id'
        )
        ->whereNull('courses.deleted_at')
        ->get()
        ->groupBy('version_id');

    $lecturers = \DB::table('personnel')
        ->join('personnel_appointments', 'personnel.id', '=', 'personnel_appointments.personnel_id')
        ->whereIn('personnel_role_id', [19, 20])
        ->where('start_date', '<', now())
        ->where('end_date', '>', now())
        ->orderBy('personnel.first_name')
        ->select('personnel.*') 
        ->get();

    $studentCounts = \DB::table('courses')
        ->where('courses.semester_id', $semester->id)
        ->join('student_courses', 'courses.id', '=', 'student_courses.course_id')
        ->select('courses.id', 'courses.version_id', \DB::raw('count(student_courses.student_id) as student_count'))
        ->whereNull('courses.deleted_at')
        ->whereNull('student_courses.deleted_at')
        ->groupBy('courses.id', 'courses.version_id')
        ->get()
        ->groupBy('version_id')
        ->map->keyBy('id');
 
    
    return [
        'lecturers' => $lecturers,
        'assignedCourses' => $assignedCourses,
        'studentCounts' => $studentCounts,
    ];
})->name('api.curricula.assignments');


Route::post('/curricula/surveyable', function () {
    $request = request();
    $request->validate([
        'assignment_id' => 'required|integer',
        'surveyable' => 'required|boolean',
    ]);

    $assignmentId = $request->input('assignment_id');
    $surveyable = $request->input('surveyable');

    $updated = DB::table('personnel_courses')
        ->where('id', $assignmentId)
        ->update([
            'survey' => $surveyable,
        ]);

    if ($updated) {
        return response()->json([
            'success' => true,
            'message' => 'Survey status updated successfully',
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Assignment not found or no changes made',
    ], 404);
});

Route::get('/curricula/{version}', function($curriculum) {
    App::setLocale('sq');
    $curriculum = \App\Models\CurriculaDefinitionVersion::find($curriculum)
        ->load('studyProgram')
        ->load('courses');

    $studentsPerEachCurricula = \Cache::remember('students_per_curricula', 60*60*24, function() {
        return App\Models\Student::all()->groupBy('curriculum.id', 'curriculum');
    });

    $totalCount = $studentsPerEachCurricula->get($curriculum->id, collect())->count();
    $groupedCounts = $studentsPerEachCurricula->get($curriculum->id, collect())->groupBy('status')->map->count();

    $curriculum->setAttribute('all_students', $totalCount);
    $curriculum->setAttribute('students_by_status', $groupedCounts);
 
    $curriculum->courses->makeHidden(['evaluation', 'syllabus']);

    return $curriculum;
})->where('version', '[0-9]+')->name('api.curricula.show');

Route::post('/curricula/assignments', function() {
    request()->validate([
        'course_id' => 'required|exists:courses,id',
        'personnel_email' => 'required|exists:personnel,email',
        'role_type' => 'required|in:lecturer,assistant'
    ]);
    
    $course = \App\Models\Course::findOrFail(request()->input('course_id'));
    $personnel = \App\Models\Personnel::firstWhere('email', request()->input('personnel_email'));

    if (!$personnel) {
        return response()->json(['error' => 'Personnel not found'], 404);
    }

    $assignment = \DB::table('personnel_courses')->insert([
        'course_id' => $course->id,
        'personnel_id' => $personnel->id,
        'role_type' => request()->input('role_type'),
        'created_at' => now(),
        'updated_at' => now(),
        'updated_by' => auth()->user()?->person->id,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Assigned course added successfully',
        'data' => [
            'assignment_id' => $assignment,
            'course_id' => $course->id,
            'personnel_id' => request()->input('lecturer_id'),
            'role_type' => request()->input('role_type'),
            'section_order' => request()->input('section_order'),
            'created_at' => now(),
            'updated_at' => now(),
        ]
    ]);
});

Route::delete('/curricula/assignments', function() {
    request()->validate([
        'asssignment_id' => 'exists:personnel_courses,id'
    ]);

    $assignmentId = request()->input('assignment_id');

    \DB::table('personnel_courses')->where('id', $assignmentId)->update([
        'deleted_at' => now(),
        'updated_by' => auth()->user()?->person->id,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Assigned course deleted successfully'
    ]);
});

Route::delete('/curricula/course', function() {
    request()->validate([
        'course_id' => 'exists:courses,id',
    ]);

    $courseId = request()->input('course_id');

    $course = \App\Models\Course::find($courseId);

    if($course->approved_students->count() > 0) {
        return response()->json(['error' => 'Course has students'], 403);
    }

    $course->delete();

    return response()->json(['success' => 'Course removed!']);
});