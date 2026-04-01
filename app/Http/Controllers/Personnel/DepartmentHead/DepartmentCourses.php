<?php

namespace App\Http\Controllers\Personnel\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PersonnelAppointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class DepartmentCourses extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $authPerson = Auth::user()->person;

        if(Gate::any(['vice_rector', 'rector', 'syllabus_committee'])){
            $departmentIds = \App\Models\Department::all()->pluck('id')->toArray();
        }
        else{
            $depHeadRoleId = DB::table('personnel_roles')->select('id')
                ->where('bis_role_key', 'bis_department_head')
                ->first()?->id;
                
            $appointment = \App\Models\PersonnelAppointment::active()
                ->where('personnel_id', $authPerson->id)
                ->where('personnel_role_id', $depHeadRoleId)
                ->firstOrFail();

            $departmentIds = [$appointment->schoolUnit->department?->id];
        }

        $studyPrograms = \App\Models\StudyProgram::whereIn('department_id', $departmentIds)->get();

        $courseVersions = \App\Models\StudyProgram::whereIn('department_id', $departmentIds)->get()
            ->map(fn($sp) => $sp->curriculums->map->courses->flatten(1)->pluck('id'))
            ->flatten();
        
        
        $semesterCourses = \App\Models\Course::query()
            ->with('lecturer', 'assistant', 'students')
            ->whereIn('version_id', $courseVersions)
            ->where('semester_id', app('currentSemester')->id)
            ->where('deleted_at', null)
            ->get()
            ->append(['name', 'translatedName', 'approvedStudents', 'syllabusChecked', 'syllabusCheckedBy'])
            ->sortBy('code');

        // $appointment = PersonnelAppointment::active()
        //     ->where('personnel_id', $authPerson->id)
        //     ->where('personnel_role_id', $depHeadRoleId)
        //     ->first();

        // $departmentId = $appointment->schoolUnit->department->id;

        // $semesterCourses = Course::query()
        //     ->where('semester_id', app('currentSemester')->id)
        //     ->where('department_id', $departmentId)
        //     // ->has('students')
        //     ->orderBy('code', 'asc')
        //     ->get();

        return view('personnel.department_head.department_courses', compact('semesterCourses'));
    }
}