<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semester;
use App\Models\Personnel;
use App\Models\Course;
use App\Models\CourseDefinition;
use App\Models\CourseDefinitionVersion;
use App\Models\PersonnelCourse;

use function PHPUnit\Framework\throwException;

class PersonnelCourseController extends Controller
{
    public function index()
    {
        // dd(app()->currentSemester->id);
        $courses = CourseDefinition::query()
            ->with('lastVersion')
            ->orderBy('code')
            ->get()
            ->map(fn($v) => $v->lastVersion);

        $courseVersions = CourseDefinitionVersion::select('id', 'code', 'start_year', 'name')->get();
        // $semesterCourses = Semester::find(app()->currentSemester->id)->courses;
        // $semesterCourses = Semester::find(app()->currentSemester->id)->courses->whereNotNull('created_at');

        $semesterCourses = Semester::find(app()->currentSemester->id)
            ->courses
            ->map(fn($c) => $c->setAppends(['lecturer', 'assistant']));
        // dd($semesterCourses);

        $lecturers = Personnel::all();

        return view('personnel.course_appointment.course_appointment', compact('courses', 'semesterCourses', 'courseVersions', 'lecturers'));
    }


    /**
     * Store a new Course in the database.
     */
    public function store(Request $request)
    {
        // dd($request->input());
       
        $courseVersionId = $request->input('course_version_id');
        $lecturer_id = $request->input('lecturer_id');
        $assistant_id = $request->input('assistant_id');

        $request->validate([
            'course_version_id' => 'required',
            'lecturer_id' => 'required',
        ]);

        $course = $this->createNewCourse($courseVersionId);

        // dd($courseVersionId);
 
        $data = [];
        $data[] = ['course_id' => $course->id, 'personnel_id' => $lecturer_id, 'role_type' => 'lecturer'];

        if($assistant_id)
        {
            $data[] = ['course_id' => $course->id, 'personnel_id' => $assistant_id, 'role_type' => 'assistant'];
        }
        // dd($data);

        // if (!empty($data)) {
       
        PersonnelCourse::insert($data);
            // $test  = new PersonnelCourse();
            // $test->course_id = $courseVersionId;
            // $test->personnel_id = $lecturer_id;
            // $test->role_type = 'lecturer';
            // $test->save();


        // }else{
        //     return redirect()->back()->with('status', [
        //         'type' => 'error', 
        //         'title' => 'Action not completed!',
        //         'text' => "Something went wrong with personnel course creation!",
        //     ]);
        // }
        
        return response()->json(['status' => 'success', 'title' => 'Added successfully', 'appointments' => $this->getSemesterCourses()]);//redirect()->route('course.appointment')->with('status', ['title' => 'Added successfully']);
    }

    private function getSemesterCourses()
    {
        return Semester::find(app()->currentSemester->id)
            ->courses()
            ->orderByDesc('id')
            ->get()
            ->map(fn($c) => $c->setAppends(['lecturer', 'assistant']));
    }

    private function createNewCourse($courseVersionId)
    {
        $sectionOrderCount = Course::select('version_id')
            ->where('semester_id', app()->currentSemester->id)
            ->where('version_id', $courseVersionId)
            ->max('section_order');
        // dd([ app()->currentSemester->id, $courseVersionId, $sectionOrderCount]);
        $courseVersion = (CourseDefinitionVersion::firstWhere('id', $courseVersionId));

        $course = Course::create([
            'semester_id' => app()->currentSemester->id,
            'department_id' => $courseVersion->department_id,
            'code' =>$courseVersion->code,
            'name' =>$courseVersion->name,
            'name_en' =>$courseVersion->name_en,
            'lecture_hour_per_week' =>$courseVersion->lecture_hour_per_week,
            'seminar_hour_per_week' =>$courseVersion->seminar_hour_per_week,
            'lab_hour_per_week' =>$courseVersion->lab_hour_per_week,
            'credit' =>$courseVersion->credit,
            'ects' =>intval($courseVersion->ects),
            'version_id' =>$courseVersionId,
            'section_order' =>$sectionOrderCount + 1,
        ]);
           
        return $course;
    }

    public function destroy(Course $course)
    {

        if($course->students->isNotEmpty()){
            return response()->json([
                'type' => 'error',
                'title' => 'Action not completed!', 
                'text' => "This course has students registered!",
            ]);
        }

        // TODO: Take into account students of course; show error if trying to delete course with students;
        $courses = Course::query()
            ->where('version_id', $course->version_id)
            ->where('section_order', '>', $course->section_order)
            ->get();

        \DB::transaction(function () use ($courses, $course) {
            foreach($courses as $c)
            {
                $c->section_order -= 1;
                $c->save();
            }
            PersonnelCourse::where('course_id', $course->id)->delete();
            $course->delete();
        });

        $semesterCourses = Semester::find(app()->currentSemester->id)
            ->courses
            ->map(fn($c) => $c->setAppends(['lecturer', 'assistant']));

        // return redirect()->route('course.appointment')->with('status', ['title' => 'Deleted successfully']);
        return response()->json(['type' => 'success', 'title' => 'Deleted!', 'text' =>  'Your file has been deleted. haha', 'appointments' => $semesterCourses]);
    }
} 