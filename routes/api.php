<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdmissionApplicationController;
use App\Http\Controllers\Api\AdvisorController;
use App\Http\Controllers\StudentExamGradeController;
use App\Http\Controllers\StudyProgramController;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\AdmissionPostRequest;
use App\Models\Student;
use App\Models\Personnel;
use App\Services\PhotoSaverService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
//admission routes



Route::post('student/photo/add', function(PhotoSaverService $photoSaverService){
        $photo = request()->file('photo');
        $studentNumber = request()->input('student_number');

        $student = Student::firstWhere('number', $studentNumber);
        
        if(!$student) return ['status' => false, 'message' => 'Student with number ' . $studentNumber . ' not found'];

        if (!is_null($photo)) {
            try{
                $photoSaverService->setAccountType('students')
                    ->setPhoto($photo)
                    ->save();
            }
            catch(\Exception $e){
                return ['status' => false, 'message' => 'Photo for student with number ' . $studentNumber . ' not added'];
            }
            $student->photo = $photoSaverService->getPhotoName() . '.jpg';
            $student->save();
            return ['status' => true, 'message' => 'Photo for student with number ' . $studentNumber . ' added successfully'];
        }

        return ['status' => false, 'message' => 'Photo for student with number ' . $studentNumber . ' not added'];
});

Route::post('personnel/photo/add', function(PhotoSaverService $photoSaverService){
        $photo = request()->file('photo');
        $personnelEmail = request()->input('email');

        $personnel = Personnel::firstWhere('email', $personnelEmail);
        
        if(!$personnel) return ['status' => false, 'message' => 'Personnel with email ' . $personnelEmail . ' not found'];

        if (!is_null($photo)) {
            try{
                $photoSaverService->setAccountType('personnel')
                    ->setPhoto($photo)
                    ->save();
            }
            catch(\Exception $e){
                return ['status' => false, 'message' => 'Photo for personnel with email ' . $personnelEmail . ' not added'];
            }
            $personnel->photo = $photoSaverService->getPhotoName() . '.jpg';
            $personnel->save();
            return ['status' => true, 'message' => 'Photo for personnel with email ' . $personnelEmail . ' added successfully'];
        }

        return ['status' => false, 'message' => 'Photo for personnel with email ' . $personnelEmail . ' not added'];
});

Route::get('programs', [AdmissionApplicationController::class, 'getPrograms']);

Route::get('/{lang}/study-program/{studyProgram}/curriculums', [StudyProgramController::class, 'showCurriculaCoursesJson']);

Route::post('apliko', [AdmissionApplicationController::class, 'createApplication']);

Route::post('admissions/application', [AdmissionApplicationController::class, 'createApplicationFromNewWeb']);

Route::middleware(['api.token', 'api.modify-admission-request-data'])->group(function () {
    Route::post('admissions', [\App\Http\Controllers\Api\AdmissionController::class, 'store']);
    Route::get('admissions', [\App\Http\Controllers\Api\AdmissionController::class, 'store']);
});


Route::post('scholarship/application', [AdmissionApplicationController::class, 'createScholarshipApplication']);

Route::get('scholarships', [AdmissionApplicationController::class, 'getScholarships']);

//it advisors routes
Route::get('study-programs', [AdvisorController::class, 'getPrograms']);

Route::get('program-lecturers/{program}', [AdvisorController::class, 'getProgramLecturers']);

Route::get('program-students/{program}', [AdvisorController::class, 'getProgramStudents']);

Route::post('/lecturer/finalize_course_grades', function(){
    $course_id = request()->input('course_id');
    $course = App\Models\Course::findOrFail($course_id);
    App\Jobs\GeneratePdf::dispatch($course)
        ->delay(now()->addMinutes(1));

    return ['status' => true];
});

Route::get('course/{course}/pdf-generations', function(Course $course){
    $pdfGenerations = DB::table('pdfs_generation')
        ->where('data', 'LIKE', '%course_id: ' . $course->id . '%')
        ->get();
    dd($pdfGenerations);
});

Route::get('course/{course}/calculate/grade/status', [StudentExamGradeController::class, 'getCourseCalculateGradeStatus'])->name('api.course.calculate.grade.status');

Route::post('store', [AdvisorController::class, 'store']);

Route::post('/curricula/course', function() {
    request()->validate([
        'course_version_id' => 'required|exists:course_definition_versions,id',
        'personnel_email' => 'required|exists:personnel,email',
        'role_type' => 'required|in:lecturer,assistant'
    ]);

    $semester = \App\Models\Semester::find(16); //app('latestSemester');
    $courseVersionId = request()->input('course_version_id');
    $courseVersion = \App\Models\CourseDefinitionVersion::findOrFail($courseVersionId);
    $personnel = \App\Models\Personnel::firstWhere('email', request()->input('personnel_email'));

    if (!$personnel) {
        return response()->json(['error' => 'Personnel not found'], 404);
    }

    try {
        \DB::beginTransaction();

        $sectionOrderCount = \App\Models\Course::query()
            ->where('semester_id', $semester->id)
            ->where('code', $courseVersion->code)
            ->whereNull('deleted_at')
            ->max('section_order');

        $course = \App\Models\Course::create([
            'semester_id' => $semester->id,
            'department_id' => $courseVersion->department_id,
            'code' => $courseVersion->code,
            'name' => $courseVersion->name,
            'name_en' => $courseVersion->name_en,
            'type' => $courseVersion->curriculaVersionCourses->sortByDesc('id')->first()?->type,
            'semester_order' => -1,
            'lecture_hour_per_week' => $courseVersion->lecture_hour_per_week,
            'seminar_hour_per_week' => $courseVersion->seminar_hour_per_week,
            'lab_hour_per_week' => $courseVersion->lab_hour_per_week,
            'credit' => $courseVersion->credit,
            'ects' => $courseVersion->ects,
            'version_id' => $courseVersionId,
            'section_order' => ($sectionOrderCount ?? 0) + 1,
            'grades_finalized' => false,
            'is_locked' => false,
            'is_sealed' => false,
        ]);

        \DB::table('personnel_courses')->insert([
            'course_id' => $course->id,
            'personnel_id' => $personnel->id,
            'role_type' => request()->input('role_type'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $syllabusService = app(\App\Services\SyllabusService::class);
        $syllabusService->createCourseSyllabus($course, $personnel->id);

        \DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Course created successfully',
            'data' => $course
        ]);
    } catch (\Exception $e) {
        \DB::rollBack();
        return response()->json(['error' => 'Failed to create course: ' . $e->getMessage()], 500);
    }
});