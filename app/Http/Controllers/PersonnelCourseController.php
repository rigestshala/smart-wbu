<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personnel;
use App\Models\Course;
use App\Models\CourseDefinition;
use App\Models\CourseDefinitionVersion;
use App\Models\PersonnelCourse;
use Illuminate\Support\Facades\DB;

class PersonnelCourseController extends Controller
{
    public function index()
    {
        $courses = CourseDefinition::query()
            ->with('lastVersion')
            ->orderBy('code')
            ->get()
            ->map(fn($v) => $v->lastVersion);
            
        $courseVersions = CourseDefinitionVersion::select('id', 'code', 'start_year', 'name_en', 'name')->get();
        
        $courseAppointments = $this->getCourseAppointments(); 
        
        $pids = \DB::table('personnel')
            ->join('personnel_appointments', 'personnel.id', '=', 'personnel_appointments.personnel_id')
            ->whereIn('personnel_role_id', [19,20])
            ->where('start_date', '<', now())
            ->where('end_date', '>', now())
            ->pluck('personnel.id');
                
        $lecturers = Personnel::find($pids);
            
        return view('personnel.course_appointment.course_appointment', compact('courses', 'courseAppointments', 'courseVersions', 'lecturers'));
    }

    /**
     * Store a new Course in the database.
     */
    public function store(Request $request)
    {
        // Retrieve input data
        $courseVersionId = $request->input('course_version_id');
        $lecturer_id = $request->input('lecturer_id');
        $assistant_id = $request->input('assistant_id');
        $courseComment = $request->input('course_comment');

        $courseComment = ucfirst(trim($courseComment));

        // Validate the request
        $request->validate([
            'course_version_id' => 'required',
            'lecturer_id' => 'required',
        ]);

        try {
            // Start a database transaction
            DB::beginTransaction();

            // Create a new course
            $courseVersionCode = CourseDefinitionVersion::find($courseVersionId)->code;
            $course = $this->createNewCourse($courseVersionCode, $courseVersionId, $courseComment);

            // Assign the lecturer
            $lecturerData = ['course_id' => $course->id, 'personnel_id' => $lecturer_id, 'role_type' => 'lecturer'];
            $personnelCourse = PersonnelCourse::create($lecturerData);

            // Assign the assistant if provided
            if ($assistant_id) {
                $assistantData = ['course_id' => $course->id, 'personnel_id' => $assistant_id, 'role_type' => 'assistant'];
                PersonnelCourse::create($assistantData);
            }

            // Retrieve previous syllabus
            $this->createCourseSyllabus($course, $personnelCourse->personnel_id);

            // Commit the database transaction
            DB::commit();

            return response()->json(['status' => 'success', 'title' => 'Added successfully', 'appointments' => $this->getCourseAppointments()]);
        } catch (\Exception $e) {
            // An error occurred, rollback the transaction
            DB::rollBack();

            // Handle the error, log, or return an error response
            return response()->json(['status' => 'error', 'title' => 'Error occurred', 'message' => $e->getMessage()]);
        }
    }

    private function createNewCourse($courseVersionCode, $courseVersionId, $courseComment)
    {
        $sectionOrderCount = Course::query()
            ->where('semester_id', app()->currentSemester->id)
            ->where('code', $courseVersionCode)
            ->whereNull('deleted_at')
            ->max('section_order');

        $courseVersion = CourseDefinitionVersion::firstWhere('id', $courseVersionId);
        
        $course = Course::create([
            'semester_id' => app()->currentSemester->id,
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
            'section_order' => $sectionOrderCount + 1,
            'comment' => $courseComment,
        ]);
           
        return $course;
    }

    private function createCourseSyllabus($course, $personnelId)
    {
        $syllabusAlb = [
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course->id,
            'course_desc' => null,
            'course_objective' => null,
            'lang_id' => 1, // Albanian
            'is_locked' => false,
            'basic_concepts' => null,
            'lecturer_notes' => null
        ];
    
        $syllabusEn = [
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course->id,
            'course_desc' => null,
            'course_objective' => null,
            'lang_id' => 2, // English
            'is_locked' => false,
            'basic_concepts' => null,
            'lecturer_notes' => null
        ];

        $lecturer = Personnel::findOrFail($personnelId);
        
        // Get the previous course from the same lecturer
        $previousCourse = $lecturer->allCourses()
            ->where('version_id', $course->version_id)
            ->whereNot('semester_id', app('currentSemester')->id)
            ->orderByDesc('id')
            ->skip(1)
            ->take(1)
            ->first();

        // If lecturer has this course for the first time, then copy from last course with this version id.
        if(is_null($previousCourse)){
            $previousCourse = Course::query()
            ->where('version_id', $course->version_id)
            ->whereNot('semester_id', app('currentSemester')->id)
            ->orderByDesc('id')
            ->skip(1)
            ->take(1)
            ->first();
        }

        //if previous course does not exists
        if(is_null($previousCourse)) {

            $course->syllabuses()->createMany([$syllabusAlb, $syllabusEn]);

            $course->textbooks()->create([
                'course_id' => $course->id,
                'semester_id' => app('currentSemester')->id,
                'textbook' => null,
                'order' => 1
            ]);

            $course->references()->create([
                'course_id' => $course->id,
                'semester_id' => app('currentSemester')->id,
                'reference' => null,
                'order' => 1
            ]);

            $this->createEmptySyllabusOutlines($course, 'alb');
            $this->createEmptySyllabusOutlines($course, 'eng');

            $course->syllabusAlb->outcomes()->create([
                'syllabus_id' => $course->syllabusAlb->id,
                'text' => null,
                'order' => 1
            ]);
            $course->syllabusEn->outcomes()->create([
                'syllabus_id' => $course->syllabusEn->id,
                'text' => null,
                'order' => 1
            ]);
        } else {
            // Fill in the data for Albanian syllabus
            $syllabusAlb['course_desc'] = $previousCourse->syllabusAlb?->course_desc;
            $syllabusAlb['course_objective'] = $previousCourse->syllabusAlb?->course_objective;
            $syllabusAlb['basic_concepts'] = $previousCourse->syllabusAlb?->basic_concepts;
            $syllabusAlb['lecturer_notes'] = $previousCourse->syllabusAlb?->lecturer_notes;
            $syllabusAlb['lang_id'] = 1;

            // Fill in the data for English syllabus
            $syllabusEn['course_desc'] = $previousCourse->syllabusEn?->course_desc;
            $syllabusEn['course_objective'] = $previousCourse->syllabusEn?->course_objective;
            $syllabusEn['basic_concepts'] = $previousCourse->syllabusEn?->basic_concepts;
            $syllabusEn['lecturer_notes'] = $previousCourse->syllabusEn?->lecturer_notes;
            $syllabusEn['lang_id'] = 2;

            // Create Albanian and English syllabus
            $course->syllabuses()->createMany([$syllabusAlb, $syllabusEn]);

            // dd($course->syllabuses);

            if ($previousCourse->textbooks->isNotEmpty()) {
                $textbooks = $previousCourse->textbooks;
                foreach ($textbooks as $textbook) {
                    $textbook->semester_id = app('currentSemester')->id;
                }
                $course->textbooks()->createMany($textbooks->toArray());
            }else{
                $course->textbooks()->create([
                    'course_id' => $course->id,
                    'semester_id' => app('currentSemester')->id,
                    'textbook' => null,
                    'order' => 1
                ]);
            }
            

            if ($previousCourse->references->isNotEmpty()) {
                $references = $previousCourse->references;
                foreach ($references as $reference) {
                    $reference->semester_id = app('currentSemester')->id;
                }
                $course->references()->createMany($references->toArray());
            }else{
                $course->references()->create([
                    'course_id' => $course->id,
                    'semester_id' => app('currentSemester')->id,
                    'reference' => null,
                    'order' => 1,
                ]);
            }
          

            // Create outlines and outcomes for Albanian syllabus
            if ($previousCourse->syllabusAlb) {
                if($previousCourse->syllabusAlb->outlines->isNotEmpty()){
                    $course->syllabusAlb->outlines()->createMany($previousCourse->syllabusAlb->outlines->toArray());
                }else{
                    $this->createEmptySyllabusOutlines($course, 'alb');
                }

                if ($previousCourse->syllabusAlb->outcomes->isNotEmpty()) {
                    $course->syllabusAlb->outcomes()->createMany($previousCourse->syllabusAlb->outcomes->toArray());
                }else{
                    $course->syllabusAlb->outcomes()->create([
                        'syllabus_id' => $course->syllabusAlb->id,
                        'text' => null,
                        'order' => 1
                    ]);
                }
            }else{
                $this->createEmptySyllabusOutlines($course, 'alb');
                $course->syllabusAlb->outcomes()->create([
                    'syllabus_id' => $course->syllabusAlb->id,
                    'text' => null,
                    'order' => 1
                ]);
            }

           
            // Create outlines and outcomes for English syllabus
            if ($previousCourse->syllabusEn) {
                if($previousCourse->syllabusEn->outlines->isNotEmpty()){
                    $course->syllabusEn->outlines()->createMany($previousCourse->syllabusEn->outlines->toArray());
                }else{
                    $this->createEmptySyllabusOutlines($course, 'eng');
                }

                if ($previousCourse->syllabusEn->outcomes->isNotEmpty()) {
                    $course->syllabusEn->outcomes()->createMany($previousCourse->syllabusEn->outcomes->toArray());
                }else{
                    $course->syllabusEn->outcomes()->create([
                        'syllabus_id' => $course->syllabusEn->id,
                        'text' => null,
                        'order' => 1
                    ]);
                }
            }else{
                $this->createEmptySyllabusOutlines($course, 'eng');
                $course->syllabusEn->outcomes()->create([
                    'syllabus_id' => $course->syllabusEn->id,
                    'text' => null,
                    'order' => 1
                ]);
            }
        }
    }

    private function createEmptySyllabusOutlines($course, $lang){
        $outlinesAlb = [];
        $outlinesEn = [];

        if ($lang == 'alb') {
            for ($i=1; $i < config('app.semester_weeks_number'); $i++) { 
                $outlinesAlb[] = [
                    'syllabus_id' => $course->syllabusAlb->id,
                    'order' => $i,
                ];
            }
    
            $outlinesAlb[] = [
                'syllabus_id' => $course->syllabusAlb->id,
                'text' => 'Provimi Final',
                'order' => config('app.semester_weeks_number')
            ];

            $course->syllabusAlb->outlines()->createMany($outlinesAlb);

        }else{

            for ($i=1; $i < config('app.semester_weeks_number'); $i++) { 
                $outlinesEn[] = [
                    'syllabus_id' => $course->syllabusEn->id,
                    'order' => $i,
                ];
            }

            $outlinesEn[] = [
                'syllabus_id' => $course->syllabusEn->id,
                'text' => 'Final Exam',
                'order' => config('app.semester_weeks_number')
            ];
    
            $course->syllabusEn->outlines()->createMany($outlinesEn);
        }
    }


    public function destroy(Course $course)
    {
        // Check if there are students registered for the course
        if($course->students->isNotEmpty()){
            return response()->json([
                'type' => 'error',
                'title' => 'Action not completed!', 
                'text' => "Has students registered!",
                'appointments' => $this->getCourseAppointments(),
            ]);
        }

        // Get related courses with a higher section order
        $relatedCourses = Course::where('code', $course->code)
        ->where('section_order', '>', $course->section_order)
        ->get();

        // Perform multiple database operations within a transaction
        \DB::transaction(function () use ($relatedCourses, $course) {
            // Decrement the section_order of related courses
            $relatedCourses->each(function ($relatedCourse) {
                // $relatedCourse->decrement('section_order');
                $relatedCourse->section_order -= 1;
                $relatedCourse->save();
            });

            
            // Delete records from the PersonnelCourse table
            PersonnelCourse::where('course_id', $course->id)->delete();

            // Delete the course
            $course->delete();
        });


        return response()->json(['type' => 'success', 'title' => 'Deleted!', 'text' =>  'Your file has been deleted.', 'appointments' => $this->getCourseAppointments()]);
    }


    private function getCourseAppointments(){
        return Course::query()
                ->with(['lecturer', 'assistant', 'version', 'students'])->where('semester_id', app()->currentSemester->id)
                ->orderByDesc('id')
                ->get();
    }
} 