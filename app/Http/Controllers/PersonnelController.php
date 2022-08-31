<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Services\PhotoSaverService;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PersonnelController extends Controller
{

    public function index()
    {

        return view('personnel.index', [
            // 'personnel' => Personnel::orderBy('first_name')->orderBy('last_name')->paginate(20),
            'personnel' => Personnel::orderBy('id', 'DESC')->paginate(20),
            'countries' => Country::all(),
        ]);
    }

    public function create()
    {
        return view('personnel.create', [
            'countries' => Country::all(),
            'languages' => DB::table('personnel_langs')->select('plang_id', 'plang_name')->get(),
            'documentTypes' => DB::table('personnel_document_types')->select('document_id', 'document_name')->get(),
        ]);
    }

    public function store(Request $request, PhotoSaverService $photoSaverService)
    {
        $this->validatePersonnel();

        $personnelData = $request->input();
        $photo = $request->file('photo');

        $photoSaverService->setAccountType('personnel')
            ->setPhoto($photo)
            ->save();

        $personnelData['photo'] = $photoSaverService->getPhotoName();

        $personnel = Personnel::create($personnelData);

        $documentTypes = DB::table('personnel_document_types')->select('document_id', 'document_name')->get();
        foreach ($documentTypes as $key => $documentType) {
            $personnel->documents()->create(['document_type_id' => $documentType->document_id]);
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
        $personnel->training_info()->createMany($training);
        $personnel->language_info()->createMany($language);
        $personnel->appointments()->createMany($appointment);
        $personnel->publications()->createMany($publication);
        $personnel->contact()->create($contact);


        return redirect()->route('personnel.index')
            ->with('status', 'Personnel created successfully!');
    }

    public function show($id)
    {
        return view('personnel.show', [
            'personnel' => Personnel::findOrFail($id),
            'countries' => Country::all(),
            'documentTypes' => DB::table('personnel_document_types')->select('document_id', 'document_name')->get(),
        ]);
    }

    public function update(Request $request, PhotoSaverService $photoSaverService, $id)
    {
        $this->validatePersonnel($id);

        $personnel = Personnel::findOrFail($id);

        $documents = $request->input('document');

        $documentTypes = \DB::table('personnel_documents')->pluck('document_type_id');

        foreach ($documentTypes as $key => $documentType) {
            $personnel->documents()->where('document_type_id', $documentType)->update(['exists' => false]);
        }

        if ($documents) {
            foreach ($documents as $key => $value) {
                $personnel->documents()->where('document_type_id', $key)->update(['exists' => true]);
            }
        }

        $photo = $request->file('photo');
        $personnelData = $request->input();

        if ($photo !== null) {
            $photoSaverService
                ->setAccountType('personnel')
                ->setPhoto($photo)
                ->save();

            $personnelData['photo'] = $photoSaverService->getPhotoName();
        }

        $personnel->update($personnelData);

        //education tab update
        $data = $request->input('education');
        $this->updateRelationship($personnel, $data, 'education');

        //trainings tab update
        $data = $request->input('training');
        $this->updateRelationship($personnel, $data, 'training_info');

        //language tab update
        $data = $request->input('language');
        $this->updateRelationship($personnel, $data, 'language_info');

        //appointment tab update
        $data = $request->input('appointment');
        $this->updateRelationship($personnel, $data, 'appointments');

        //publications tab update
        $data = $request->input('publication');
        $this->updateRelationship($personnel, $data, 'publications');

        $contactData = $request->input('contact');
        $personnel->contact()->update($contactData);

        return redirect()->route('personnel.show', $id)
            ->with('status', 'Personnel updated successfully!');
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
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,country_id',
            'gender' => ['required', Rule::in(array_keys(Personnel::$gender))],
            'photo' => ($id === null) ? 'required' : '',
            'id_document_type' => ['required', Rule::in(array_keys(Personnel::$document))],
            'id_personal_number' => 'min:1|max:255',
            'security_number' => 'min:1|max:255',
            'employment_type' => 'required',
            'internal_phone' => 'min:1|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('personnel')->ignore($id),],
            'office_number' => 'required',
            'citizenship' => 'required|exists:countries,country_id',
            'second_citizenship' => 'exists:countries,country_id',

            // 'education.degree.*' => ['required', 'min:1', 'max:255', Rule::in( array_keys( PersonnelEducationInfo::$degree) )],
            // 'education.is_ongoing.*' => ['required', Rule::in(array_keys(PersonnelEducationInfo::$is_ongoing))],
            // 'education.year_completed.*' => 'required',
            // 'education.university.*' => 'required|string|min:1|max:100',
            // 'education.faculty.*' => 'required|string|min:1|max:100',
            // 'education.department.*' => 'required|string|min:1|max:100',
            // 'education.program.*' => 'required|string|min:1|max:100',
            // 'education.country_id.*' => 'required|min:1|max:255|exists:countries,country_id',
        ]);
    }
}
