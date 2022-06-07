<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Services\PhotoSaverService;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use Illuminate\Support\Str;
use App\Models\PersonnelAppointment;
use App\Models\PersonnelEducationInfo;
use App\Models\PersonnelTrainingInfo;
use App\Models\PersonnelLanguageInfo;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{

    public function index()
    {

        return view('personnel.index', [
            'personnel' => Personnel::paginate(20),
            'countries' => Country::all(),
        ]);
    }

    public function create()
    {
        return view('personnel.create', [
            'countries' => Country::all(),
            'languages' => DB::table('personnel_langs')->select('plang_id', 'plang_name')->get(),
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

        $education = $request->input('education');
        $training = $request->input('training');
        $language = $request->input('language');
        $appointment = $request->input('appointment');

        $personnel->education()->createMany($education);
        $personnel->training_info()->createMany($training);
        $personnel->language_info()->createMany($language);
        $personnel->appointment()->createMany($appointment);

        return redirect()->route('personnel.index')
            ->with('status', 'Personnel created successfully!');

    }

    public function show($id)
    {
        return view('personnel.show', [
            'personnel' => Personnel::findOrFail($id),
            'countries' => Country::all(),
        ]);
    }

    public function update(Request $request, PhotoSaverService $photoSaverService, $id)
    {
        $this->validatePersonnel($id);
        $photo = $request->file('photo');
        $personnelData = $request->input();

        $personnel = Personnel::findOrFail($id);

        if ( $photo !== null) {
            $photoSaverService
                ->setAccountType('personnel')
                ->setPhoto($photo)
                ->save();

            $personnelData['photo'] = $photoSaverService->getPhotoName();
        }

        $personnel->update( $personnelData );

        //education tab update
        $education = $request->input('education') ?? [];

        $total_edu = DB::table('personnel_education_info')->where('personnel_id', $id)->get()->toArray();

        $total_edu_id = [];
        foreach ($total_edu as $key => $el) {
            $total_edu_id[$key] = strval($el->id);
        }

        $updated_edu_id = [];
        foreach ($education as $key => $e) {
            $updated_edu_id[$key] = $e['id'];
        }

        $delete_items = array_diff($total_edu_id, $updated_edu_id);

        if (!empty($delete_items)) {
            foreach ($delete_items as $key => $value) {
                DB::table('personnel_education_info')->where('id', $value)->delete();
            }
        }

        foreach ($education as $edu) {
            if ($edu['id'] === null) {
                $personnel->education()->create($edu);
            } else {
                PersonnelEducationInfo::findOrFail($edu['id'])->update($edu);
            }
        }

        //trainings tab update
        $training = $request->input('training') ?? [];

        $total_trainings = DB::table('personnel_training_info')->where('personnel_id', $id)->get()->toArray();

        $total_training_id = [];
        foreach ($total_trainings as $key => $el) {
            $total_training_id[$key] = strval($el->id);
        }

        $updated_training_id = [];
        foreach ($training as $key => $e) {
            $updated_training_id[$key] = $e['id'];
        }

        $delete_items = array_diff($total_training_id, $updated_training_id);

        if (!empty($delete_items)) {
            foreach ($delete_items as $key => $value) {
                DB::table('personnel_training_info')->where('id', $value)->delete();
            }
        }

        foreach ($training as $t) {
            if ($t['id'] === null) {
                $personnel->training_info()->create($t);
            } else {
                PersonnelTrainingInfo::findOrFail($t['id'])->update($t);
            }
        }


        //language tab update
        $language = $request->input('language') ?? [];

        $total_lang = DB::table('personnel_language_info')->where('personnel_id', $id)->get()->toArray();

        $total_lang_id = [];
        foreach ($total_lang as $key => $el) {
            $total_lang_id[$key] = strval($el->id);
        }

        $updated_lang_id = [];
        foreach ($language as $key => $e) {
            $updated_lang_id[$key] = $e['id'];
        }

        $delete_items = array_diff($total_lang_id, $updated_lang_id);

        if (!empty($delete_items)) {
            foreach ($delete_items as $key => $value) {
                DB::table('personnel_language_info')->where('id', $value)->delete();
            }
        }

        foreach ($language as $lang) {
            if ($lang['id'] === null) {
                $personnel->language_info()->create($lang);
            } else {
                PersonnelLanguageInfo::findOrFail($lang['id'])->update($lang);
            }
        }


        //appointment tab update
        $appointment = $request->input('appointment') ?? [];

        $total_app = DB::table('personnel_appointment')->where('personnel_id', $id)->get()->toArray();

        $total_app_id = [];
        foreach ($total_app as $key => $el) {
            $total_app_id[$key] = strval($el->id);
        }

        $updated_app_id = [];
        foreach ($appointment as $key => $e) {
            $updated_app_id[$key] = $e['id'];
        }

        $delete_items = array_diff($total_app_id, $updated_app_id);

        if (!empty($delete_items)) {
            foreach ($delete_items as $key => $value) {
                DB::table('personnel_appointment')->where('id', $value)->delete();
            }
        }

        foreach ($appointment as $app) {
            if ($app['id'] === null) {
                $personnel->appointment()->create($app);
            } else {
                PersonnelAppointment::findOrFail($app['id'])->update($app);
            }
        }

        return redirect()->route('personnel.show', $id)
            ->with('status', 'Personnel updated successfully!');
    }


    private function validatePersonnel($id = null)
    {
        $this->validate(request(), [
            'title' => ['required', 'min:1', 'max:255', Rule::in(array_keys(Personnel::$title))],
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
