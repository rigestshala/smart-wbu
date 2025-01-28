<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PersonnelProfileController extends Controller
{
    public function index(){
        $personnel = Auth::user()->person;
        return view('personnel.profile.index', compact('personnel'));
    }

    public function edit(){
        $personnel = Auth::user()->person;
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

        $personnelPositions = DB::table('personnel_roles')->get()->groupBy('type');

        $schoolUnits = DB::table('school_units')->get()->groupBy('type');  


        // dd($personnel->appointments);

        // dd($personnelPositions);

        return view('personnel.profile.edit', compact(
            'personnel', 'countries', 'nationalities', 
            'titleOptions', 'documentTypes', 'education', 
            'trainings', 'languages', 'personnelLanguages',
            'publications', 'pubTypes', 'personnelPositions', 
            'schoolUnits', 'appointments')
        );
        // return view('personnel.profile.edit', compact('personnel'));
    }

    public function external(Personnel $personnel){
        return view('personnel.profile.index', compact('personnel'));
    }
}
