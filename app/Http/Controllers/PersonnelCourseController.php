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

    private $currentSemester = 67;
    public function index()
    {
        
        $courses = CourseDefinition::query()
            ->with('lastVersion')
            ->orderBy('code')
            ->get()
            ->map(fn($v) => $v->lastVersion);

        $courseVersions = CourseDefinitionVersion::select('id', 'code', 'start_year', 'name')->get();
        
        $semesterCourses = Semester::find(67)->courses;

        $lecturers = Personnel::all();

        return view('personnel.course_appointment', compact('courses', 'semesterCourses', 'courseVersions', 'lecturers'));
    }

    public function store(Request $request)
    {
        $courseVersionId = $request->input('course_version_id');
        $lecturer_id = $request->input('lecturer_id');
        $assistant_id = $request->input('assistant_id');

        $course = $this->createNewCourse($courseVersionId);

        $data = [];
        $data[] = ['course_id' => $course->id, 'personnel_id' => $lecturer_id, 'role_type' => 'lecturer'];

        if($assistant_id)
        {
            $data[] = ['course_id' => $course->id, 'personnel_id' => $assistant_id, 'role_type' => 'assistant'];

        }
        
        PersonnelCourse::insert($data);
       
        return redirect()->back();
    }

    private function createNewCourse($courseVersionId)
    {
        $sectionOrderCount = Course::select('version_id')
            ->where('semester_id', $this->currentSemester)
            ->where('version_id', $courseVersionId)
            ->max('section_order');
        
        $courseVersion = CourseDefinitionVersion::firstWhere('id', $courseVersionId);

        $course = new Course();
        $course->semester_id = $this->currentSemester;
        $course->department_id = $courseVersion->department_id;
        $course->code = $courseVersion->code;
        $course->name = $courseVersion->name;
        $course->name_en = $courseVersion->name_en;
        $course->lecture_hour_per_week = $courseVersion->lecture_hour_per_week;
        $course->seminar_hour_per_week = $courseVersion->seminar_hour_per_week;
        $course->lab_hour_per_week = $courseVersion->lab_hour_per_week;
        $course->credit = $courseVersion->credit;
        $course->ects = $courseVersion->ects;
        $course->version_id = $courseVersion->id;
        $course->section_order = $sectionOrderCount + 1;

        $course->save();
        return $course;
    }

    public function destroy(Course $course)
    {
        if($course->students->isNotEmpty()){
            return redirect()->route('course.appointment')
            ->with('status', [
                'type' => 'error', 
                'title' => 'Action not completed!', 
                'text' => "This course has students registered!"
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

        return redirect()->route('course.appointment')->with('status', ['title' => 'Deleted successfully']);
    }
} 