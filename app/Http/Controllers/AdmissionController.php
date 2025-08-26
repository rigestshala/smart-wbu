<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use App\Http\Requests\AdmissionPostRequest;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class AdmissionController extends Controller
{
    public function index()
    {

        if (Gate::denies('student_affairs') && Gate::denies('admission')) {
            abort(403);
        }

        $query = request()->input('query');

        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));

        $admissions = Admission::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters) {
            $options['filter'] = $filters;
            return $index->rawSearch($query, $options);
        })
        ->orderBy('id', 'desc')
        ->paginate(20);
        
        $admissions = $admissions->appends(request()->except('page'));

        //Makes an asoc array with query filters.
        $filters_array = Arr::collapse($filters->map(fn($f) => Str::of($f)->explode('=')->toArray()));

        //Makes new array with odd elemets as keys and even elements as values.  
        $filters = array();
        for ($i = 0, $lim = sizeof($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = isset($filters_array[$i + 1]) ? $filters_array[$i + 1]: null;
        }
    
        if(request()->getMethod() == 'POST'){
            return view('admissions.components.admission-list')->with(['admissions' => $admissions]);
        }

        return view('admissions.index', compact('admissions', 'query', 'filters'));
    }

    public function applications()
    {
        $query = request()->input('query');

        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));

        $applications = AdmissionApplication::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters) {
            $options['filter'] = $filters;
            return $index->rawSearch($query, $options);
        })
        ->orderBy('id', 'desc')
        ->paginate(40);

        $applications = $applications->appends(request()->except('page'));

        //Makes an asoc array with query filters.
        $filters_array = Arr::collapse($filters->map(fn($f) => Str::of($f)->explode('=')->toArray()));

        //Makes new array with odd elemets as keys and even elements as values.  
        $filters = array();
        for ($i = 0, $lim = sizeof($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = isset($filters_array[$i + 1]) ? $filters_array[$i + 1]: null;
        }

        if(request()->getMethod() == 'POST'){
            return view('admissions.components.application-list')->with(['applications' => $applications]);
        }

        return view('admissions.applications', compact('applications', 'query', 'filters'));
    }

    public function scholarshipApplicants(){
        $applicants = ScholarshipApplication::orderByDesc('id')->get();
        return view('admissions.scholarships.applicants.index', compact('applicants'));
    }

    public function showScholarshipApplicant(ScholarshipApplication $applicant){
        // $applicants = ScholarshipApplication::orderByDesc('id')->get();
        return view('admissions.scholarships.applicants.show', compact('applicant'));
    }

    public function create($id)
    {
        // $order_b = [27, 28, 33, 34, 22, 44, 26, 7, 18, 35, 36];
        // $order_m = [38, 30, 9, 41, 42, 5, 6, 17, 16, 31, 37, 39, 40];

        $activeStudyPrograms = \App\Models\StudyProgram::with('fee')->active()->orderBy('type')->get();

        // dd($activeStudyPrograms);

        // Define the IDs of study programs to exclude
        $excludedStudyProgramIds = [4, 15];
    
        // Filter out the excluded study programs
        $studyProgramsToShow = $activeStudyPrograms->filter(function ($sp) use ($excludedStudyProgramIds) {
            return !in_array($sp->id, $excludedStudyProgramIds);
        });

        // $order = array_merge($order_b, $order_m);
        return view('admissions.create', [
            'application' => AdmissionApplication::findOrFail($id),
            'countries' => Country::all(),
            'admissionLanguages' =>  \DB::table('student_languages')->select('id', 'name')->get(),
            'scholarships' =>  Scholarship::active()->orderByDesc('percentage')->get(),
            'studyPrograms' => $studyProgramsToShow,
        ]);
    }

    public function destroy(Request $request)
    {
        $admissionApplicationId = $request->input('id');
        $admissionApplication = AdmissionApplication::findOrFail($admissionApplicationId);
        $admissionApplication->delete();

        return response()->json("Application by {$admissionApplication->name} {$admissionApplication->surname} was successfully deleted");
    }

    public function store(AdmissionPostRequest $request, AdmissionApplication $application = null)
    {
        try {
            $admission = null;
            \DB::transaction(function () use ($request, $application, &$admission) {
                $admission = $this->createAdmissionDetails($request);
    
                $this->createAdmissionLanguage($request, $admission);
    
                $this->createAdmissionHighSchool($request, $admission);
    
                $this->createAdmissionUniversity($request, $admission);
    
                $admission->status = 'waiting';
                $admission->save();
    
                if($application){
                    $application->status = 'admitted';
                    $application->save();
                }
            });

            if(request()->isJson()){
                return $admission;
            }
            return redirect()->route('admissions.index')
                ->with('status', ['type' => 'success', 'title' => 'Created successfully!']);

        } catch (\Exception $e) {
            app('sentry')->captureException($e);
            return redirect()->back()
                ->with('status', ['type' => 'error', 'title' => 'Error! Please contact IT']);
        }
    }


    private function createAdmissionDetails(AdmissionPostRequest $request)
    {
        $applicantData = $request->input();

        $applicantData['first_name'] = ucfirst($applicantData['first_name']);
        $applicantData['last_name'] = ucfirst($applicantData['last_name']);
        $applicantData['father_name'] = ucfirst($applicantData['father_name']);
        $applicantData['birthplace_district'] = ucfirst($applicantData['birthplace_district']);
        $applicantData['birthplace_municipality'] = ucfirst($applicantData['birthplace_municipality']);
        $applicantData['birthplace_city'] = ucfirst($applicantData['birthplace_city']);

        // TODO: change 'graduated_from_beder' to 'is_alumni' in migration and elsewhere
        $applicantData['graduated_from_beder'] = $request->input('is_alumni') ?? $request->input('graduated_from_beder');

        $admission = Admission::create($applicantData);

        return $admission;
    }

    private function createAdmissionLanguage(AdmissionPostRequest $request, Admission $admission)
    {
        $languageData = $request->input('language');

        if ($languageData) {
            $admission->languages()->createMany($languageData);
        }
    }

    private function createAdmissionHighSchool(AdmissionPostRequest $request, Admission $admission)
    {
        $highSchoolData = $request->input('high_school');
        $highSchoolData['admission_id'] = $admission->id;
        $highSchoolData['education_type'] = 'high school';
        
        $admission->highSchool()->create($highSchoolData);
    }

    private function createAdmissionUniversity(AdmissionPostRequest $request, Admission $admission)
    {
        $universityData = $request->input('university');
        
        if (isset($universityData['school_name'])) {
            // TODO: IMPLEMENT MASTER AS WELL
            $universityData['admission_id'] = $admission->id;
            $universityData['education_type'] = 'bachelor';
            $admission->previousUniversity()->create($universityData);
        } 
    }
}
