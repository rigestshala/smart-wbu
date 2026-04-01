<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Support\Arr;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Services\WBU\TranscriptManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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

    public function showStudent(Request $request, Student $student){
        // Retrieve the last academic year fee with a valid official amount
        $lastAcademicYearFee = $student->fees()
            ->where('official_amount', '>', 0)
            ->orderByDesc('year_id')
            ->first();

        if ($student->status == 'ongoing' && is_null($student->currentYearFee)) {
            if ($lastAcademicYearFee !== null) {
                // Calculate the new scholarship amount based on the higher of discount_percent and scholarship_percent
                $newScholarshipPercent = max($lastAcademicYearFee->discount_percent, $lastAcademicYearFee->scholarship_percent);
                $newScholarshipAmount = ($newScholarshipPercent / 100) * $lastAcademicYearFee->official_amount;
    
                $student->currentYearFee()->create([
                    'year_id' => app('currentAcademicYear')->id,
                    'scholarship_percent' => $newScholarshipPercent,
                    'scholarship_amount' => $newScholarshipAmount,
                    'official_amount' => $lastAcademicYearFee->official_amount,
                    'total_amount' => $lastAcademicYearFee->official_amount - $newScholarshipAmount,
                    'remaining_amount' => $lastAcademicYearFee->official_amount - $newScholarshipAmount,
                ]);
            } else {
                // Create a new fee for the current academic year with default values
                $student->currentYearFee()->create([
                    'year_id' => app('currentAcademicYear')->id,
                    'scholarship_percent' => $student->scholarship_percent,
                    'scholarship_amount' => ($student->scholarship_percent / 100) * $student->program_fee,
                    'official_amount' => $student->program_fee,
                    'total_amount' => $student->program_fee - ($student->scholarship_percent / 100) * $student->program_fee,
                    'remaining_amount' => $student->program_fee - ($student->scholarship_percent / 100) * $student->program_fee,
                ]);
            }
        }

        $student = $student->fresh();

        // $client = new Client();
        // $response = $client->get($url);
        // $jsonData = $response->getBody();

        // $studentData = json_decode($jsonData, true);

        $currency = $student->reg_date > '2024-07-01' ? 'ALL' : 'Euro';

        return view('finance.students.showAxiosApi', compact('student', 'lastAcademicYearFee', 'currency'));
    }

    public function updateStatus(Student $student)
    {
        if ($student->status !== 'ongoing') {
            return response()->json(['type' => 'error', 'title' => 'Unauthorized action']);
        }
    
        $currentSemesterId = app('currentSemester')->id;
    
        if (is_null($student->currentSemesterPayment)) {
            $student->currentSemesterPayment()->create([
                'semester_id' => $currentSemesterId,
                'payment_status' => true,
            ]);
        } else {
            $student->currentSemesterPayment->update([
                'payment_status' => !$student->currentSemesterPayment->payment_status,
            ]);
        }
    
        return response()->json(['type' => 'success', 'title' => 'Updated successfully']);
    }


    public function editScholarship(Student $student)
    {
        $scholarships = Scholarship::active()->orderByDesc('percentage')->get();

        $currency = $student->reg_date > '2024-07-01' ? 'ALL' : 'Euro';
    
        return view('finance.students.scholarship_edit', compact('student', 'scholarships', 'currency'));
    }

    public function updateScholarshipPercent(Request $request, Student $student)
    {
        if ($student->status !== 'ongoing') {
            return response()->json(['type' => 'error', 'title' => 'Unauthorized action']);
        }

        $request->validate([
            'scholarship_id' => [
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('scholarship_percent') != 0 && empty($value)) {
                        $fail('The scholarship_id field is required when scholarship_percent is not 0.');
                    }
                },
            ],
            'scholarship_percent' => 'required|numeric|min:0|max:100',
            'scholarship_amount' => ['required', 'numeric', 'min:0', 'max:'.$student->program_fee],
        ]);

        $scholarshipId = $request->input('scholarship_id');
        $scholarshipPercent = $request->input('scholarship_percent');
        $scholarshipAmount = $request->input('scholarship_amount');
        $toBePaid = $student->program_fee - $scholarshipAmount;

        if ($student->courses->isEmpty()) {
            $student->update([
                'scholarship_id' => $scholarshipId,
                'scholarship_percent' => $scholarshipPercent ? $scholarshipPercent : 0,
                'scholarship_amount' => $scholarshipAmount ? $scholarshipAmount : 0,
                'calculated_fee' => $toBePaid
            ]);
        }

        $student->currentYearFee()->update([
            'scholarship_percent' => $scholarshipPercent ? $scholarshipPercent : 0,
            'scholarship_amount' => $scholarshipAmount ? $scholarshipAmount : 0,
            'official_amount' => $student->program_fee,
            'total_amount' => $toBePaid,
            'remaining_amount' => $toBePaid,
        ]);

        return redirect()->route('finance.student.show', $student)->with('status', ['type' => 'success', 'title' => 'Successfully updated!']);
    }

    public function suspendStudent(Request $request, Student $student)
    {
        $user = $student->user;
        $suspensionMessage = $request->input('suspensionMessage');
    
        if (!$user->is_student || $student->status !== 'ongoing') {
            return response()->json(['type' => 'error', 'title' => 'Unauthorized action']);
        }
        
        $user->active = $suspensionMessage ? false : true;
        $student->suspended = $suspensionMessage ? true : false;
    
        if ($suspensionMessage) {
            $user->suspendedMessage()->create([
                'user_id' => $user->id,
                'text' => $suspensionMessage
            ]);
        } else {
            $user->suspendedMessage()->delete();
        }
    
        $user->save();
        $student->save();
    
        return response()->json(['type' => 'success', 'title' => 'Updated successfully']);
    }
    

    public function studentTranscriptt(Student $student)
    {
        $url = '' . $student->number;

        $client = new Client();
        $response = $client->get($url);
        $jsonData = $response->getBody();

        $data = json_decode($jsonData, true);

        $transcriptData = $data['transcript'];
        
        $failedCourses = collect($transcriptData['semesters'])
            ->values()
            ->map(fn($s) => collect($s)->only(['name', 'name_sh','semester_id', 'courses']))
            ->transform(fn($s) => $s->put('all_courses', collect($s->get('courses'))->flatten(1)))
            ->map(function($s){
                return $s->get('all_courses')->map(function($c) use ($s){
                    $c['semester_id'] = $s->get('semester_id');
                    return $c;
                });
            })
            ->flatten(1)
            ->groupBy('code')
            ->map(fn($courses) => $courses->where('semester_id', collect($courses)->max('semester_id'))->first())
            ->filter(fn($c) => !collect(['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'S'])->contains($c['grade_letter']));

        $lastSemester = array_slice($transcriptData['semesters'], -1);

        $lastSemester = Arr::collapse($lastSemester);

        return view('finance.students.transcript', compact('student', 'transcriptData', 'failedCourses', 'lastSemester'));
    }

    public function studentTranscript(Student $student)
    {
        
        if (Auth::user()->is_student) {
            if (Auth::user()->person_id !== $student->id) {
                abort(403);
            }
        }

        if (Auth::user()->is_advisor && !Auth::user()->is_department_head) {
            $studentIds = Auth::user()->person->students->where('status', 'ongoing')->pluck('id');
            if (!$studentIds->contains($student->id)) {
                abort(403);
            }
        }

        if (
            Gate::denies('student') &&
            Gate::denies('finance') &&
            Gate::denies('chancellor') &&
            Gate::denies('vice_rector') &&
            Gate::denies('academic_advisor') &&
            Gate::denies('student_affairs') &&
            Gate::denies('department_head')
        ) {
            abort(403);
        }

        $transcript = (new \App\Services\WBU\TranscriptManager)->getTranscript($student, 'detailed');

        $transcriptData = $transcript->getTranscriptData();
        $transcriptTotals = $transcript->getTranscriptTotals();
        // dd($transcriptData);
        $failedCourses = $transcriptData
            ->pluck('grades')
            ->flatten(1)
            ->groupBy('courseCode')
            ->map(fn($grades) => $grades->sortByDesc('id')->first())
            ->filter(fn($grade) => !$grade['evaluation']['passed']);

        return view('finance.students.transcript_new', compact('student', 'transcriptData', 'transcriptTotals', 'failedCourses'));
    }


        public function studentSpecialTranscript(Student $student)
    {
        \DB::statement('SET search_path TO grade_history, public');

        if (Auth::user()->is_student) {
            if (Auth::user()->person_id !== $student->id) {
                abort(403);
            }
        }

        if (Auth::user()->is_advisor && !Auth::user()->is_department_head) {
            $studentIds = Auth::user()->person->students->where('status', 'ongoing')->pluck('id');
            if (!$studentIds->contains($student->id)) {
                abort(403);
            }
        }

        if (
            Gate::denies('student') &&
            Gate::denies('finance') &&
            Gate::denies('chancellor') &&
            Gate::denies('vice_rector') &&
            Gate::denies('academic_advisor') &&
            Gate::denies('student_affairs') &&
            Gate::denies('department_head')
        ) {
            abort(403);
        }

        $transcript = (new \App\Services\WBU\TranscriptManager)->getTranscript($student, 'detailed');

        $transcriptData = $transcript->getTranscriptData();
        $transcriptTotals = $transcript->getTranscriptTotals();
        // dd($transcriptData);
        $failedCourses = $transcriptData
            ->pluck('grades')
            ->flatten(1)
            ->groupBy('courseCode')
            // ->get('HSM 105')
            // ->pluck('evaluation')
            // ->dd()
            ->map(fn($grades) => $grades->sortByDesc('id')->first())
            ->filter(fn($grade) => !$grade['evaluation']['passed']);

        return view('finance.students.transcript_special', compact('student', 'transcriptData', 'transcriptTotals', 'failedCourses'));
    }
}
