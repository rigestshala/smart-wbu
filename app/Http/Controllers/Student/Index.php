<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use App\Models\Student;
use App\Models\StudyProgram;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class Index extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }
        $query = request()->input('query');
        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));

        $sort = request()->get('sort');

        $sorts = collect($sort)->filter()->map(fn($v, $k) => "{$k}:{$v}")->values()->toArray();

        // dd($query, $filters);

        $students = Student::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters, $sorts) {
            $options['filter'] = $filters;
            $options['sort'] = $sorts;
            return $index->rawSearch($query, $options);
        })
        ->paginate(20);
        $students = $students->appends(request()->except('page'));


        //Makes an asoc array with query filters.
        $filters_array = Arr::collapse($filters->map(fn($f) => Str::of($f)->explode('=')->toArray()));

        //Makes new array with odd elemets as keys and even elements as values.
        $filters = array();
        for ($i = 0, $lim = sizeof($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = isset($filters_array[$i + 1]) ? $filters_array[$i + 1]: null;
        }

        $studyPrograms = StudyProgram::select('id', 'name', 'name_en', 'type')->orderBy('type')->get();

        if(request()->getMethod() == 'POST'){
            return view('students.components.student-list')->with(['students' => $students]);
        }

        return view('students.index', compact('students', 'query', 'filters', 'studyPrograms'));
    }
}
