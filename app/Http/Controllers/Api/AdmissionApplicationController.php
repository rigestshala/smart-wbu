<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionApplication;
use App\Models\StudyProgram;
use App\Jobs\RegistrationProcess\SendNewApplicationEmail;
use App\Jobs\RegistrationProcess\SendStudentVisitRequestEmail;
use App\Jobs\RegistrationProcess\SendScholarshipApplicationEmail;
use App\Jobs\RegistrationProcess\SendAdmissionConfirmationEmail;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Validation\Rule;

class AdmissionApplicationController extends Controller
{
    public function getPrograms()
    {
        $order_b = [27, 28, 33, 34, 22, 44, 26, 7, 18, 35, 36];

        $order_m = [38, 30, 9, 41, 42, 5, 6, 17, 16, 31, 37, 39, 40, 45];

        $order = array_merge($order_b, $order_m);

        $activeStudyPrograms = StudyProgram::active()->orderById($order)->get();

        // Define the IDs of study programs to exclude
        $excludedStudyProgramIds = [4, 15, 45];
    
        // Filter out the excluded study programs
        $studyProgramsToShow = $activeStudyPrograms->filter(function ($sp) use ($excludedStudyProgramIds) {
            return !in_array($sp->id, $excludedStudyProgramIds);
        });

        $nameMap = [
            22 => 'Drejtësi <em>(5 vjecar)</em>',
            34 => 'Financë Kontabilitet',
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
        $studentScholarships = Scholarship::active()->get();

        return \Response::json($studentScholarships->toJson());
    }


    public function createApplication(Request $request)
    {
        $validationRules = [
            'name' => 'required|min:1|max:100',
            'surname' => 'required|min:1|max:100',
            'city' => 'required|min:1|max:100',
            'school' => 'required|min:1|max:100',
            'average' => 'required|numeric|min:0|max:100',
            'program_ids' => 'required|array|min:1',
            'phone' => 'required|min:1|max:20',
            'email' => 'required|email',
        ];

        // dd($request->input());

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
        // SendNewApplicationEmail::dispatch($application);

        // if ($request->input('visit')) {
        //     SendStudentVisitRequestEmail::dispatch($application);
        // }

        $program_ids = $request->input('program_ids');
        $application->admissionStudyPrograms()->attach($program_ids);

        $scholarship_ids = $request->input('scholarship_ids');
        $application->admissionScholarships()->attach($scholarship_ids);

        // if ($application->scholarships) {
        //     SendScholarshipApplicationEmail::dispatch($application);
        // }

        // SendAdmissionConfirmationEmail::dispatch($application, $application->studyPrograms, $application->scholarships);

        return response()->json(['success' => 'Aplikimi u krye me sukses!']);
    }


    public function createApplicationFromNewWeb(Request $request)
    {
        $validationRules = [
            'firstName' => 'required|min:1|max:100',
            'lastName' => 'required|min:1|max:100',
            'city' => 'nullable|min:1|max:100',
            'school' => 'required|min:1|max:100',
            'average' => 'required|numeric|min:0|max:100',
            'selectedPrograms' => 'required|array|min:1',
            'phone' => 'required|min:1|max:20',
            'email' => 'required|email',
            'isForeigner' => 'required|boolean',
            'passportFile' => [
                Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],
            'photoFile' => [
                Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],
            'highSchoolDiplomaFile' => [
                Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],
            'academicTranscriptFile' => [
                Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],
            'motivationLetterFile' => [
                Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],

            'recommendationLetterFile' => [
                // Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'array', 'max:2'
            ],
            'recommendationLetterFile.*' => [
                // Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],

            'additionalDocumentsFile' => [
                // Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'array', 'max:5'
            ],
            'additionalDocumentsFile.*' => [
                // Rule::requiredIf(fn () => $request->input('isForeigner') == true),
                'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096',
            ],
        ];

        
        // Validate the request
        $validatedData = $request->validate($validationRules);
        
        // Capitalize the first letter of the name, surname, and city
        $validatedData['name'] = ucfirst($validatedData['firstName']);
        $validatedData['surname'] = ucfirst($validatedData['lastName']);
        $validatedData['city'] = ucfirst($validatedData['city'] ?? '');
        $validatedData['is_albanian'] = !$validatedData['isForeigner'];

        // Create the application
        $application = new AdmissionApplication($validatedData);
        $application->status = 'waiting'; // only for search index purposes
        $application->save();


        $documents = [];
        $storeDir    = 'admissions';
        $singleFiles = [
            'passportFile',
            'photoFile',
            'highSchoolDiplomaFile',
            'academicTranscriptFile',
            'motivationLetterFile',
        ];

        foreach ($singleFiles as $key) {
            if ($request->hasFile($key)) {
                $file     = $request->file($key);
                $filename = $application->id . '_' . $key . '.' . $file->getClientOriginalExtension();
                $path     = $file->storeAs($storeDir, $filename, 'public');
                $documents[$key] = $path;                           // e.g. admissions/1234_passportFile.pdf
            }
        }

        // ◾ Up to two recommendation letters
        if ($request->hasFile('recommendationLetterFile')) {
            $documents['recommendationLetterFile'] = [];

            foreach ($request->file('recommendationLetterFile') as $i => $file) {
                $filename = $application->id . "_recommendationLetterFile_{$i}." . $file->getClientOriginalExtension();
                $path     = $file->storeAs($storeDir, $filename, 'public');
                $documents['recommendationLetterFile'][] = $path;
            }
        }

        if ($request->hasFile('additionalDocumentsFile')) {
            $documents['additionalDocumentsFile'] = [];

            foreach ($request->file('additionalDocumentsFile') as $i => $file) {
                $filename = $application->id . "_additionalDocumentsFile_{$i}." . $file->getClientOriginalExtension();
                $path = $file->storeAs($storeDir, $filename, 'public');
                $documents['additionalDocumentsFile'][] = $path;
            }
        }

        $application->documents = $documents;
        $application->save();

        // Dispatch the job to send the new application received email
        try {
            SendNewApplicationEmail::dispatch($application);
        } catch (\Exception $e) {
            // Log the error message if needed
            \Log::error('Failed to dispatch SendNewApplicationEmail job: ' . $e->getMessage());
        }

        $program_ids = $validatedData['selectedPrograms'];
        $application->admissionStudyPrograms()->attach($program_ids);

        return response()->json(['success' => 'Aplikimi u krye me sukses!']);
    }


    public function showDocuments(AdmissionApplication $application)
    {
        $documents = $application->documents ?? [];

        return view('admissions.application_docs', [
            'application' => $application,
            'documents' => $documents,
        ]);
    }

    

    public function createScholarshipApplication(Request $request)
    {
       
        $validationRules = [
            'firstName' => 'required|min:1|max:100',
            'lastName' => 'required|min:1|max:100',
            'city' => 'nullable|min:1|max:100',
            'school' => 'required|min:1|max:100',
            'average' => 'required|numeric|min:0|max:100',
            'selectedProgram1' => 'required',
            'selectedProgram2' => 'nullable',
            'phone' => 'nullable',
            'email' => 'required|email',
            'selectedScholarship' => 'required',
            'isForeigner' => 'required|boolean',
            'request' => 'required',
        ];

        // Validate the request
        $validatedData = $request->validate($validationRules);

        // Capitalize the first letter of the name, surname, and city
        $validatedData['first_name'] = ucfirst($validatedData['firstName']);
        $validatedData['last_name'] = ucfirst($validatedData['lastName']);
        $validatedData['city'] = ucfirst($validatedData['city'] ?? '');
        $validatedData['is_albanian'] = !$validatedData['isForeigner'];
        $validatedData['school_name'] = $validatedData['school'];
        $validatedData['school_average'] = $validatedData['average'];
        $validatedData['interested_program_ids'] = $validatedData['selectedProgram1'];
        if (!empty($validatedData['selectedProgram2'])) {
            $validatedData['interested_program_ids'] .= ',' . $validatedData['selectedProgram2'];
        }
        $validatedData['interested_scholarship'] = $validatedData['selectedScholarship'];
        $validatedData['applicant_message'] = $validatedData['request'];

        // Create the application
        ScholarshipApplication::create($validatedData);

        return response()->json(['success' => 'Aplikimi u krye me sukses!']);
    }
}
