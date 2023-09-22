<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use App\Models\Student;
use App\Models\StudentFinanceStatus;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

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

        foreach ($students as $student) {
            $url = 'https://bis.beder.edu.al/finance?method=get_student_data&student_id='.$student->id.'&code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd';
            $client = new Client();
            $response = $client->get($url);
            $jsonData = $response->getBody();
    
            $studentData = json_decode($jsonData, true);
            // Append the finance_status attribute to the student object
            $student->finance_status = $studentData['finance_status'];
        }


        if(request()->getMethod() == 'POST'){
            return view('finance.students.student-list')->with(['students' => $students]);
        }

        return view('finance.students.index', compact('students', 'query', 'filters'));
    
    }

    public function showStudent(Request $request, Student $student){
        
        // return view('finance.students.show', compact('student'));

        $url = 'https://bis.beder.edu.al/finance?method=get_student_data&student_id='.$student->id.'&code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd';
        $client = new Client();
        $response = $client->get($url);
        $jsonData = $response->getBody();

        $studentData = json_decode($jsonData, true);

        return view('finance.students.showAxiosApi', compact('student', 'studentData'));
    }

    public function updateStatus(Student $student){

        if ($student->status !== 'ongoing') return response()->json(['type' => 'error', 'title' => 'Unauthorized action']);

        $url = 'https://bis.beder.edu.al/finance?method=toggle_student_status&student_id='.$student->id.'&code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd';
        $client = new Client();
        $response = $client->get($url);
        $jsonData = $response->getBody();

        $studentData = json_decode($jsonData, true);

        return response()->json(['type' => 'success', 'title' => 'Updated successfully']);

        $studentFinanceStatus = StudentFinanceStatus::firstWhere('student_id', $student->id);
    
        $this->authorize('status.update', $studentFinanceStatus);
    
        $studentFinanceStatus->update(['status' => !$studentFinanceStatus->status]);
        
        return response()->json(['type' => 'success', 'title' => 'Updated successfully']);
    }

    public function updateScholarshipPercent(Request $request, Student $student)
    {
        $scholarshipPercent = $request->input('scholarship_percent');

        $student->update(['scholarship_percent' => $scholarshipPercent]);

        return response()->json(['type' => 'success', 'title' => 'Successfully updated']);
    }

    public function suspendStudent(Request $request, Student $student)
    {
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

    public function studentTranscript(Student $student)
    {
        $url = 'https://bis.beder.edu.al/transcript-info-json?code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd&student_no=' . $student->number;

        $client = new Client();
        $response = $client->get($url);
        $jsonData = $response->getBody();

        $data = json_decode($jsonData, true);

        $transcriptData = $data['transcript'];

        $lastSemester = array_slice($transcriptData['semesters'], -1);

        $lastSemester = Arr::collapse($lastSemester);

        return view('finance.students.transcript', compact('student', 'transcriptData', 'lastSemester'));
    }
}
