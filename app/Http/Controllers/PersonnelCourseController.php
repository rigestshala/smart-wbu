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

        $courseVersionCode = CourseDefinitionVersion::find($courseVersionId)->code;

        $course = $this->createNewCourse($courseVersionCode, $courseVersionId);
 
        $lecturerData = ['course_id' => $course->id, 'personnel_id' => $lecturer_id, 'role_type' => 'lecturer'];
        PersonnelCourse::create($lecturerData);
    
        if ($assistant_id) {
            $assistantData = ['course_id' => $course->id, 'personnel_id' => $assistant_id, 'role_type' => 'assistant'];
            PersonnelCourse::create($assistantData);
        }

        return response()->json(['status' => 'success', 'title' => 'Added successfully', 'appointments' => $this->getCourseAppointments()]);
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
            'type' => $courseVersion->curriculaVersionCourses->sortByDesc('id')->first()->type,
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
                ->with(['lecturer', 'assistant', 'version'])->where('semester_id', app()->currentSemester->id)
                ->orderByDesc('id')
                ->get();
    }
} 