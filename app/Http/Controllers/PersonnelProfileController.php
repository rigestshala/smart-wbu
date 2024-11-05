<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonnelProfileController extends Controller
{
    public function index(){
        
        return view('personnel.profile.index');
    }
}
