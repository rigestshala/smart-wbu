<?php

namespace App\Http\Controllers;

use App\Models\StudentPreviousEducation;
use App\Services\PhotoSaverService;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use App\Http\Requests\StudentPostRequest;
use App\Models\StudentCardApplication;
use Carbon\Carbon;
use Illuminate\Support\Str;
use DB;

class StudentController extends Controller
{

    public function programCourses($id)
    {
        $student = Student::find($id);
        
        $student_reg_year = $student->reg_date->year;
        
        $studentCurriculumVersionYear =  $student->studyProgram->curriculums()->where('start_year', '<' , $student_reg_year)->max('start_year');

        $curriculum = $student->studyProgram->curriculums()->where('start_year', $studentCurriculumVersionYear)->first();

        $studentProgramCourses = $curriculum->courses;

        return view('students.program_courses')->with(['studentProgramCourses' => $studentProgramCourses]);
    }

    public function cardApplicationForm($student_no)
    {
        $studyPrograms=\App\Models\StudyProgram::select('id', 'name')->get();
        $student = \App\Models\Student::firstWhere('number', $student_no);
        if(!$student) abort(404);

        $student_ids = StudentCardApplication::all()->pluck('student_id')->toArray();
        
        $hasPermission = false;

        if(in_array($student->id, $student_ids)){
            $hasPermission = true;
            session()->put('warning', true);
        }

        return view('students.card_application_form', compact('studyPrograms', 'student', 'hasPermission'));
    }



    public function cardStore(Request $request, $student_no)
    {
        $request->validate([
            'first_name' => 'required|min:1|max:100',
            'last_name' => 'required|min:1|max:100',
            'study_program' => 'required',
            'city' => 'required|min:1|max:255',
            'municipality_unit' => 'required|min:1|max:255',
            'street' => 'required|min:1|max:255',
        ]);
        
        $student = Student::firstWhere('number', $student_no);
        if(!$student) abort(404);

        $student_ids = StudentCardApplication::all()->pluck('student_id')->toArray();

        if(in_array($student->id, $student_ids)){
            session()->put('warning', true);
            return redirect()->back()->with(['warning', true]);
        }

        $city = $request->input('city');
        $municipality_unit = $request->input('municipality_unit');
        $street = $request->input('street');

        // \DB::table('student_card_applications')
        //     ->where('student_id', $student->id)
        //     ->update([
        //         'city' => $city,
        //         'municipality_unit' => $municipality_unit,
        //         'street' => $street,
        //     ]);
        StudentCardApplication::create([
            'student_id' => $student->id,
            'city' => $city,
            'municipality_unit' => $municipality_unit,
            'street' => $street,
        ]);
        session()->put('success', true);
        return redirect()->back()->with(['success', true]);
    }

    public function cardApplications()
    {
        $cardApplications = StudentCardApplication::with('student')->where('created_at', '>', '2023-02-03')->get();

        return view('students.card_applications', compact('cardApplications'));
    }



    public function index()
    {
        $query = request()->input('query');

        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));

        $sort = request()->get('sort');

        $sorts = collect($sort)->filter()->map(fn($v, $k) => "{$k}:{$v}")->values()->toArray();

        $students = Student::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters, $sorts) {
            $options['filter'] = $filters;
            $options['sort'] = $sorts;
            return $index->rawSearch($query, $options);
        })
        ->paginate(20);
        $students = $students->appends(request()->except('page'));


        //Makes an asoc array with query filters.
        $filters_array = Arr::collapse($filters->map(fn($f) => Str::of($f)->explode('=')->toArray()));

        //Makes new array with odd elemets as keys and even elements as values.
        $filters = array();
        for ($i = 0, $lim = sizeof($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = isset($filters_array[$i + 1]) ? $filters_array[$i + 1]: null;
        }

        if(request()->getMethod() == 'POST'){
            return view('students.components.student-list')->with(['students' => $students]);
        }

        return view('students.index', compact('students', 'query', 'filters'));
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
        // dd($request->input());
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
        // dd($languageData);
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
}
