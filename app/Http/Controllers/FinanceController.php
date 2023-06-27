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

    public function updateMultiple(Request $request)
    {
        $studentIds = $request->input('studentIds');
        $status = $request->input('status');

        $this->authorize('status.update');

        // Update the student finance statuses
        StudentFinanceStatus::whereIn('student_id', $studentIds)->update(['status' => $status]);

        // Return a response indicating success
        return response()->json(['type' => 'success', 'title' => 'All updated successfully']);
    }


    public function suspendStudent(Request $request, $studentId)
    {

        $student = Student::findOrFail($studentId);
        $user = $student->user;
        $suspensionMessage = $request->input('suspensionMessage');

        if (!$user->is_student || $student->status !== 'ongoing') {
            return response()->json(['type' => 'error', 'title' => 'Unauthorized action']);
        }

        if ($suspensionMessage != null){
            $user->active = false;
            $user->suspendedMessage()->create([
                'user_id' => $user->id,
                'text'    => $suspensionMessage
            ]);
        } else {
            $user->active = true;
            $user->suspendedMessage()->delete();
        }

        $user->save();

        // Return a response indicating success
        return response()->json(['type' => 'success', 'title' => 'Updated successfully']);
    }
}
