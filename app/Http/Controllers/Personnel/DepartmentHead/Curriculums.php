<?php

namespace App\Http\Controllers\Personnel\DepartmentHead;

use App\Http\Controllers\Controller;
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
    public function __invoke(StudyProgram $program, $startYear = null)
    {
        $programId = $program->id;
        $authPerson = Auth::user()->person;

        $depHeadRoleId = DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_head')
            ->first()?->id;

        $appointment = PersonnelAppointment::active()
            ->where('personnel_id', $authPerson->id)
            ->where('personnel_role_id', $depHeadRoleId)
            ->firstOrFail();

        $programs = $appointment->schoolUnit->department->studyPrograms;

        if (!$programs->contains('id', $program->id)) {
            abort(403);
        }

        $semester_count = $program->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;

        $startYears = $program->curriculums()->orderByDesc('start_year')->pluck('start_year');

        $programCurriculum = $program->curricula;

        if ($startYear) {
            if ( !in_array($startYear, $startYears->toArray()) ) {
                abort(403);
            }
            $programCurriculum = $program->curriculums()->where('start_year', $startYear)->first();
        }

        $semesterCourses = $programCurriculum->courses->sortBy('code')->groupBy('pivot.semester');

        $electives = \DB::table('curricula_definition_version_courses')
            ->where('curricula_definition_version_id', $programCurriculum->id)
            ->where('course_definition_version_id', null)
            ->get()
            ->groupBy('semester');

        return view('personnel.department_head.curriculums', compact('program', 'programId', 'programs', 'semester_count', 'semesterCourses', 'electives', 'semesters', 'startYears', 'startYear'));
    }
}