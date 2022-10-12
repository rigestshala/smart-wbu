<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\AdmissionPreviousEducation;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use App\Http\Requests\AdmissionPostRequest;

use function PHPUnit\Framework\isEmpty;

class AdmissionController extends Controller
{
    public function index()
    {

        $admissions = Admission::with('study_program')->orderBy('id', 'DESC')->paginate(20);

        return view('admissions.index', compact('admissions'));
    }

    public function applications()
    {

        $applications = AdmissionApplication::where('status', 'waiting')->orderBy('id', 'DESC')->paginate(20);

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
