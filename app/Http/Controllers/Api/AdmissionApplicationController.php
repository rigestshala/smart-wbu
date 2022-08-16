<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\AdmissionApplicationMail;
use App\Models\AdmissionApplication;
use App\Models\AdmissionScholarshipType;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Mail;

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
    
        $studyPrograms= $studyPrograms->map(function($sp) use ($nameMap) {
            $sp->setAttribute('name', $nameMap[$sp->id] ?? $sp->name);
            if($sp->type == 'bachelor') $sp->setAttribute('name', \Str::after($sp->name, 'Bachelor në'));
            return $sp;
        });
        return \Response::json( $studyPrograms->toJson());
    }


    public function getScholarships()
    {
        $student_scholarships = AdmissionScholarshipType::where('active', true)->get();

        return \Response::json( $student_scholarships->toJson());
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
        
        if( !$validator->passes() )
        {
            $errorMessage = collect([
                'message' => 'Aplikimi nuk u krye dot!',
                'errors' => $validator->errors()
            ]);
    
            return response()->json($errorMessage->toJson(), 400);
        }
    
        $application = AdmissionApplication::create( $request->input() );
    
        $emailsToNotify = config('notify.create_application' );
        Mail::to( ...$emailsToNotify )->send(new AdmissionApplicationMail());
    
        $program_ids = $request->input('program_ids');
        $application->studyPrograms()->attach( $program_ids );

        $scholarship_ids = $request->input('scholarship_ids');
        $application->admissionScholarshipTypes()->attach( $scholarship_ids );
    
        return response()->json(['success' => 'Aplikimi u krye me sukses!']);
    }

}