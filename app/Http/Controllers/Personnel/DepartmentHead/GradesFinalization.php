<?php

namespace App\Http\Controllers\Personnel\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PersonnelAppointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradesFinalization extends Controller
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

        $depHeadRoleId = DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_head')
            ->first()?->id;

        $appointment = PersonnelAppointment::active()
            ->where('personnel_id', $authPerson->id)
            ->where('personnel_role_id', $depHeadRoleId)
            ->first();

        $departmentId = $appointment->schoolUnit->department->id;

        $semesterCourses = Course::select('id', 'code', 'name', 'section_order', 'grades_finalized', 'is_locked')
            ->where('semester_id', app('currentSemester')->id)
            ->where('department_id', $departmentId)
            ->has('students')
            ->orderBy('code', 'asc')
            ->get();

        $totalCourses = $semesterCourses->count();
        $finalizedCourses = $semesterCourses->where('grades_finalized', true)->count();
        $notFinalizedCourses = $totalCourses - $finalizedCourses;

        $finalizedPercentage = ($finalizedCourses / $totalCourses) * 100;
        $notFinalizedPercentage = ($notFinalizedCourses / $totalCourses) * 100;

        $data = [number_format($finalizedPercentage, 2), number_format($notFinalizedPercentage, 2)];

        return view('personnel.department_head.grades_finalization', compact('semesterCourses', 'data'));
    }
}