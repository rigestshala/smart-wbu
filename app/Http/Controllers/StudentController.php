<?php

namespace App\Http\Controllers;

use App\Services\PhotoSaverService;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Admission;
use App\Models\Country;
use App\Models\StudyProgram;
use App\Http\Requests\StudentPostRequest;
use App\Models\AcademicYear;
use App\Models\Scholarship;
use App\Models\StudentCardApplication;
use App\Models\StudentTermination;
use App\Models\Department;
use App\Models\StudentFee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{

    public function programCourses($id)
    {
        $student = Student::find($id);

        $student_reg_year = $student->reg_date->year;

        $studentCurriculumVersionYear =  $student->studyProgram->curriculums()->where('start_year', '<', $student_reg_year)->max('start_year');

        $curriculum = $student->studyProgram->curriculums()->where('start_year', $studentCurriculumVersionYear)->first();

        $studentProgramCourses = $curriculum->courses;

        return view('students.program_courses')->with(['studentProgramCourses' => $studentProgramCourses]);
    }

    public function cardApplicationForm($student_no)
    {

        $student = Student::firstWhere('number', $student_no);

        if (!$student) {
            abort(404);
        }
        
        if ($student->id != Auth::user()->person_id) {
            abort(403);
        }

        $studyPrograms = \App\Models\StudyProgram::select('id', 'name', 'name_en')->get();

        $hasApplied = StudentCardApplication::where('student_id', $student->id)->exists();

        $hasPermission = !$hasApplied;

        $currentApplications = StudentCardApplication::query()
            ->where('created_at', '>', app('currentAcademicYear')->start_date)->get();

        $studentCardApplication = StudentCardApplication::where('student_id', $student->id)->first();

        if ($hasApplied) {
            session()->put('warning', 'You have already applied for a student card.');
        }

        return view('students.card_application_form', compact('studyPrograms', 'student', 'hasPermission', 'currentApplications', 'hasApplied', 'studentCardApplication'));
    }


    public function updateCardApplicationDates(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        // Get the validated start and end date
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Use the model method to set dates in the JSON file
        $studentCardApplication = new \App\Models\StudentCardApplication();
        $studentCardApplication->setDatesInFile($startDate, $endDate);

        // Return a success message or redirect back with a success notification
        return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Successful action!']);
    }

    public function cardStore(Request $request, $student_no)
    {
        // $validatedData = $request->validate([
        //     'first_name'        => 'required|min:1|max:100',
        //     'last_name'         => 'required|min:1|max:100',
        //     'study_program'     => 'required',
        //     'city'              => 'required|min:1|max:255',
        //     'municipality_unit' => 'required|min:1|max:255',
        //     'street'            => 'required|min:1|max:255',
        // ]);

        $student = Student::firstWhere('number', $student_no);

        if (!$student) {
            abort(404, 'Student not found.');
        }

        if ($student->id != Auth::user()->person_id) {
            abort(403);
        }

        $hasApplied = StudentCardApplication::where('student_id', $student->id)->exists();

        if ($hasApplied) {
            session()->flash('warning', 'You have already applied for a student card.');
            return redirect()->back();
        }

        StudentCardApplication::create([
            'student_id'        => $student->id,
        ]);

        session()->flash('success', 'Your student card application has been submitted successfully.');
        return redirect()->back();
    }

    public function cardApplications(Request $request)
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        $studentCardApplication = new \App\Models\StudentCardApplication();
        $dates = $studentCardApplication->getDatesFromFile();

        $startDate = \Carbon\Carbon::parse($dates['start_date']);
        $endDate =  \Carbon\Carbon::parse($dates['end_date']);

        $isActive = now()->between($startDate, $endDate->endOfDay());

        $open = $request->session()->has('errors');
        
        $cardApplications = StudentCardApplication::with('student')
            ->where('created_at', '>', app('currentAcademicYear')->start_date)
            ->get();

        return view('students.card_applications', compact('cardApplications', 'dates', 'isActive', 'open'));
    }


    public function create(Admission $admission)
    {
        $student = new Student($admission->toArray());
        $student->languageInfo = $admission->languages;
        $student->highSchool = $admission->highSchool;
        $student->previousUniversity = $admission->previousUniversity;
        $student->study_program_id = $admission->study_program_id;
        $student->scholarship_id = $admission->scholarship_id;
        $student->scholarship_percent = $admission->scholarship_percent;
        $student->scholarship_amount = $admission->scholarship_amount;
        $student->email = $student->generate_email(Carbon::now()->year);
        $student->phone = str_replace(' ', '', $admission->phone);
        $student->note = $admission->note;
        $student->is_albanian = $admission->is_albanian;


        $countries = Country::all();
        $studyPrograms = StudyProgram::with('fee')->active()->orderBy('type')->get();
        $studentLanguages =  DB::table('student_languages')->select('id', 'name')->get();
        $scholarships =  Scholarship::active()->orderByDesc('percentage')->get();

        $documentTypes = null;

        if ($admission->studyProgram->type === 'bachelor') {
            $documentTypes = DB::table('student_document_types')->select('id', 'name', 'is_required')->where('program_type', 'bachelor')->orderBy('name')->get();
        } else if ($student->studyProgram->type === 'master') {
            $documentTypes = DB::table('student_document_types')->select('id', 'name', 'is_required')->where('program_type', 'master')->orderBy('name')->get();
        }

        $data = compact('student', 'admission', 'countries', 'studyPrograms', 'studentLanguages', 'documentTypes', 'scholarships');

        if (request()->is('api/*')) return $data;
        return view('students.create', $data);
    }

    public function store(StudentPostRequest $request, PhotoSaverService $photoSaverService, Admission $admission)
    {
        // dd($request->input());
        $student = null;
        try {
            DB::transaction(function () use ($request, $photoSaverService, $admission, &$student) {
                $student = $this->createStudentDetails($request);
                $this->createStudentPhoto($request, $photoSaverService);

                if ($admission->studyProgram->type === 'bachelor') {
                    $this->createDocuments($student, $request, 'bachelor');
                } else if ($admission->studyProgram->type === 'master') {
                    $this->createDocuments($student, $request, 'master');
                }

                $this->createStudentHighSchool($request, $student);

                $this->createStudentUniversity($request, $student);

                $this->createStudentLanguage($request, $student);

                $this->createStudentFees($request, $student);

                $admission->status = 'registered';
                $admission->save();
            });
        } catch (\Exception $e) {
            app('sentry')->captureException($e);
            return redirect()->back()->with('status', ['type' => 'error', 'title' => $e->getMessage()]);//'Error 8764765! Please contact IT']);
        }

        return redirect()->route('student.show', $student)->with('status', ['type' => 'success', 'title' => 'Created successfully!']);
    }

    public function terminate(Request $request, Student $student)
    {
        $request->validate([
            'termination_date' => 'required|date|date_format:Y-m-d',
            'decision_date' => 'required|date|date_format:Y-m-d',
            'decision_number' => 'required|min:2|max:30',
        ]);

        try {
            DB::beginTransaction();
    
            $studentTermination = [
                'student_id' => $student->id,
                'reason_id' => $request->input('termination_reason_id'),
                'date' => $request->input('termination_date'),
                'decision_date' => $request->input('decision_date'),
                'decision_number' => $request->input('decision_number')
            ];

            // TODO: remove student from ongoing google group
            StudentTermination::updateOrCreate(['student_id' => $student->id], $studentTermination);
            $student->update(['status' => 'terminated']);

            DB::commit();
            return redirect()->route('student.show', $student)->with('status', ['type' => 'success', 'title' => 'Saved successfully!']);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('status', ['type' => 'error', 'title' => 'Error, contact IT office']);
        }
    }


    public function registrations(Request $request, $programId = null, $departmentId = null){
        if (Gate::denies('department_head') && Gate::denies('dean_of_students') && Gate::denies('dean') && Gate::denies('vice_rector') && Gate::denies('chancellor') && Gate::denies('finance')) {
            abort(403);
        }

        $authUser = Auth::user();
        $currentYear = now()->year;
        $previousYear = $currentYear - 1;
        
        $startDate = "$previousYear-08-01";
        $endDate = "$currentYear-07-29";
        
        $query = Student::with('studyProgram')
            ->whereBetween('reg_date', [$startDate, $endDate])
            ->orderBy('created_at');

        $departments = collect();
        $programs = collect();

        if ($authUser->is_department_head && !$authUser->is_vice_rector) { //Isa Erbas has both roles
            $department = $authUser->department;
            if ($department) {
                $programIds = $department->studyPrograms->pluck('id')->toArray();
                $query->whereIn('study_program_id', $programIds);

                $departments = Department::with('studyPrograms')->where('id', $department->id)->get();
                $programs = StudyProgram::active()->whereIn('id', $programIds)->orderBy('type')->get();
            }
        } elseif ($authUser->is_dean) {
            $faculty = $authUser->faculty;
            if ($faculty) {
                $departmentIds = $faculty->departments->pluck('id')->toArray();
                $programIds = StudyProgram::whereIn('department_id', $departmentIds)->pluck('id')->toArray();
                $query->whereIn('study_program_id', $programIds);

                $departments = Department::with('studyPrograms')->whereIn('id', $departmentIds)->get();
                $programs = StudyProgram::active()->whereIn('id', $programIds)->orderBy('type')->get();
            }
        } elseif ($authUser->is_chancellor || $authUser->is_dean_of_students || $authUser->is_vice_rector) {
            $programs = StudyProgram::active()->orderBy('type')->get();
            $departments = Department::with('studyPrograms')->where('active', true)->get();
        }


        if ($programId) {
            $query->where('study_program_id', $programId);
        }

        if ($departmentId) {
            $department = Department::findOrFail($departmentId);
            $programIds = $department->studyPrograms->pluck('id')->toArray();
            
            $query->whereIn('study_program_id', $programIds);
        }

        $students = $query->get();


        return view('students.registration_statistics', compact('students', 'programs', 'departments', 'programId', 'departmentId'));
        
    }

    private function createStudentDetails(StudentPostRequest $request)
    {
        $studentData = $request->input();
        // dd($studentData);
        // $studentData['study_program_id'] = $admission->study_program_id;

        $student = Student::create($studentData);

        $student->status = 'ongoing';
        $student->save(); // for indexing?

        return $student;
    }

    private function createStudentPhoto(StudentPostRequest $request, PhotoSaverService $photoSaverService)
    {
        $photo = $request->file('photo');

        if (!is_null($photo)) {
            $photoSaverService->setAccountType('student')
                ->setPhoto($photo)
                ->save();
            $studentData['photo'] = $photoSaverService->getPhotoName();
        }
    }

    private function createDocuments(Student $student, $request, $program_type)
    {

        $documentTypes = DB::table('student_document_types')->select('id', 'name')->where('program_type', $program_type)->get();

        DB::statement("SELECT setval('student_documents_id_seq', (SELECT MAX(id) FROM student_documents))");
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

        $doc_validity_dates = $request->input('valid_until');
        if ($doc_validity_dates) {
            foreach ($doc_validity_dates as $docId => $date) {
                $student->documents()->where('document_type_id', $docId)->update(['valid_until' => $date]);
            }
        }
    }

    private function createStudentHighSchool(StudentPostRequest $request, Student $student)
    {
        $highSchoolData = $request->input('high_school');
        $highSchoolData['student_id'] = $student->id;
        $highSchoolData['education_type'] = 'high school';

        $student->highSchool()->create($highSchoolData);
    }

    private function createStudentUniversity(StudentPostRequest $request, Student $student)
    {
        $universityData = $request->input('university');

        if (isset($universityData['school_name'])) {
            // TODO: IMPLEMENT MASTER AS WELL
            $universityData['student_id'] = $student->id;
            $universityData['education_type'] = 'bachelor';
            $student->previousUniversity()->create($universityData);
        }
    }

    private function createStudentLanguage(StudentPostRequest $request, Student $student)
    {
        $languageData = $request->input('language');

        if ($languageData) {
            $student->languageInfo()->createMany($languageData);
        }
    }

    private function createStudentFees(StudentPostRequest $request, Student $student)
    {
        $programFee = $request->input('program_fee');
        $scholarshipPercent = $request->input('scholarship_percent');
        $scholarshipAmount = $request->input('scholarship_amount');
        $amountToBePaid = $request->input('calculated_fee');

        StudentFee::create([
            'student_id' => $student->id,
            'year_id' => AcademicYear::orderBy('id', 'desc')->first()->id,
            'scholarship_percent' => $scholarshipPercent ? $scholarshipPercent : 0,
            'scholarship_amount' => $scholarshipAmount ? $scholarshipAmount : 0,
            'official_amount' => $programFee,
            'total_amount' => $amountToBePaid,
            'remaining_amount' => $amountToBePaid,
        ]);
    }
}
