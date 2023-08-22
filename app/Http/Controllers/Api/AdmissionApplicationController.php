<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionApplication;
use App\Models\AdmissionScholarshipType;
use App\Models\StudyProgram;
use App\Jobs\RegistrationProcess\SendNewApplicationEmail;
use App\Jobs\RegistrationProcess\SendStudentVisitRequestEmail;
use App\Jobs\RegistrationProcess\SendScholarshipApplicationEmail;
use App\Jobs\RegistrationProcess\SendAdmissionConfirmationEmail;

class AdmissionApplicationController extends Controller
{
    public function getPrograms()
    {
        $order_b = [22, 27, 28, 33, 34, 44, 26, 7, 18, 35, 36];
        $order_m = [38, 30, 9, 41, 42, 5, 6, 17, 16, 31, 37, 39, 40];

        $order = array_merge($order_b, $order_m);

        $activeStudyPrograms = StudyProgram::active()->orderById($order)->get();

        // Define the IDs of study programs to exclude
        $excludedStudyProgramIds = [4, 15];
    
        // Filter out the excluded study programs
        $studyProgramsToShow = $activeStudyPrograms->filter(function ($sp) use ($excludedStudyProgramIds) {
            return !in_array($sp->id, $excludedStudyProgramIds);
        });

        $nameMap = [
            22 => 'Drejtësi <em>(5 vjecar)</em>',
            34 => 'Financë Kontabilitet',
            44 => 'Shkenca Komunikimi (Gazetari dhe Komunikim Multimedial)',
            35 => 'Programim në Web <em>(2 vjecar)</em>',
            36 => 'Multimedia dhe Dizajn Grafik <em>(2 vjecar)</em>',
        ];

        $studyPrograms = $studyProgramsToShow->map(function ($sp) use ($nameMap) {
            $sp->setAttribute('name', $nameMap[$sp->id] ?? $sp->name);
            if ($sp->type == 'bachelor') $sp->setAttribute('name', \Str::after($sp->name, 'Bachelor në'));
            return $sp;
        });
        return \Response::json($studyPrograms->toJson());
    }


    public function getScholarships()
    {
        $studentScholarships = AdmissionScholarshipType::where('active', true)->get();

        return \Response::json($studentScholarships->toJson());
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
                'message' => 'Aplikimi nuk u krye!',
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

        // Dispatch the job to send the new application received email
        SendNewApplicationEmail::dispatch($application);

        if ($request->input('visit')) {
            SendStudentVisitRequestEmail::dispatch($application);
        }

        $program_ids = $request->input('program_ids');
        $application->admissionStudyPrograms()->attach($program_ids);

        $scholarship_ids = $request->input('scholarship_ids');
        $application->admissionScholarships()->attach($scholarship_ids);

        if ($application->scholarships) {
            SendScholarshipApplicationEmail::dispatch($application);
        }

        SendAdmissionConfirmationEmail::dispatch($application, $application->studyPrograms, $application->scholarships);

        return response()->json(['success' => 'Aplikimi u krye me sukses!']);
    }
}
