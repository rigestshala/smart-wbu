<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semester;
use App\Models\Personnel;
use App\Models\CourseDefinitionVersion;

class PersonnelCourseController extends Controller
{
    public function course_appointment()
    {
        
        $courses = CourseDefinitionVersion::distinct('code')->select('id', 'code', 'name', 'start_year')->get();

        $courseVersions = CourseDefinitionVersion::select('id', 'code', 'start_year')->get();
        
        $semesterCourses = Semester::find(67)->courses;

        $lecturers = Personnel::all();

        return view('personnel.course_appointment', compact('courses', 'semesterCourses', 'courseVersions', 'lecturers'));
    }
}
