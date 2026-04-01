<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\PersonnelAppointment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class ScholarshipOfficeController extends Controller
{
    public function students()
    {
        if (Gate::denies('scholarship_office') && Gate::denies('student_affairs')) {
             abort(403);
        }

        $query = request()->input('query');

        // Collect filters from request
        $filters = collect();
        if (request()->has('filters') && request()->input('filters') !== '') {
            $filters = Str::of(request()->input('filters'))
                ->explode('|')
                ->map(fn($v) => str_replace(':', '=', trim($v))) // Trim spaces to avoid weird issues
                ->filter(); // Remove empty values
            // dd($filters);
        }

	$depIds = \App\Models\Department::pluck('id');
	if (!empty($depIds)) {
            $departmentFilter = "department_id IN [". collect($depIds)->join(',') ."]";//collect($depIds)->map(fn($id) => "department_id={$id}")->implode(' OR ');
            $filters->push("({$departmentFilter})");

           //dd( $filters);
        }

        $sort = request()->get('sort');
        $sorts = collect($sort)->filter()->map(fn($v, $k) => "{$k}:{$v}")->values()->toArray();

        // Apply filters to MeiliSearch
        $students = Student::search($query, function (\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters, $sorts) {
            $options['filter'] = $filters;
            $options['sort'] = $sorts;
            return $index->rawSearch($query, $options);
        })->paginate(20);

        // dd( $students);

        $students = $students->appends(request()->except('page'));

        // Convert filters into an associative array
        $filters_array = Arr::collapse(collect($filters)->map(fn($f) => Str::of($f)->explode('='))->toArray());
        $filters = [];
        for ($i = 0, $lim = count($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = $filters_array[$i + 1] ?? null;
        }

        $studyPrograms = StudyProgram::select('id', 'name', 'name_en', 'type')
            ->orderBy('type')
            ->get();

        if (request()->getMethod() == 'POST') {
            return view('scholarship_office.students.student_list')->with(['students' => $students]);
        }

        return view('scholarship_office.students.index', compact('students', 'query', 'filters', 'studyPrograms'));
    }
}
