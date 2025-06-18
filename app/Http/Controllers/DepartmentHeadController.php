<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\PersonnelAppointment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\CurriculumExport;
use Maatwebsite\Excel\Facades\Excel;

class DepartmentHeadController extends Controller
{
    public function students()
    {
        if (Gate::denies('department_head')) {
            abort(403);
        }

        $authPerson = Auth::user()->person;

        $depHeadRoleId = DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_head')
            ->first()?->id;

        $appointment = PersonnelAppointment::active()
            ->where('personnel_id', $authPerson->id)
            ->where('personnel_role_id', $depHeadRoleId)
            ->firstOrFail();

        $departmentId = $appointment->schoolUnit->department?->id;

        $query = request()->input('query');

        $filters = collect();
        if (request()->has('filters') && request()->input('filters') !== '') {
            $filters = Str::of(request()->input('filters'))->explode('|');
        }
        $filters->push("department_id={$departmentId}");

        // Process each filter to replace ':' with '='
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v))->filter();

        $sort = request()->get('sort');
        $sorts = collect($sort)->filter()->map(fn($v, $k) => "{$k}:{$v}")->values()->toArray();

        $students = Student::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters, $sorts) {
            $options['filter'] = $filters;
            $options['sort'] = $sorts;
            return $index->rawSearch($query, $options);
        })
        ->paginate(20);
        $students = $students->appends(request()->except('page'));

        // Convert filters to associative array
        $filters_array = Arr::collapse($filters->map(fn($f) => Str::of($f)->explode('=')->toArray()));
        $filters = array();
        for ($i = 0, $lim = sizeof($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = isset($filters_array[$i + 1]) ? $filters_array[$i + 1] : null;
        }

        $studyPrograms = StudyProgram::select('id', 'name', 'name_en', 'type')
            ->where('department_id', $departmentId)
            ->orderBy('type')
            ->get();

        if (request()->getMethod() == 'POST') {
            return view('personnel.department_head.students.student_list')->with(['students' => $students]);
        }

        return view('personnel.department_head.students.index', compact('students', 'query', 'filters', 'studyPrograms'));
    }


    public function export_curriculum(StudyProgram $program, $startYear = null)
    {
        $semester_count = $program->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;

        $startYears = $program->curriculums()->orderByDesc('start_year')->pluck('start_year');

        if ($startYear && !in_array($startYear, $startYears->toArray())) {
            abort(403);
        }

        $programCurriculum = $startYear
            ? $program->curriculums()->where('start_year', $startYear)->first()
            : $program->curricula;

        $semesterCourses = $programCurriculum->courses->sortBy('code')->groupBy('pivot.semester');

        $electives = \DB::table('curricula_definition_version_courses')
            ->where('curricula_definition_version_id', $programCurriculum->id)
            ->whereNull('course_definition_version_id')
            ->get()
            ->groupBy('semester');

            $programName = strtolower(str_replace([' ', '/', '\\'], ['_', '-', ''], $program->name));
            $fileName = $startYear ? "{$programName}_({$startYear}).xlsx" : "{$programName}.xlsx";

        return Excel::download(new CurriculumExport($program, $startYear, $semesterCourses, $electives, $semesters), $fileName);
    }
}
