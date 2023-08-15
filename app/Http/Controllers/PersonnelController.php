<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Services\PhotoSaverService;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use App\Models\Student;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use App\Http\Requests\PersonnelPostRequest;
use App\Models\StudentAdvisor;
use Illuminate\Support\Facades\Storage;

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

        $pubTypes = DB::table('publication_types')->select('id', 'type')->get();

        $education = [];
        $trainings = [];
        $languages = [];
        $publications = [];
        $appointments = [];

        $personnelPositions = \DB::table('personnel_roles')->get()->groupBy('type');

        $schoolUnits = \DB::table('school_units')->get()->groupBy('type');  

        return view('personnel.create', compact(
            'countries', 'nationalities', 'titleOptions', 'documentTypes', 'education', 'trainings', 'languages',
            'personnelLanguages', 'publications', 'pubTypes', 'personnelPositions', 'schoolUnits', 'appointments'));
    }

    public function store(PersonnelPostRequest $request, PhotoSaverService $photoSaverService)
    {
        // $this->validatePersonnel();

        // dd($request->input());

        $personnelData = $request->input();

        $photo = $request->file('photo');

        $photoSaverService->setAccountType('personnel')
            ->setPhoto($photo)
            ->save();

        $personnelData['photo'] = $photoSaverService->getPhotoName();

        $personnel = Personnel::create($personnelData);

        $documentTypes = DB::table('personnel_document_types')->select('id', 'name')->get();
        foreach ($documentTypes as $key => $documentType) {
            $personnel->documents()->create(['document_type_id' => $documentType->id]);
        }

        $documents = $request->input('document');
        if ($documents) {
            foreach ($documents as $key => $value) {
                $personnel->documents()->where('document_type_id', $key)->update(['exists' => true]);
            }
        }


        $education = $request->input('education');
        $training = $request->input('training');
        $language = $request->input('language');
        $appointment = $request->input('appointment');
        $publication = $request->input('publication');
        $contact = $request->input('contact');

        $personnel->education()->createMany($education);
        $personnel->trainings()->createMany($training);
        $personnel->languages()->createMany($language);
        $personnel->appointments()->createMany($appointment);
        $personnel->publications()->createMany($publication);
        $personnel->contact()->create($contact);


        return redirect()->route('personnel.index')
            ->with('status', ['type' => 'success', 'title' => 'Created successfully!']);
    }

    public function show($id)
    {
        $personnel = Personnel::findOrFail($id);
        
        $countries = DB::table('countries')->select('id', 'name')->get();
        $nationalities = DB::table('countries')->select('id', 'nationality')->whereNotNull('nationality')->get();
        $personnelLanguages = DB::table('personnel_languages')->select('id', 'name')->get();
        $titleOptions = Personnel::$title;

        $documentTypes = DB::table('personnel_document_types')->select('id', 'name')->get();

        $education = $personnel->education()->whereNull('deleted_at')->orderByDesc('year_completed')->get();

        $trainings = $personnel->trainings()->whereNull('deleted_at')->orderByDesc('year_completed')->get();

        $languages = $personnel->languages()->whereNull('deleted_at')->orderByDesc('created_at')->get();

        $publications = $personnel->publications()->whereNull('deleted_at')->orderByDesc('created_at')->get();

        $pubTypes = DB::table('publication_types')->select('id', 'type')->get();

        $appointments = $personnel->appointments()->active()->whereNull('deleted_at')->orderByDesc('id')->get();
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
        // $this->validatePersonnel($id);
        // dd($request->except(['education', 'training', 'language', 'appointment', 'publications', 'contact']));

        $personnel = Personnel::findOrFail($id);

        $documents = $request->input('document');

        if ($documents) {
            foreach ($documents as $documentId => $document) {
                $personnel->documents()->where('document_type_id', $documentId)->update(['exists' => true]);
            }
        }


        $personnelData = $request->except(['education', 'training', 'language', 'appointment', 'publications', 'contact']);

        $hasFile = $request->hasFile('photo');
        $photo = $request->file('photo');

        if ($personnel->photo) {
            // Delete the old photo if it exists
            Storage::disk('local')->delete('photos/personnel/orig/' . $personnel->photo);
        }
        
        if ($hasFile) {
            // Validate that the uploaded file is an image
            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
        
            // Save the new photo
            $photoSaverService
                ->setAccountType('personnel')
                ->setPhoto($photo)
                ->save();
        
            // Update the personnel data with the new photo name
            $personnelData['photo'] = $photoSaverService->getPhotoName();
        }
        
        $personnel->update($personnelData);

        //education tab update
        $data = $request->input('education');
        $this->updateRelationship($personnel, $data, 'education');

        //trainings tab update
        $data = $request->input('training');
        $this->updateRelationship($personnel, $data, 'trainings');

        //language tab update
        $data = $request->input('language');
        $this->updateRelationship($personnel, $data, 'languages');

        //appointment tab update
        $data = $request->input('appointment');
        // dd($data);
        $this->updateRelationship($personnel, $data, 'appointments');

        //publications tab update
        $data = $request->input('publication');
        $this->updateRelationship($personnel, $data, 'publications');

        $contactData = $request->input('contact');
        $personnel->contact()->update($contactData);

        return redirect()->route('personnel.show', $id)
            ->with('status', ['type' => 'success', 'title' => 'Updated successfully!']);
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

        foreach ($relationshipData as $rel) {
            $personnel->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }


    private function validatePersonnel($id = null)
    {
        $this->validate(request(), [
            'title' => ['required', 'min:1', 'max:255', Rule::in(array_values(Personnel::$title))],
            'first_name' => 'required|min:1|max:255',
            'last_name' => 'required|min:1|max:255',
            'father_name' => 'required|min:1|max:255',
            'birthdate' => 'required|date',
            'birthplace_city' => 'required|min:1|max:255',
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,id',
            'gender' => ['required', Rule::in(array_keys(Personnel::$gender))],
            'photo' => ($id === null) ? 'required' : '',
            'id_document_type' => ['required', Rule::in(array_keys(Personnel::$document))],
            'id_personal_number' => 'min:1|max:255',
            'security_number' => 'min:1|max:255',
            'employment_type' => 'required',
            'internal_phone' => 'min:1|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('personnel')->ignore($id),],
            'office_number' => 'required',
            'citizenship' => 'required|exists:countries,id',
            'second_citizenship' => 'exists:countries,id',

            // 'education.degree.*' => ['required', 'min:1', 'max:255', Rule::in( array_keys( PersonnelEducationInfo::$degree) )],
            // 'education.is_ongoing.*' => ['required', Rule::in(array_keys(PersonnelEducationInfo::$is_ongoing))],
            // 'education.year_completed.*' => 'required',
            // 'education.university.*' => 'required|string|min:1|max:100',
            // 'education.faculty.*' => 'required|string|min:1|max:100',
            // 'education.department.*' => 'required|string|min:1|max:100',
            // 'education.program.*' => 'required|string|min:1|max:100',
            // 'education.country_id.*' => 'required|min:1|max:255|exists:countries,id',
        ]);
    }
}
