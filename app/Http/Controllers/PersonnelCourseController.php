<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semester;
use App\Models\Personnel;
use App\Models\Course;
use App\Models\CourseDefinition;
use App\Models\CourseDefinitionVersion;
use App\Models\PersonnelCourse;
use MeiliSearch\Client;

use function PHPUnit\Framework\throwException;

class PersonnelCourseController extends Controller
{
    private $searchQuery;

    public function __construct()
    {
        $this->searchQuery = request()->input('query');
    }

    public function index()
    {
        $courses = CourseDefinition::query()
            ->with('lastVersion')
            ->orderBy('code')
            ->get()
            ->map(fn($v) => $v->lastVersion);

        $courseVersions = CourseDefinitionVersion::select('id', 'code', 'start_year', 'name')->get();

        $semesterCourses = $this->getSemesterCourses();

        $lecturers = Personnel::all();
        // $lecturers = Personnel::all()->map(function ($pesonnel){
        //     if($pesonnel->hasActiveAppointment){
        //         return $pesonnel;
        //     }
        // });
    //     $lecturers = Personnel::with(['appointments' => function ($query) {
    //         $query->where('is_active', true);
    //     }]
    // )->get();

        // dd($lecturers);

        return view('personnel.course_appointment.course_appointment', compact('courses', 'semesterCourses', 'courseVersions', 'lecturers'));
    }

    public function search()
    {
        return response()->json(['appointments' => $this->getSemesterCourses()]);
    }

    /**
     * Store a new Course in the database.
     */
    public function store(Request $request)
    {
        $courseVersionId = $request->input('course_version_id');
        $lecturer_id = $request->input('lecturer_id');
        $assistant_id = $request->input('assistant_id');

        $request->validate([
            'course_version_id' => 'required',
            'lecturer_id' => 'required',
        ]);

        $course = $this->createNewCourse($courseVersionId);
 
        $data = [];
        $data[] = ['course_id' => $course->id, 'personnel_id' => $lecturer_id, 'role_type' => 'lecturer'];

        if($assistant_id)
        {
            $data[] = ['course_id' => $course->id, 'personnel_id' => $assistant_id, 'role_type' => 'assistant'];
        }
       
        PersonnelCourse::insert($data);
        $course->searchable();

        return response()->json(['status' => 'success', 'title' => 'Added successfully', 'appointments' => $this->getSemesterCourses()]);
    }

    private function getSemesterCourses()
    {
        if($this->searchQuery == ''){
            return Course::where('semester_id', app()->currentSemester->id)
                ->orderByDesc('id')
                ->get()
                ->map(fn($c) => $c->toSearchableArray());
        }

        return Course::search($this->searchQuery)
            ->where('semester_id', app()->currentSemester->id)
            ->orderBy('id', 'desc')
            ->take(9999)
            ->raw()['hits'];
            //->get(); //->map(fn($c) => $c->setAppends(['lecturer', 'assistant', 'startYear']));
    }

    private function createNewCourse($courseVersionId)
    {
        $sectionOrderCount = Course::select('version_id')
            ->where('semester_id', app()->currentSemester->id)
            ->where('version_id', $courseVersionId)
            ->whereNull('deleted_at')
            ->max('section_order');
        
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
                'text' => "Has students registered!",
                'appointments' => $this->getSemesterCourses(),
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
                $c->searchable();
            }
            PersonnelCourse::where('course_id', $course->id)->delete();
            $course->unsearchable();
            $course->delete();
        });

        return response()->json(['type' => 'success', 'title' => 'Deleted!', 'text' =>  'Your file has been deleted.', 'appointments' => $this->getSemesterCourses()]);
    }
} 