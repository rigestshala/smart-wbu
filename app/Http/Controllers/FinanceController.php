<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use App\Models\Student;
use App\Models\StudentFinanceStatus;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function students(){

        $query = request()->input('query');
        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));

        $sort = request()->get('sort');

        $sorts = collect($sort)->filter()->map(fn($v, $k) => "{$k}:{$v}")->values()->toArray();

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

        if(request()->getMethod() == 'POST'){
            return view('finance.students.student-list')->with(['students' => $students]);
        }

        return view('finance.students.index', compact('students', 'query', 'filters'));
    
    }

    public function updateStatus(Request $request){

        $studentId = $request->input('studentId');

        $studentFinanceStatus = StudentFinanceStatus::where('student_id', $studentId)->first();
    
        $this->authorize('status.update', $studentFinanceStatus);
    
        $studentFinanceStatus->update(['status' => !$studentFinanceStatus->status]);
        
        return response()->json(['type' => 'success', 'title' => 'Updated successfully']);
    }
}
