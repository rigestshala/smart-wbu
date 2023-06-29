<?php

namespace App\Http\Controllers\Personnel\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CurriculaDefinitionVersionCourse;
use App\Models\PersonnelAppointment;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Curriculums extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(StudyProgram $program)
    {
        $programId = $program->id;
        $authPerson = Auth::user()->person;

        $depHeadRoleId = DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_head')
            ->first()?->id;

        $appointment = PersonnelAppointment::active()
            ->where('personnel_id', $authPerson->id)
            ->where('personnel_role_id', $depHeadRoleId)
            ->first();

        $programs = $appointment->schoolUnit->department->studyPrograms;

        $programExists = $programs->contains('id', $program->id);
        if (!$programExists) {
            abort(403);
        }

        $semester_count = $program->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;

        $semesterCourses = $program->curricula->courses->sortBy('code')->groupBy('pivot.semester');

        return view('personnel.department_head.curriculums', compact('program', 'programId', 'programs', 'semester_count', 'semesterCourses', 'semesters'));
    }
}