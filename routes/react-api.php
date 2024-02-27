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