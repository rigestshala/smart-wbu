<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personnel;

class PersonnelController extends Controller
{
    public function index()
    {
        return view('personnel.index')->with([
            'personnel' => Personnel::all(),
        ]);
    }

    public function show(Personnel $personnel)
    {
        return $personnel->toJson();
    }

    public function store(Request $request)
    {
        //
    }

    public function update(Request $request)
    {
        //
    }
}
