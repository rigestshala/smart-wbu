<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\AdmissionApplicationMail;
use App\Models\AdmissionApplication;
use App\Models\AdmissionScholarshipType;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationProcess\StudentVisitRequestMail;
use App\Mail\RegistrationProcess\NewApplicationReceived;
use App\Mail\RegistrationProcess\ScholarshipApplicationMail;

class AdmissionApplicationController extends Controller
{
    public function getPrograms()
    {
        $order_b = [33, 27, 28, 22, 15, 26, 18, 7, 35, 36, 34, 43];
        $order_m = [38, 30, 9, 41, 42, 5, 6, 17, 16, 31, 37, 39, 40];

        $order = array_merge($order_b, $order_m);

        $studyPrograms = StudyProgram::active()->orderById($order)->get();

        $nameMap = [
            22 => 'Drejtësi <em>(5 vite)</em>',
            34 => 'Financë Kontabilitet <em>(Program i ri)</em>',
        ];

        $studyPrograms = $studyPrograms->map(function ($sp) use ($nameMap) {
            $sp->setAttribute('name', $nameMap[$sp->id] ?? $sp->name);
            if ($sp->type == 'bachelor') $sp->setAttribute('name', \Str::after($sp->name, 'Bachelor në'));
            return $sp;
        });
        return \Response::json($studyPrograms->toJson());
    }


    public function getScholarships()
    {
        $student_scholarships = AdmissionScholarshipType::where('active', true)->get();

        return \Response::json($student_scholarships->toJson());
    }


    public function createApplication(Request $request)
    {
        $validationRules = [
            'name' => 'required|min:1|max:255',
            'surname' => 'required|min:1|max:255',
            'city' => 'required|min:1|max:255',
            'school' => 'required|min:1|max:255',
            'average' => 'required|numeric',
            'program_ids' => 'required|array|min:1',
            'phone' => 'required|min:1|max:255',
            'email' => 'required|email',
        ];

        $validator = \Validator::make($request->all(), $validationRules);

        if (!$validator->passes()) {
            $errorMessage = collect([
                'message' => 'Aplikimi nuk u krye dot!',
                'errors' => $validator->errors()
            ]);

            return response()->json($errorMessage->toJson(), 400);
        }

        // Modify the name, surname, and city to have the first letter in uppercase
        $name = ucfirst($request->input('name'));
        $surname = ucfirst($request->input('surname'));
        $city = ucfirst($request->input('city'));

        $applicationData = $request->input();
        $applicationData['name'] = $name;
        $applicationData['surname'] = $surname;
        $applicationData['city'] = $city;

        $application = AdmissionApplication::create($applicationData);
        $application->status = 'waiting'; //only for search index purpose
        $application->save();

        $emailsToNotify = config('notify.new_application_received');
        // Mail::to(...$emailsToNotify)->send(new AdmissionApplicationMail());

        // Send the new application received email
        Mail::mailer('admission')->bcc($emailsToNotify)->send(new NewApplicationReceived($application));

        if ($request->input('visit')) {
            $emailToNotify = config('notify.student_visit_request');
            
            // Send the visit request email
            // Mail::mailer('bis')->to($emailToNotify)->send(new StudentVisitRequestMail($application));
        }

        $program_ids = $request->input('program_ids');
        $application->admissionStudyPrograms()->attach($program_ids);

        $scholarship_ids = $request->input('scholarship_ids');
        $application->admissionScholarships()->attach($scholarship_ids);

        if ($application->scholarships) {
            $emailsToNotify = config('notify.scholarship_application');
            
            // Send the scholarship application email
            // Mail::to(...$emailsToNotify)->send(new ScholarshipApplicationMail($application));
        }

        return response()->json(['success' => 'Aplikimi u krye me sukses!']);
    }
}
