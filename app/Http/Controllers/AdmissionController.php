<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\AdmissionPreviousEducation;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use Illuminate\Validation\Rule;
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

        dd($request->input());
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
            ->with('status', 'Admission created successfully!');
    }




    private function validateAdmission($id = null)
    {
        // $this->validate(request(), [
        //     'first_name' => 'required|min:1|max:255',
        //     'last_name' => 'required|min:1|max:255',
        //     'father_name' => 'required|min:1|max:255',
        //     'gender' => ['required', Rule::in(array_keys(Admission::$gender))],
        //     'birthdate' => 'required|date',
        //     'birthplace_district' => 'required|min:1|max:255',
        //     'birthplace_municipality' => 'required|min:1|max:255',
        //     'birthplace_city' => 'required|min:1|max:255',
        //     'birthplace_country_id' => 'required|min:1|max:255|exists:countries,id',
        //     'id_document_type' => ['required', Rule::in(array_keys(Admission::$document))],
        //     'id_personal_number' => 'required|min:1|max:255',
        //     'marital_status' => ['required', Rule::in(array_keys(Admission::$marital_status))],
        //     'blood' => ['required', Rule::in(Admission::$blood)],
        //     'citizenship' => 'required|exists:countries,id',
        //     'secondary_citizenship' => 'exists:countries,id',
        //     'personal_email' => ['required', 'string', 'email', 'max:255', Rule::unique('admissions')->ignore($id),],
        //     'phone' => 'required',

        //     'father_phone' => 'required|string|min:1|max:30',
        //     'father_profession' => 'required|string|min:1|max:100',
        //     'father_current_occupation' => 'required|string|min:1|max:100',
        //     'mother_phone' => 'required|string|min:1|max:30',
        //     'mother_profession' => 'required|string|min:1|max:100',
        //     'mother_current_occupation' => 'required|string|min:1|max:100',
        //     'home_phone' => 'required|string|min:1|max:30',

        //     'address' => 'required|string|min:1|max:100',
        //     'address_city' => 'required|string|min:1|max:100',
        //     'address_district' => 'required|string|min:1|max:100',
        //     'address_municipality' => 'required|string|min:1|max:100',
        //     'address_country_id' => 'required|exists:countries,id',

        //     //TODO: make validation for admission language


        //     'language.name' => 'sometimes',
        //     // 'language.is_native' => 'required|string|min:1|max:100',
        //     'language.level' => ['sometimes', Rule::in(array_keys(\App\Models\StudentLanguageInfo::$level))],
        //     // 'language.exam_type' => 'required',
        //     // 'language.exam_date' => 'required|date',
        //     'language.score' => 'sometimes|numeric|min:1|max:1000',

        //     'family_address' => 'required|string|min:1|max:100',
        //     'family_address_city' => 'required|string|min:1|max:100',
        //     'family_address_district' => 'required|string|min:1|max:100',
        //     'family_address_municipality' => 'required|string|min:1|max:100',
        //     'family_address_country_id' => 'required|exists:countries,id',

        //     'high_school.school_name' => 'required|string|min:1|max:100',
        //     // 'high_school.school_type' => ['required', Rule::in(array_keys(StudentPreviousEducation::$school_types))],
        //     'high_school.school_city' => 'required|string|min:1|max:100',
        //     'high_school.school_country_id' => 'required|exists:countries,id',
        //     'high_school.graduation_date' => 'required|date',
        //     'high_school.average' => 'required|numeric|min:0',
        //     'high_school.average_vkm' => 'numeric|min:0',
        //     'high_school.study_language_id' => 'required|exists:student_languages,id',
        //     'high_school.diploma_no' => 'required|string|min:1|max:100',
        //     'high_school.matriculation_no' => 'string|min:1|max:20',

        //     'university.school_name' => 'string|min:1|max:100',
        //     'university.school_city' => 'required_with:university.school_name|string|min:1|max:100',
        //     'university.school_country_id' => 'required_with:university.school_name|exists:countries,id',
        //     'university.graduation_date' => 'required_with:university.school_name|date',
        //     'university.average' => 'required_with:university.school_name|numeric|min:0',
        //     'university.study_language_id' => 'required_with:university.school_name|exists:student_languages,id',
        //     'university.diploma_no' => 'required_with:university.school_name|string|min:1|max:100',
        //     'university.faculty' => 'required_with:university.school_name|string|min:1|max:100',
        //     'university.department' => 'required_with:university.school_name|string|min:1|max:100',
        //     'university.program' => 'required_with:university.school_name|string|min:1|max:100',
        //     'university.matriculation_no' => 'required_with:university.school_name|string|min:1|max:20',

        //     'discount_percent' => 'required|min:1|max:255',
        //     'scholarship_id' => 'required|min:1|max:255',
        //     'scholarship_percent' => 'required|min:1|max:255',

        //     'study_program_id'  => 'required|min:1|max:255',
        //     'graduated_from_beder'  => 'required|min:1|max:255',
        //     'note'  => 'required|min:1|max:255',
        // ]);
    }
}
