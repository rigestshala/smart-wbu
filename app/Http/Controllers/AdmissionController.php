<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\AdmissionPreviousEducation;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use App\Http\Requests\AdmissionPostRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class AdmissionController extends Controller
{
    public function index()
    {
        $query = request()->input('query');

        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));
        // dd(1);

        $admissions = Admission::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters) {
            $options['filter'] = $filters;
            return $index->rawSearch($query, $options);
        })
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
        ->paginate(20);
        $applications = $applications->appends(request()->except('page'));
        // dd($filters);

        // $applications = AdmissionApplication::with('studyPrograms')->limit(5)->get();
        // foreach ($applications as $key => $value) {
        //     foreach ($value->studyPrograms as $key => $value) {
        //         dd($value);
        //     }
        // }
        // dd(1);

        // $applications = AdmissionApplication::with('studyPrograms')->where('status', 'waiting')->orderBy('id', 'DESC')->paginate(20);
        // $applications = AdmissionApplication::where('status', 'waiting')->orderBy('id', 'DESC')->paginate(20);


        if(request()->getMethod() == 'POST'){
            return view('admissions.components.application-list')->with(['applications' => $applications]);
        }

        return view('admissions.applications', compact('applications'));
    }

    public function show($id)
    {
        return view('admissions.show', [
            'aplicant' => AdmissionApplication::findOrFail($id)
        ]);
    }

    public function show_application($id)
    {
        return view('admissions.show', [
            'application' => AdmissionApplication::findOrFail($id)
        ]);
    }

    public function create($id)
    {
        $order_b = [33, 27, 28, 22, 15, 26, 18, 7, 35, 36, 34, 43];
        $order_m = [38, 30, 9, 41, 42, 5, 6, 17, 16, 31, 37, 39, 40];

        $order = array_merge($order_b, $order_m);
        return view('admissions.create', [
            'application' => AdmissionApplication::findOrFail($id),
            'countries' => Country::all(),
            'admissionLanguages' =>  \DB::table('student_languages')->select('id', 'name')->get(),
            'admissionScholarships' =>  \DB::table('admission_scholarship_types')->select('id', 'name')->where('active', true)->get(),
            'studyPrograms' => StudyProgram::active()->orderById($order)->get(),
        ]);
    }

    public function destroy(Request $request)
    {
        $admissionApplicationId = $request->input('id');
        $admissionApplication = AdmissionApplication::findOrFail($admissionApplicationId);
        $admissionApplication->delete();

        return response()->json("Application by {$admissionApplication->name} {$admissionApplication->surname} was successfully deleted");
    }

    public function store(AdmissionPostRequest $request, $id, $count = 0)
    {

        // dd($request->input());
        // $this->validateAdmission();
        $applicantData = $request->input();
        $language = $request->input('language');
        $highSchoolData = $request->input('high_school');
        $universityData = $request->input('university');

        $admission = Admission::create($applicantData);

        if ($language) {
            foreach ($language as $lang) {
                foreach ($lang as $key => $l) {
                    if ($key == 'admission_id') continue;
                    if ($l == null) $count++;
                }
            }
            if ($count == 0) {
                $admission->languages()->createMany($language);
            }
        }

        $highSchoolData['education_type'] = array_search('high school', AdmissionPreviousEducation::$education_types);
        $admission->highSchool()->create($highSchoolData);
        if (
            count(array_filter($universityData, function ($element) {
                return $element !== null;
            })) !== 0
        ) {
            $universityData['education_type'] = array_search('bachelor', AdmissionPreviousEducation::$education_types);
            $admission->previousUniversity()->create($universityData);
        }



        $application = AdmissionApplication::findOrFail($id);
        $application->status = 'admitted';
        $application->save();

        return redirect()->route('admissions.index')
            ->with('status', ['type' => 'success', 'message' => 'Admission created successfully!']);
    }
}
