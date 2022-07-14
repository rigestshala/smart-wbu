<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use Illuminate\Support\Facades\DB;


class DisplayController extends Controller
{
    public function index(){
        
        $admissions = DB::table('admission_applications')->paginate(20);

        return view('admissions.index', compact('admissions'));
    }

    public function show($id)
    {
        return view('admission.show', [
            'admission' => AdmissionApplication::findOrFail($id)
        ]);
    }
}
