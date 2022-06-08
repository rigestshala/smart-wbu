<?php

namespace App\Http\Controllers;

use App\Models\StudentPreviousEducation;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Student;
use App\Models\StudentLanguageInfo;
use App\Models\Country;
use DB;

class StudentController extends Controller
{
    public function create()
    {
        return view('students.create', [
            'countries' => Country::all(),
            'studentLanguages' =>  DB::table('student_langs')->select('slang_id', 'slang_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        dd($request->input());
        $this->validateStudent();

        // dd($request->input('language'));

        $student = Student::create($request->input());

        $highSchoolData = $request->input('high_school');
        $universityData = $request->input('university');
        $languageData = $request->input('language');



        $highSchoolData['education_type'] = array_search( 'high school', StudentPreviousEducation::$education_types);
        $student->highSchool()->create($highSchoolData);
        if(
            count(array_filter( $universityData, function($element){ return $element !== null;} )) !== 0
        ){
            $universityData['education_type'] = array_search( 'bachelor', StudentPreviousEducation::$education_types);
            $student->previousUniversity()->create($universityData);
        }

        $student->languageInfo()->create($languageData);
        // TODO: create re        $this->validateStudent();
        //
        //        // dd($request->input('language'));
        //
        //        $student = Student::create($request->input());
        //
        //        $highSchoolData = $request->input('high_school');
        //        $universityData = $request->input('university');
        //        $languageData = $request->input('language');
        //
        //
        //
        //        $highSchoolData['education_type'] = array_search( 'high school', StudentPreviousEducation::$education_types);
        //        $student->highSchool()->create($highSchoolData);
        //        if(
        //            count(array_filter( $universityData, function($element){ return $element !== null;} )) !== 0
        //        ){
        //            $universityData['education_type'] = array_search( 'bachelor', StudentPreviousEducation::$education_types);
        //            $student->previousUniversity()->create($universityData);
        //        }
        //
        //        $student->languageInfo()->create($languageData);
        //        // TODO: create relationships (highSchool, previousUniversity, ect.)
        //
        //        return redirect('/')
        //            ->with('status', 'Student created successfully!');lationships (highSchool, previousUniversity, ect.)

        return redirect('/')
            ->with('status', 'Student created successfully!');
    }

    public function show($id)
    {
        return view('students.show', [
            'student' => Student::findOrFail($id),
            'countries' => Country::all(),
            'studentLanguages' =>  DB::table('student_langs')->select('slang_id', 'slang_name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validateStudent($id);
        $student = Student::findOrFail($id);

        $studentData    = $request->except(['high_school', 'university']);
        $highSchoolData = $request->input('high_school');
        $universityData = $request->input('university');
        $languageData = $request->input('language');
        // TODO: update relationships (highSchool, previousUniversity, ect.)

        $student->update($studentData);
        $student->highSchool->update( $highSchoolData );

        if($student->previousUniversity)
        {
            $student->previousUniversity->update( $universityData );
        } else {
            $student->previousUniversity()->create( $universityData );
        }

        $student->languageInfo->update( $languageData );

        return redirect()->route('student.show', $id)
            ->with('status', 'Student updated successfully!');
    }

    private function validateStudent($id = null)
    {
        $this->validate(request(), [
            'first_name' => 'required|min:1|max:255',
            'last_name' => 'required|min:1|max:255',
            'father_name' => 'required|min:1|max:255',
            'gender' => ['required', Rule::in(array_keys(Student::$gender))],
            'birthdate' => 'required|date',
            'birthplace_district' => 'required|min:1|max:255',
            'birthplace_municipality' => 'required|min:1|max:255',
            'birthplace_city' => 'required|min:1|max:255',
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,country_id',
            'id_document_type' => ['required', Rule::in(array_keys(Student::$document))],
            'id_personal_number' => 'required|min:1|max:255',
            'marital_status' => ['required', Rule::in(array_keys(Student::$marital_status))],
            'blood' => ['required', Rule::in(Student::$blood)],
            'citizenship' => 'required|exists:countries,country_id',
            'secondary_citizenship' => 'exists:countries,country_id',
            'personal_email' => ['required', 'string', 'email', 'max:255', Rule::unique('students')->ignore($id),],
            'phone' => 'required',
            'father_phone' => 'required|string|min:1|max:30',
            'father_profession' => 'required|string|min:1|max:100',
            'father_current_occupation' => 'required|string|min:1|max:100',
            'mother_phone' => 'required|string|min:1|max:30',
            'mother_profession' => 'required|string|min:1|max:100',
            'mother_current_occupation' => 'required|string|min:1|max:100',
            'home_phone' => 'required|string|min:1|max:30',

            'address' => 'required|string|min:1|max:100',
            'address_city' => 'required|string|min:1|max:100',
            'address_district' => 'required|string|min:1|max:100',
            'address_municipality' => 'required|string|min:1|max:100',
            'address_country_id' => 'required|exists:countries,country_id',

            'language.name' => 'required|string|min:1|max:100',
            'language.is_native' => 'required|string|min:1|max:100',
            'language.level' => ['required', Rule::in(array_keys(StudentLanguageInfo::$level))],
            'language.exam_type' => 'required|string|min:1|max:100',
            'language.exam_date' => 'required|date',
            'language.score' => 'required',

            'family_address' => 'required|string|min:1|max:100',
            'family_address_city' => 'required|string|min:1|max:100',
            'family_address_district' => 'required|string|min:1|max:100',
            'family_address_municipality' => 'required|string|min:1|max:100',
            'family_address_country_id' => 'required|exists:countries,country_id',

            'high_school.school_name' => 'required|string|min:1|max:100',
            'high_school.school_type' => ['required', Rule::in(array_keys(StudentPreviousEducation::$school_types))],
            'high_school.school_city' => 'required|string|min:1|max:100',
            'high_school.school_country_id' => 'required|exists:countries,country_id',
            'high_school.graduation_date' => 'required|date',
            'high_school.average' => 'required|numeric|min:0',
            'high_school.average_vkm' => 'numeric|min:0',
            'high_school.study_language_id' => 'required|exists:student_langs,slang_id',
            'high_school.diploma_no' => 'required|string|min:1|max:100',
            'high_school.matriculation_no' => 'string|min:1|max:20',

            'university.school_name' => 'string|min:1|max:100',
            'university.school_city' => 'string|min:1|max:100',
            'university.school_country_id' => 'exists:countries,country_id',
            'university.graduation_date' => 'required|date',
            'university.average' => 'numeric|min:0',
            'university.study_language_id' => 'exists:student_langs,slang_id',
            'university.diploma_no' => 'string|min:1|max:100',
            'university.faculty' => 'string|min:1|max:100',
            'university.department' => 'string|min:1|max:100',
            'university.program' => 'string|min:1|max:100',
            'university.matriculation_no' => 'string|min:1|max:20',
        ]);
    }
}
