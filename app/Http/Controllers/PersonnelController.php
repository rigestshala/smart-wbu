<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Services\PhotoSaverService;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use App\Http\Requests\PersonnelPostRequest;
use App\Models\PersonnelContact;
use App\Models\PersonnelCourse;
use App\Models\PersonnelRole;
use App\Models\SchoolUnit;
use App\Models\StudentAdvisor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class PersonnelController extends Controller
{
    public function index()
    {
        $query = request()->input('query');

        $filters = Str::of(request()->input('filters'))->explode('|');
        $filters = $filters->map(fn($v) => str_replace(':', '=', $v));

        $personnel = Personnel::search($query, function(\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters) {
            $options['filter'] = $filters;
            return $index->rawSearch($query, $options);
        })
        ->paginate(20);

        $personnel = $personnel->appends(request()->except('page'));

        $titles = Personnel::select('title')->distinct()->get();

        //Makes an asoc array with query filters.
        $filters_array = Arr::collapse($filters->map(fn($f) => Str::of($f)->explode('=')->toArray()));

        //Makes new array with odd elemets as keys and even elements as values.  
        $filters = array();
        for ($i = 0, $lim = sizeof($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = isset($filters_array[$i + 1]) ? $filters_array[$i + 1]: null;
        }

        if(request()->getMethod() == 'POST'){
            return view('personnel.components.personnel-list')->with(['personnel' => $personnel]);
        }
        
        return view('personnel.index', [
            'personnel' => $personnel,
            'filters' => $filters,
            'query' => $query,
            'titles' => $titles,
        ]);
    }

    public function create()
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $nationalities = DB::table('countries')->select('id', 'nationality')->whereNotNull('nationality')->get();
        $personnelLanguages = DB::table('personnel_languages')->select('id', 'name')->get();
        $titleOptions = Personnel::$title;

        $documentTypes = DB::table('personnel_document_types')->select('id', 'name')->get();

        $pubTypes = DB::table('publication_types')->select('id', 'type_en', 'type_sq')->get();

        $education = [];
        $trainings = [];
        $languages = [];
        $publications = [];
        $appointments = [];

        $personnelPositions = PersonnelRole::all()->groupBy('type');

        $schoolUnits = SchoolUnit::all()->groupBy('type');  

        return view('personnel.create', compact(
            'countries', 'nationalities', 'titleOptions', 'documentTypes', 'education', 'trainings', 'languages',
            'personnelLanguages', 'publications', 'pubTypes', 'personnelPositions', 'schoolUnits', 'appointments'));
    }

    public function store(PersonnelPostRequest $request, PhotoSaverService $photoSaverService)
    {
        // Start a database transaction
        DB::beginTransaction();

        try{
            $personnelData = $request->input();

            if ($request->hasFile('photo')) {
                $request->validate([
                    'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
                ]);
    
                $photoSaverService
                    ->setAccountType('personnel')
                    ->setPhoto($request->file('photo'))
                    ->save();
    
                $personnelData['photo'] = $photoSaverService->getPhotoName();
            }

            $personnel = Personnel::create($personnelData);

            $documents = $request->input('document');
            if ($documents) {
                foreach ($documents as $key => $value) {
                    $personnel->documents()->where('document_type_id', $key)->update(['exists' => true]);
                }
            }

            // Create education, training, languages, appointments, publications
            $personnel->education()->createMany($request->input('education', []));
            $personnel->trainings()->createMany($request->input('training', []));
            $personnel->languages()->createMany($request->input('language', []));
            $personnel->appointments()->createMany($request->input('appointment', []));
            $personnel->publications()->createMany($request->input('publication', []));
            
            $contactData = [];
            $residenceContact = $request->input('contact');
            $residenceContact['type'] = 'residence';
            $permanentContact = [
                "address_country_id" => $residenceContact['address_country_id'],
                "type" => 'permanent',
            ];
            
            $contactData[] = $residenceContact;
            $contactData[] = $permanentContact;

            $personnel->contacts()->createMany($contactData);

            // Commit the transaction
            DB::commit();

            return redirect()->route('personnel.show', $personnel->id)
                ->with('status', ['type' => 'success', 'title' => 'Created successfully!']);

        } catch (\Exception $e) {

            Log::error('Error in store method: ' . $e->getMessage());
            // Something went wrong, rollback the transaction
            DB::rollback();
    
            return back()->with('status', ['type' => 'error', 'title' => 'Error 4376376. Contact IT!']);
        }
    }

    public function show($id)
    {
        $personnel = Personnel::findOrFail($id);
        
        $countries = DB::table('countries')->select('id', 'name')->get();
        $nationalities = DB::table('countries')->select('id', 'nationality')->whereNotNull('nationality')->get();
        $personnelLanguages = DB::table('personnel_languages')->select('id', 'name')->get();
        $titleOptions = Personnel::$title;

        $documentTypes = DB::table('personnel_document_types')->select('id', 'name')->get();

        $education = $personnel->education()->whereNull('deleted_at')->orderBy('id')->get();

        $trainings = $personnel->trainings()->whereNull('deleted_at')->orderBy('id')->get();

        $languages = $personnel->languages()->whereNull('deleted_at')->orderBy('id')->get();

        $publications = $personnel->publications()->whereNull('deleted_at')->orderBy('id')->get();

        $pubTypes = DB::table('publication_types')->select('id', 'type_en', 'type_sq')->get();

        $appointments = $personnel->appointments()->active()->whereNull('deleted_at')->orderBy('id')->get();
        // dd($appointments);

        $personnelPositions = \DB::table('personnel_roles')->get()->groupBy('type');

        $schoolUnits = \DB::table('school_units')->get()->groupBy('type');  


        // dd($personnel->appointments);

        // dd($personnelPositions);

        return view('personnel.show', compact(
            'personnel', 'countries', 'nationalities', 
            'titleOptions', 'documentTypes', 'education', 
            'trainings', 'languages', 'personnelLanguages',
            'publications', 'pubTypes', 'personnelPositions', 
            'schoolUnits', 'appointments')
        );
    }

    public function update(PersonnelPostRequest $request, PhotoSaverService $photoSaverService, $id)
    {
        // Start a database transaction
        DB::beginTransaction();

        try {
            $personnel = Personnel::findOrFail($id);

            // Set all documents for the personnel to 'exists' false
            $personnel->documents()->update(['exists' => false]);

            $documents = $request->input('document');

            if ($documents) {
                foreach ($documents as $documentId => $document) {
                    // Update the selected documents to 'exists' true
                    $personnel->documents()->where('document_type_id', $documentId)->update(['exists' => true]);
                }
            }


            $personnelData = $request->except(['education', 'training', 'language', 'appointment', 'publications', 'contact']);

            // Check if the request contains a new photo
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');

                // Validate that the uploaded file is an image
                $request->validate([
                    'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
                ]);

                // If a previous photo exists, delete it
                if ($personnel->photo) {
                    $dimensions = ['orig', 'big', 'mid', 'detail', 'thumb'];

                    foreach ($dimensions as $dimension) {
                        // Construct the path for the photo in each dimension folder
                        $oldPhotoPath = public_path("content/photos/personnel/{$dimension}/{$personnel->photo}");
                
                        // Check if the file exists and then delete it
                        if (file_exists($oldPhotoPath)) {
                            File::delete($oldPhotoPath);
                        }
                    }
                }

                // Use the PhotoSaverService to save the new photo
                $photoSaverService
                    ->setAccountType('personnel')
                    ->setPhoto($photo)
                    ->save();

                // Update the personnel record with the new photo name
                $personnelData['photo'] = $photoSaverService->getPhotoName() . '.jpg';
            }
            
            $personnel->update($personnelData);

            //education tab update
            $data = $request->input('education');
            // dd($data);
            $this->updateRelationship($personnel, $data, 'education');

            //trainings tab update
            $data = $request->input('training');
            $this->updateRelationship($personnel, $data, 'trainings');

            //language tab update
            $data = $request->input('language');
            $this->updateRelationship($personnel, $data, 'languages');

            //appointment tab update
            $data = $request->input('appointment');
            if ($data) {
                foreach ($data as &$d) {
                    $d['personnel_id'] = $personnel->id;
                }
            }
            // dd($data);
            $this->updateRelationship($personnel, $data, 'appointments');

            //publications tab update
            $data = $request->input('publication');
            $this->updateRelationship($personnel, $data, 'publications');

            $contactData = $request->input('contact');
            PersonnelContact::where('personnel_id', $personnel->id)->where('type', 'residence')->first()?->update($contactData); // for inverter
            // $personnel->contact()->update($contactData);

            DB::commit();

            return redirect()->route('personnel.show', $id)
                ->with('status', ['type' => 'success', 'title' => 'Updated successfully!']);
        } catch (\Exception $e) {
            Log::error('Error in update method: ' . $e->getMessage());
            // Something went wrong, rollback the transaction
            DB::rollback();
    
            return back()->with('status', ['type' => 'error', 'title' => $e->getMessage()]);//'Error 976473. Contact IT!']);
        }
    }
    
    public function coursesOverYears(Personnel $personnel)
    {
        $courses = $personnel->allCourses()->get();

        foreach ($courses as $course) {
            $personnelRole = PersonnelCourse::where('course_id', $course->id)->where('personnel_id', $personnel->id)->first()->role_type;
            $course['personnel_role'] = $personnelRole;
        }
    
        return view('personnel.courses_over_years', compact('personnel','courses'));
    }

    public function teachingLoad()
    {
        if (Gate::denies('human_resources') && Gate::denies('chancellor') && Gate::denies('vice_rector')) {
            abort(403);
        }
        $personnel = Personnel::whereHas('courses', function ($query) {
                $query->where('semester_id', app('currentSemester')->id);
            })
            ->with(['courses' => function ($query) {
                $query->where('semester_id', app('currentSemester')->id);
            }])
            ->orderBy('first_name')
            ->get();
    
        return view('personnel.teaching_load.index', compact('personnel'));
    }

    public function showTeachingLoad(Personnel $personnel)
    {
        if (Gate::denies('human_resources') && Gate::denies('chancellor') && Gate::denies('vice_rector')) {
            abort(403);
        }
        return view('personnel.teaching_load.show', compact('personnel'));
    }


    public function getAdvisorStudents()
    {
        return StudentAdvisor::query()
            ->with(['student' => function ($query) {
                $query->where('status', 'ongoing');
            }])
            ->where('personnel_id', auth()->user()->person->id)
            ->get()
            ->sortBy(['student.first_name', 'student.last_name'])
            ->map(fn ($s) => $s->student)->filter()
            ->map(fn ($s) => collect($s->only('id', 'number', 'fullname', 'email', 'reg_date', 'photo', 'status'))
                ->put('study_program_name', $s->studyProgram->name)->put('course_reg_status', $s->registrationBlocks));
    }



    public function studentDetails(Student $student)
    {
        $randomStudents = StudentAdvisor::query()
            ->with(['student' => function ($query) {
                $query->where('status', 'ongoing');
            }])
            ->where('personnel_id', auth()->user()->person->id)
            ->inRandomOrder()->limit(4)->get()
            ->sortBy(['student.first_name', 'student.last_name'])
            ->map(fn ($s) => $s->student)->filter();

        return view('personnel.advisor.student-details', compact('randomStudents'))->with(['student' => $student]);
    }

    private function updateRelationship(Personnel $personnel, $data, string $relationshipName)
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $personnel->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');
        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

        $personnel->{$relationshipName}()->whereIn('id', $itemsToDelete)->delete();
        // $personnel->{$relationshipName}()->whereIn('id', $itemsToDelete)->update(['deleted_at', now()]);

        foreach ($relationshipData as $rel) {
            $personnel->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }

    // private function updateRelationship(Student $student, $data, string $relationshipName)
    // {
    //     $relationshipData = $data ?? [];

    //     $itemsInDb = $student->{$relationshipName}()->pluck('id');
    //     $itemsToUpdate = collect($relationshipData)->pluck('id');
    //     $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

    //     $student->{$relationshipName}()->whereIn('id', $itemsToDelete)->delete();

    //     foreach ($relationshipData as $rel) {
    //         $student->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
    //     }
    // }


    // private function validatePersonnel($id = null)
    // {
    //     $this->validate(request(), [
    //         'title' => ['required', 'min:1', 'max:255', Rule::in(array_values(Personnel::$title))],
    //         'first_name' => 'required|min:1|max:255',
    //         'last_name' => 'required|min:1|max:255',
    //         'father_name' => 'required|min:1|max:255',
    //         'birthdate' => 'required|date',
    //         'birthplace_city' => 'required|min:1|max:255',
    //         'birthplace_country_id' => 'required|min:1|max:255|exists:countries,id',
    //         'gender' => ['required', Rule::in(array_keys(Personnel::$gender))],
    //         'photo' => ($id === null) ? 'required' : '',
    //         'id_document_type' => ['required', Rule::in(array_keys(Personnel::$document))],
    //         'id_personal_number' => 'min:1|max:255',
    //         'security_number' => 'min:1|max:255',
    //         'employment_type' => 'required',
    //         'internal_phone' => 'min:1|max:255',
    //         'email' => ['required', 'string', 'email', 'max:255', Rule::unique('personnel')->ignore($id),],
    //         'office_number' => 'required',
    //         'citizenship' => 'required|exists:countries,id',
    //         'second_citizenship' => 'exists:countries,id',

    //         // 'education.degree.*' => ['required', 'min:1', 'max:255', Rule::in( array_keys( PersonnelEducationInfo::$degree) )],
    //         // 'education.is_ongoing.*' => ['required', Rule::in(array_keys(PersonnelEducationInfo::$is_ongoing))],
    //         // 'education.year_completed.*' => 'required',
    //         // 'education.university.*' => 'required|string|min:1|max:100',
    //         // 'education.faculty.*' => 'required|string|min:1|max:100',
    //         // 'education.department.*' => 'required|string|min:1|max:100',
    //         // 'education.program.*' => 'required|string|min:1|max:100',
    //         // 'education.country_id.*' => 'required|min:1|max:255|exists:countries,id',
    //     ]);
    // }
}
