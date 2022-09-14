<?php

namespace App\Http\Controllers;

use App\Models\StudentPreviousEducation;
use App\Services\PhotoSaverService;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Student;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use App\Http\Requests\StudentPostRequest;
use Carbon\Carbon;
use DB;

class StudentController extends Controller
{
    public function index()
    {

        $students = Student::with('studyProgram')->orderBy('id', 'desc')->paginate(20);

        return view('students.index', compact('students'));
    }

    public function create(Admission $admission)
    {

        $student = new Student($admission->toArray());
        $student->languageInfo = $admission->languages;
        $student->highSchool = $admission->highSchool;
        $student->previousUniversity = $admission->previousUniversity;
        $student->study_program_id = $admission->study_program_id;
        $student->email = $student->generate_email(Carbon::now()->year);
        $student->note = $admission->note;
        return view('students.create', [
            'student' => $student,
            'admission' => $admission,
            'countries' => Country::all(),
            'studyPrograms' => StudyProgram::all(),
            'studentLanguages' =>  \DB::table('student_languages')->select('id', 'name')->get(),
            'documentTypes' => \DB::table('student_document_types')->select('id', 'name')->whereNull('match_code')->get(),
        ]);
    }

    public function store(StudentPostRequest $request, PhotoSaverService $photoSaverService, Admission $admission)
    {
        // dd($request->input());
        // $this->validateStudent();


        $studentData = $request->input();
        $photo = $request->file('photo');

        if (!is_null($photo)) {
            $photoSaverService->setAccountType('student')
                ->setPhoto($photo)
                ->save();
            $studentData['photo'] = $photoSaverService->getPhotoName();
        }

        $studentData['study_program_id'] = $admission->study_program_id;

        $student = Student::create($studentData);



        $documentTypes = \DB::table('student_document_types')->select('id', 'name')->whereNull('match_code')->get();

        foreach ($documentTypes as $key => $documentType) {
            $student->documents()->create(['document_type_id' => $documentType->id]);
        }

        $required_docs = $request->input('is_required');
        if ($required_docs) {
            foreach ($required_docs as $key => $value) {
                $student->documents()->where('document_type_id', $key)->update(['is_required' => true]);
            }
        }



        $available_docs = $request->input('is_available');
        if ($available_docs) {
            foreach ($available_docs as $key => $value) {
                $student->documents()->where('document_type_id', $key)->update(['is_available' => true]);
            }
        }


        $highSchoolData = $request->input('high_school');
        $universityData = $request->input('university');
        $languageData = $request->input('language');

        $highSchoolData['education_type'] = array_search('high school', StudentPreviousEducation::$education_types);
        $student->highSchool()->create($highSchoolData);
        if (
            count(array_filter($universityData, function ($element) {
                return $element !== null;
            })) !== 0
        ) {
            $universityData['education_type'] = array_search('bachelor', StudentPreviousEducation::$education_types);
            $student->previousUniversity()->create($universityData);
        }

        if ($languageData) {
            $student->languageInfo()->createMany($languageData);
        }
        // dd(1);

        $admission->status = 'registered';
        $admission->save();

        return redirect()->route('student.index')
            ->with('status', 'Student created successfully!');
    }

    public function show(Student $student)
    {
        return view('students.show')->with(['student' => $student]);
    }

    public function edit($id)
    {
        return view('students.edit', [
            'student' => Student::findOrFail($id),
            'countries' => Country::all(),
            'studyPrograms' => StudyProgram::all(),
            'studentLanguages' =>  DB::table('student_languages')->select('id', 'name')->get(),
            'documentTypes' => \DB::table('student_document_types')->select('id', 'name')->whereNull('match_code')->get(),
        ]);
    }

    public function update(StudentPostRequest $request, PhotoSaverService $photoSaverService, $id)
    {
        // dd($request->file('photo'));
        $validated = $request->validated($id);

        $student = Student::findOrFail($id);

        $studentData = $request->input();
        $photo = $request->file('photo');

        if (!is_null($photo)) {
            $photoSaverService
                ->setAccountType('student')
                ->setPhoto($photo)
                ->save();

            $studentData['photo'] = $photoSaverService->getPhotoName();
        }

        $student->update($studentData);


        $documentTypes = \DB::table('student_document_types')->select('id', 'name')->whereNull('match_code')->get();
        foreach ($documentTypes as $key => $documentType) {
            $student->documents()->where('document_type_id', $documentType->id)->update(['is_required' => false]);
        }

        foreach ($documentTypes as $key => $documentType) {
            $student->documents()->where('document_type_id', $documentType->id)->update(['is_available' => false]);
        }

        $required_docs = $request->input('is_required');
        if ($required_docs) {
            foreach ($required_docs as $key => $value) {
                $student->documents()->where('document_type_id', $key)->update(['is_required' => true]);
            }
        }

        $available_docs = $request->input('is_available');
        if ($available_docs) {
            foreach ($available_docs as $key => $value) {
                $student->documents()->where('document_type_id', $key)->update(['is_available' => true]);
            }
        }

        $studentData    = $request->except(['high_school', 'university']);
        $highSchoolData = $request->input('high_school');
        $universityData = $request->input('university');
        $languageData = $request->input('language');

        $student->update($studentData);
        $student->highSchool->update($highSchoolData);

        if ($student->previousUniversity) {
            $student->previousUniversity->update($universityData);
        } else {
            $student->previousUniversity()->create($universityData);
        }


        $this->updateRelationship($student, $languageData, 'languageInfo');

        return redirect()->route('student.show', $id)
            ->with('status', 'Student updated successfully!');
    }


    private function updateRelationship(Student $student, $data, string $relationshipName)
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $student->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');
        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

        $student->{$relationshipName}()->whereIn('id', $itemsToDelete)->delete();

        foreach ($relationshipData as $rel) {
            $student->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }

    private function validateStudent($id = null)
    {
        $this->validate(request(), [
            'first_name' => 'required|min:1|max:255',
            'last_name' => 'required|min:1|max:255',
            'father_name' => 'required|min:1|max:255',
            'gender' => ['required', Rule::in(array_keys(Student::$gender))],
            'photo' => '',
            'birthdate' => 'required|date',
            'birthplace_district' => 'required|min:1|max:255',
            'birthplace_municipality' => 'required|min:1|max:255',
            'birthplace_city' => 'required|min:1|max:255',
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,id',
            'id_document_type' => ['required', Rule::in(array_keys(Student::$document))],
            'id_personal_number' => 'required|min:1|max:255',
            'marital_status' => ['required', Rule::in(array_keys(Student::$marital_status))],
            'blood' => ['required', Rule::in(Student::$blood)], //NOTE: blood field is not required in old BIS
            'citizenship' => 'required|exists:countries,id',
            'secondary_citizenship' => 'exists:countries,id',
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
            'address_country_id' => 'required|exists:countries,id',

            //TODO: make validation for student language

            // 'language.name' => 'required|string|min:1|max:100',
            // 'language.is_native' => 'required|string|min:1|max:100',
            // 'language.level' => ['required', Rule::in(array_keys(StudentLanguageInfo::$level))],
            // 'language.exam_type' => 'required|string|min:1|max:100',
            // 'language.exam_date' => 'required|date',
            // 'language.score' => 'required|numeric|min:1|max:1000',

            'family_address' => 'required|string|min:1|max:100',
            'family_address_city' => 'required|string|min:1|max:100',
            'family_address_district' => 'required|string|min:1|max:100',
            'family_address_municipality' => 'required|string|min:1|max:100',
            'family_address_country_id' => 'required|exists:countries,id',

            'high_school.school_name' => 'required|string|min:1|max:100',
            'high_school.school_type' => ['required', Rule::in(array_keys(StudentPreviousEducation::$school_types))],
            'high_school.school_city' => 'required|string|min:1|max:100',
            'high_school.school_country_id' => 'required|exists:countries,id',
            'high_school.graduation_date' => 'required|date',
            'high_school.average' => 'required|numeric|min:0',
            'high_school.average_vkm' => 'numeric|min:0',
            'high_school.study_language_id' => 'required|exists:student_languages,id',
            'high_school.diploma_no' => 'required|string|min:1|max:100',
            'high_school.matriculation_no' => 'string|min:1|max:20',

            // 'university.school_name' => 'string|min:1|max:100',
            // 'university.school_city' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.school_country_id' => 'required_with:university.school_name|exists:countries,id',
            // 'university.graduation_date' => 'required_with:university.school_name|date',
            // 'university.average' => 'required_with:university.school_name|numeric|min:0',
            // 'university.study_language_id' => 'required_with:university.school_name|exists:student_languages,id',
            // 'university.diploma_no' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.faculty' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.department' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.program' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.matriculation_no' => 'required_with:university.school_name|string|min:1|max:20',

            'matricullation_number' => 'max:100',
            'reg_date' => 'required|date',
            'is_graduated_beder' => 'required',
        ]);
    }
}
