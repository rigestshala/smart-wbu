<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\Api\AdmissionApplicationController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CourseExamController;
use App\Http\Controllers\EvaluationController;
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
use App\Http\Controllers\Personnel\StudentAffairs\Student\Graduation as StudentGraduation;
use App\Http\Controllers\Personnel\StudentAffairs\Student\ShowNumber as StudentShowNumber;
use App\Http\Controllers\Personnel\StudentAffairs\GradesFinalization as GradesFinalization;
use App\Http\Controllers\Personnel\StudentAffairs\GradesFinalizationAction as GradesFinalizationAction;
use App\Http\Controllers\Personnel\StudentAffairs\CourseUnblock as CourseUnblock;
use App\Http\Controllers\DiplomaController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ExportRegistersController;
use App\Http\Controllers\Personnel\Advisor\IndexController;
use App\Http\Controllers\StudentCurriculumController;
use App\Http\Controllers\StudentExamGradeController;
use App\Http\Controllers\StudentFinanceController;
use App\Http\Controllers\StudentTranscriptController;
use App\Http\Controllers\StudentTransferController;
use App\Http\Controllers\CourseRegistrationStatisticsController;
use App\Http\Controllers\PersonnelProfileController;
use App\Http\Controllers\UniversityDocumentsController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use App\Services\GoogleService;
use App\Http\Controllers\CourseSyllabusRecoverController;
use App\Http\Controllers\ScholarshipOfficeController;
use App\Http\Controllers\Personnel\StudentAffairs\UnsealGrades;
use App\Http\Controllers\Personnel\StudentAffairs\UnsealGradesAction;

Route::get('/debug-sentry', function () {
  throw new Exception('My first Sentry error!');
});

Route::post('/clear-bachelor-alert', function () {
  session()->forget('show_additionals_exams_alert');
  return response()->json(['status' => 'success']);
})->name('clear.bachelor.alert');

Route::get('/verify-transcript/{transcriptKey}', [StudentTranscriptController::class, 'verifyTranscript'])->name('transcript.verify');
Route::get('/_vst', [StudentTranscriptController::class, 'redirectOldTranscript']);

Route::get('/change-language/{language}', [LanguageController::class, 'changeLanguage'])->name('change.language');

Route::get('/redirect', [LoginController::class, 'redirectGoogleAuth'])->name('redirectGoogleAuth');
Route::get('/callback', [LoginController::class, 'googleCallback'])->name('googleCallback');

// Route::get('/', function () {
//   return redirect()->route('login');
// });



Route::middleware(['auth'])->group(function () {
  Route::middleware(['language'])->group(function () {
    Route::get('/', function () { return view('home'); })->name('home');

    // StudentAffairs
    Route::get('student', StudentIndex::class)->name('student.index');
    Route::post('student', StudentIndex::class)->name('search.students');
    Route::get('student/{id}/edit', StudentEdit::class)->name('student.edit');
    Route::patch('student/{id}/update', StudentUpdate::class)->name('student.update');
    Route::get('student/{studentNumber}', StudentShowNumber::class)->name('student.show.number')->where('studentNumber', 'WBU[a-zA-Z0-9]+');
    Route::get('student/{student}', StudentShow::class)->name('student.show');
    Route::get('student_affairs/semester/{id}/grades', GradesFinalization::class)->name('grades.finalization');
    Route::post('student_affairs/course/{course}/unblock', CourseUnblock::class)->name('course.unblock');

    Route::get('student_affairs/student/{student}/transfer_info', [StudentTransferController::class, 'create'])->name('student.transfer.create');
    Route::post('student_affairs/student/{student}/transfer/save', [StudentTransferController::class, 'save'])->name('student.transfer.save');
    Route::post('/get-points-from-letter', [StudentTransferController::class, 'getPointsFromLetter']);

    
    Route::get('/student/{admission}/register/', [StudentController::class, 'create'])->name('student.register');
    Route::resource('student.graduation', StudentGraduation::class)->only(['create', 'store']);
    Route::post('/student/{student}/terminate/', [StudentController::class, 'terminate'])->name('student.terminate');
    Route::post('/student/store/{admission}', [StudentController::class, 'store'])->name('student.store');
    // Route::post('student', [StudentController::class, 'index'])->name('searchStudents');
    Route::get('/student/{id}/program-courses', [StudentController::class, 'programCourses'])->name('student.program.courses');
    Route::get('/student/{student}/diploma/download', [DiplomaController::class, 'download'])->name('student.diploma.download');
    Route::get('student/{student_no}/supplement/download/{lang}', [DiplomaController::class, 'printSupplement'])->where('lang', 'en|sq')->name('student.supplement.download');

    Route::get('student_affairs/semester/{id}/unseal', UnsealGrades::class)->name('grades.unseal');
    Route::post('student_affairs/exam/{exam}/unseal', UnsealGradesAction::class)->name('exam.unseal');

    include( base_path('./routes/offices/human_resources.php') );
    include( base_path('./routes/personnel/department_head.php') );
    include( base_path('./routes/personnel/profile.php') );
    include( base_path('./routes/offices/finance.php') );

    Route::get('/password', [ResetPasswordController::class, 'changePassword'])->name('changePassword');
    Route::post('/change-password', [ResetPasswordController::class, 'postChangePassword'])->name('postChangePassword');

    // Admissions
    Route::resource('admissions', AdmissionController::class)
      ->only(['index', 'show']);
    Route::post('admissions', [AdmissionController::class, 'index'])->name('searchAdmission');
    Route::get('scholarship/applicants', [AdmissionController::class, 'scholarshipApplicants'])->name('scholarship.applicant.index');
    Route::get('scholarship/applicant/{applicant}/show', [AdmissionController::class, 'showScholarshipApplicant'])->name('scholarship.applicant.show');

    Route::post('/admission/{application}/store/', [AdmissionController::class, 'store'])->name('admissions.store');
    Route::get('/admission/application/{id}/create', [AdmissionController::class, 'create'])->name('admission.create');
    Route::delete('/admission/application', [AdmissionController::class, 'destroy'])->name('admission.destroy');
    Route::get('/admission/applications', [AdmissionController::class, 'applications'])->name('applications.index');
    Route::post('/admission/applications', [AdmissionController::class, 'applications'])->name('searchApplicant');


 
    Route::prefix('course')->name('course.')->group(function () {
      // Route::get('/{course}/evaluation', [EvaluationController::class, 'show'])->name('evaluation.show');
      Route::post('/evaluation/update/{course}', [EvaluationController::class, 'update'])->name('evaluation.update');
      Route::post('/evaluation/finalize/{course}', [EvaluationController::class, 'finalize'])->name('evaluation.finalize');

      Route::get('/{course}/syllabus', [SyllabusController::class, 'show'])->name('syllabus.show');
      Route::post('/{course}/syllabus/store', [SyllabusController::class, 'store'])->name('syllabus.store');
      Route::post('/{course}/syllabus/finalize', [SyllabusController::class, 'finalize'])->name('syllabus.finalize');

      Route::get('/{course}/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
      Route::get('/{course}/week/{week}/attendance/show/{studyProgram?}', [AttendanceController::class, 'show'])->name('attendance.show');
      // Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');
      Route::post('/{course}/week/{week}/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');

      Route::get('/{course}/evaluation', [CourseExamController::class, 'index'])->name('exam.index');
      Route::patch('/{course}/exams/update', [CourseExamController::class, 'update'])->name('exam.update');

      Route::get('/{course}/grades', [StudentExamGradeController::class, 'index'])->name('grade.index');
      Route::get('/{course}/exam/{exam}/grades', [StudentExamGradeController::class, 'show'])->name('grade.show');
      Route::get('/{course}/exam/grades/overall', [StudentExamGradeController::class, 'overall'])->name('grade.overall');
      Route::patch('/{course}/exam/{exam}/grades/update', [StudentExamGradeController::class, 'update'])->name('grade.update');
      Route::get('/{course}', CourseFinalize::class)->name('finalize');
      Route::get('/{course}/grades/overall/finalize', GradesFinalizationAction::class)->name('grade.finalize');
      Route::get('/{course}/grades/overall/show-pdf', [PrintController::class, 'show_pdf'])->name('show.pdf');

      // Route::get('/', [CourseController::class, 'index'])->name('index');

      Route::get('/', Courses::class)->name('index');

      Route::get('/{course}/students/{studyProgram?}', [CourseController::class, 'students'])->name('students');
    });

    //academic advisor
    Route::get('advisor/students', [IndexController::class, 'students'])->name('advisor.students');

    Route::get('card/{student_no}', [StudentController::class, 'cardApplicationForm'])->name('card.create');
    Route::post('card/{student_no}', [StudentController::class, 'cardStore'])->name('card.store');
    Route::get('card-applications', [StudentController::class, 'cardApplications'])->name('card.applications');
    Route::post('/update-card-application-dates', [StudentController::class, 'updateCardApplicationDates'])->name('updateCardApplicationDates');

    Route::get('programs',[StudyProgramController::class, 'index'])->name('program.index');
  });

  include( base_path('./routes/offices/department_coordinator.php') );

  Route::get('student/registration/statistics/{program?}/{department?}', [StudentController::class, 'registrations'])->name('registration.statistics');
  // IT
  Route::view('/advisors', 'it.advisors')->name('advisors');

  Route::get('semesters', [SemesterController::class, 'index'])->name('semester.index');
  Route::post('semesters', [SemesterController::class, 'store'])->name('semester.store');


  Route::get('/photo/{accountType}/{image}/{dim}', function ($accountType, $image, $dim) {
    $imageFile = storage_path("app/photos/{$accountType}/{$dim}/{$image}.jpg");

    if (file_exists($imageFile)) return Image::make($imageFile)->response();

    return abort(404);
  })->where([
    'accountType' => 'student|personnel',
    'image' => '[a-zA-z0-9]+',
    'dim' => 'thumb|mid|detail|big|orig'
  ]);



  Route::middleware(['student', 'student.account.status', 'survey.active'])->group(function () { //'survey.active'
  
    Route::name('student.')->group(function () {
      Route::get('courses', StudentCourses::class)->name('courses');
      Route::get('student/course/{course}/syllabus', StudentCourseSyllabus::class)->name('course.syllabus');
      Route::get('student/course/{course}/attendance', StudentCourseAttendance::class)->name('course.attendance');
      Route::get('student/course/{course}/exams', StudentCourseExams::class)->name('course.exams');
      Route::get('student/course/{course}/grades', StudentCourseGrades::class)->name('course.grades');

      //Student finance routes
      Route::get('finance', [StudentFinanceController::class, 'index'])->name('finance.index');

      //Student curriculum routes
      Route::get('curriculum', [StudentCurriculumController::class, 'index'])->name('curriculum.index');

    });


    Route::get('course_registration', [App\Http\Controllers\Student\CourseRegistrationController::class, 'index'])->name('course.registration.index');
    Route::post('course_registration/store_course', [App\Http\Controllers\Student\CourseRegistrationController::class, 'storeCourse'])->name('course.registration.storeCourse');
    Route::delete('course_registration/{course}',[App\Http\Controllers\Student\CourseRegistrationController::class, 'destroy'])->name('course.registration.delete');

    Route::post('course_registration/store_registration', [App\Http\Controllers\Student\CourseRegistrationController::class, 'storeCourseRegistration'])->name('course.registration.store');


    Route::get('course_add_drop', [App\Http\Controllers\Student\CourseAddDropController::class, 'index'])->name('course.addDrop.index');
    Route::post('course_add_drop/store_course', [App\Http\Controllers\Student\CourseAddDropController::class, 'storeCourse'])->name('course.addDrop.storeCourse');
    Route::delete('course_add_drop/{course}',[App\Http\Controllers\Student\CourseAddDropController::class, 'destroy'])->name('course.addDrop.delete');

    Route::post('course_add_drop/store_registration', [App\Http\Controllers\Student\CourseAddDropController::class, 'storeCourseRegistration'])->name('course.addDrop.store');
  
    Route::get('progress', App\Http\Controllers\Student\Progress::class)->name('student.progress');
   
    //surveys routes
    // Route::prefix('{lang}/')->group(function(){
      Route::get('surveys', [SurveyController::class, 'index'])->name('survey.index');
      Route::get('/survey/questions/{course}/{personnel}', [SurveyController::class, 'questions'])->name('survey.questions');
      Route::post('course/{course}/{personnel}/survey/store', [SurveyController::class, 'store'])->name('survey.store');
    // })->where('lang', 'en|sq');
  
  });

  Route::get('survey/results/{semesterId?}', [SurveyController::class, 'lecturerSurveyResults'])->name('lecturer.survey.results');
  Route::get('survey/details/{semester}/course/{course}/{personnel}', [SurveyController::class, 'lecturerSurveyDetails'])->name('lecturer.survey.details');
  Route::get('student/surveys/results', [SurveyController::class, 'results'])->name('surveys.results');


  Route::get('/course-registration/statistics', [CourseRegistrationStatisticsController::class, 'index'])->name('course_registration.statistics');
  Route::get('/course-registration/completed/{programLevel?}', [CourseRegistrationStatisticsController::class, 'completed'])->name('course_registration.completed');
  Route::get('/course-registration/waiting/{programLevel?}', [CourseRegistrationStatisticsController::class, 'waiting'])->name('course_registration.waiting');
  Route::get('/course-registration/rejected/{programLevel?}', [CourseRegistrationStatisticsController::class, 'rejected'])->name('course_registration.rejected');
  Route::get('/course-registration/not-registered/{programLevel?}', [CourseRegistrationStatisticsController::class, 'notRegistered'])->name('course_registration.not_registered');
  Route::get('/course-registration/waiting-on-add-and-drop/{programLevel?}', [CourseRegistrationStatisticsController::class, 'waitingOnAddAndDrop'])->name('course_registration.waiting_on_add_and_drop');
  Route::get('/course-registration/not-registered/{programLevel?}/export', [CourseRegistrationStatisticsController::class, 'exportNotRegistered'])->name('course_registration.not_registered.export');

  
  // Route::view('/advisor/students', 'personnel.advisor.students')->name('advisor.students');
  Route::get('advisor-students', [PersonnelController::class, 'getAdvisorStudents']);
  Route::get('advisor/student/{student}', [PersonnelController::class, 'studentDetails'])->name('advisor.student.details');

  Route::get('advisor/course_registration/{student:number}', [App\Http\Controllers\Personnel\Advisor\CourseRegistrationController::class, 'show'])->name('advisor.course.registration.show');
  Route::post('advisor/course_registration/{student:number}/store_course', [App\Http\Controllers\Personnel\Advisor\CourseRegistrationController::class, 'storeCourse'])->name('advisor.course.registration.storeCourse');
  Route::post('advisor/course_registration/{student:number}/store', [App\Http\Controllers\Personnel\Advisor\CourseRegistrationController::class, 'storeCourseRegistration']);
  Route::delete('advisor/course_registration/{student:number}/{course}',[App\Http\Controllers\Personnel\Advisor\CourseRegistrationController::class, 'destroy'])->name('advisor.course.registration.delete');;
  Route::post('advisor/course_registration/{student:number}/{course}/update_course_repeat_type', [App\Http\Controllers\Personnel\Advisor\CourseRegistrationController::class, 'updateCourseRepeatType'])->name('advisor.course.registration.updateCourseRepeatType');

  Route::get('advisor/course_add_drop/{student:number}', [App\Http\Controllers\Personnel\Advisor\CourseAddDropController::class, 'show'])->name('advisor.course.addDrop.show');
  Route::post('advisor/course_add_drop/{student:number}/store_course', [App\Http\Controllers\Personnel\Advisor\CourseAddDropController::class, 'storeCourse'])->name('advisor.course.addDrop.storeCourse');
  Route::post('advisor/course_add_drop/{student:number}/store', [App\Http\Controllers\Personnel\Advisor\CourseAddDropController::class, 'storeCourseRegistration']);
  Route::delete('advisor/course_add_drop/{student:number}/{course}',[App\Http\Controllers\Personnel\Advisor\CourseAddDropController::class, 'destroy'])->name('advisor.course.addDrop.delete');;
  
  Route::get('advisor/course_registration/{student:number}/print', [App\Http\Controllers\Personnel\Advisor\CourseRegistrationController::class, 'printCourseRegistration'])->name('advisor.course.registration.print');

  Route::get('university/academic-calendar', [UniversityDocumentsController::class, 'index'])->name('university.academic-calendar');

  Route::get('/applications/{application}/documents', [AdmissionApplicationController::class, 'showDocuments'])->name('applications.documents');
  
});

Auth::routes(['register' => false]);

Route::middleware(['admin'])->group(function () {
  Route::get('/impersonate', [AdminController::class, 'impersonationOptions'])->name('impersonation.options');
  Route::post('/impersonate', [AdminController::class, 'impersonate'])->name('impersonate');
  Route::get('/additionals', [AdminController::class, 'additionals'])->name('additionals.index');
  Route::get('/additionals/create', [AdminController::class, 'createAdditionals'])->name('additionals.create');
  Route::post('/additionals/store', [AdminController::class, 'storeAdditional'])->name('additionals.store');
  Route::delete('/additionals/{finalGrade}/delete', [AdminController::class, 'deleteAdditional'])->name('additionals.delete');
  Route::get('/personnel-user/create', [AdminController::class, 'createPersonnelUser'])->name('user.create');
  Route::post('/personnel-user/store', [AdminController::class, 'storeUser'])->name('user.store');
  Route::post('/get-student-courses', [AdminController::class, 'getStudentCourses']);
  Route::post('/get-letter-grade', [AdminController::class, 'getLetterGrade']);
});

Route::get('google', function (GoogleService $googleService) {
  $service = new \Google\Service\Directory($googleService->client);
  dd($service->users->get('rshala@beder.edu.al'));
});


include( base_path('./routes/print.php') );

Route::get('transcript/{student}/{lang}',[StudentTranscriptController::class, 'index'])->where('lang', 'sq|en')->name('print.transcript');
Route::get('transcript/special/{student}/{lang}',[StudentTranscriptController::class, 'indexSpecial'])->where('lang', 'sq|en')->name('print.transcript.special');
Route::get('unofficial-transcript/{student}/{lang}',[StudentTranscriptController::class, 'unofficial'])->where('lang', 'sq|en')->name('print.transcript.unofficial');
// Route::get('transcript/{student}/{lang}', function(App\Models\Student $student, $lang){
//   App::setLocale($lang);

//   $transcriptKey = app('oldBisHelper')->get_random_letters();
//   return view('print.transcripts.final.main',[
//     'key' => $transcriptKey, 
//     'pages' => [new App\TranscriptWork\Page],
//     'student' => $student,
//     'qr' => app('transcriptManager')->getTranscriptQr($transcriptKey),
//     'date_issued' => \Carbon\Carbon::now(),
//     'control_number' => 'cntrl no.'
//   ]);
// })
//   ->where('lang', 'sq|en')
//   ->name('print.transcript');





Route::get('study-programs',[StudyProgramController::class, 'showPrograms'])->name('programs');
Route::get('/study-program/{id}',[StudyProgramController::class, 'showCourses'])->name("program.courses");
Route::get('/study-program/{studyProgram}/course/{id}/versions',[StudyProgramController::class, 'showCourseHistory'])->name("course.versions");
Route::get('/study-program/{studyProgram}/course/{course}/version/show',[StudyProgramController::class, 'showCourse'])->name("course.version.show");

Route::prefix('{lang}/curriculums')->group(function(){
    Route::get('',[StudyProgramController::class, 'showPrograms'])->name('programs');
    Route::get('/{studyProgram}',[StudyProgramController::class, 'showCourses'])->name("program.courses");
    Route::get('/{curriculaDefinitionVersion}/course/{courseVersion}/versions',[StudyProgramController::class, 'showCourseHistory'])->name("course.versions");
    Route::get('/{studyProgram}/course/{course}/version/show',[StudyProgramController::class, 'showCourse'])->name("course.version.show");
    // Route::get('{studyProgram?}/course/{course}/syllabus', [PrintController::class, 'courseSyllabus'])->name('print.courseSyllabus')->where('studyProgram', '.*');;
  })->where('lang', 'en|sq');

Route::get('/forgot-password', function () {
  return view('auth.passwords.email');
})->middleware('guest')->name('password.request');


Route::get('course-reg', fn() => view('student.course_registration.index'))->name('course_registration');

if(app()->environment() === 'local') {
  Route::any('/_/{url?}', fn() => view('react-app'))->where('url', '.*');
}


Route::get('card-applications/export', [ExportController::class, 'card_applications'])->name('export.card.applications');
Route::get('student-registrations/export', [ExportController::class, 'student_registrations'])->name('export.student.registrations');
Route::get('program/{program}/diplomas-register/export', [ExportRegistersController::class, 'export_diplomas_register'])->name('export.diploma.register');
Route::get('program/{program}/basic-register/export', [ExportRegistersController::class, 'export_basic_register'])->name('export.basic.register');
Route::get('program/{program}/achievements-register/export', [ExportRegistersController::class, 'export_achievements_register'])->name('export.basic.register');
Route::get('/export-finance-report/{programLevel}', [ExportController::class, 'export_finance_report'])->name('export.finance.report');
Route::get('/export/{programType}/students', [ExportController::class, 'export_students'])->name('export.students');
Route::get('/finance-report/{programLevel}', [ExportController::class, 'finance_report_view'])->name('finance.report.view');
Route::get('/courses/export', [ExportController::class, 'export_semester_courses'])->name('export.courses');


// Route::prefix('student-affairs')->group(function () {
//   Route::get('/files', [FileController::class, 'index'])->name('files.index');
//   Route::get('/download/{filename}', [FileController::class, 'download'])->name('files.download');
//   Route::delete('/delete/{filename}', [FileController::class, 'delete'])->name('files.delete');
// });



Route::get('/course-syllabus-recover', [CourseSyllabusRecoverController::class, 'index'])->name('course_syllabus_recover.index');
Route::get('/course-syllabus-recover/students', [CourseSyllabusRecoverController::class, 'students'])->name('course_syllabus_recover.students');
Route::get('/course-syllabus-recover/program/{program}/curriculum/{startYear}', [CourseSyllabusRecoverController::class, 'studentCurriculum'])->name('course_syllabus_recover.studentCurriculum');
Route::get('/course-syllabus-recover/version/{version}', [CourseSyllabusRecoverController::class, 'coursesByVersion'])->name('course_syllabus_recover.coursesByVersion');
Route::post('students', [CourseSyllabusRecoverController::class, 'students'])->name('course_syllabus_recover.searchStudents');
Route::get('/course-syllabus-recover/{student}', [CourseSyllabusRecoverController::class, 'showStudentCourses'])->name('course_syllabus_recover.student_courses');
Route::get('/course-syllabus-recover/course/{course}/edit', [CourseSyllabusRecoverController::class, 'edit'])->name('course_syllabus_recover.course.edit');
Route::put('/course-syllabus-recover/course/{course}', [CourseSyllabusRecoverController::class, 'update'])->name('course_syllabus_recover.course.update');


Route::get('personnel/{personnel}/profile', [PersonnelProfileController::class, 'external'])->name('personnel.profile.external');

Route::prefix('scholarship-office')->group(function () {
  Route::get('students', [ScholarshipOfficeController::class, 'students'])->name('scholarship_office.students');
  Route::post('students', [ScholarshipOfficeController::class, 'students'])->name('scholarship_office.searchStudents');

});

Route::get('/authors', function() {print("Proudly built by: <ul><li>Rigest Shala <strong>(Project Manager/Lead Developer)</strong></li><li>Elsid Miraka <strong>(Junior Developer)</strong></li>");});

Route::view('/curr_dev/{slug?}', 'curricula.index')
  ->where('slug', '.*');

Route::any('/old-curricula/{any?}', function ($any = null) {
    $path = public_path('old-curricula/' . $any);

    if ($any && file_exists($path) && !is_dir($path)) {
        return response()->file($path);
    }

    return file_get_contents(public_path('old-curricula/index.html'));
})->where('any', '.*');