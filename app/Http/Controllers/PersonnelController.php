<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Country;

use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    public function index(){

        return view('personnel.index',[
            'countries' => Country::all(),
        ]);
    }

    public function store(Request $request)
    {

        $this->validateStudent();
        $personnel = Personnel::create( $request->input() );

        return redirect()->route('personnel.index')
            ->with('status', 'Personnel created successfully!');
    }
}
