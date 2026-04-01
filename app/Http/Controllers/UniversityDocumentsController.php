<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UniversityDocumentsController extends Controller
{
    public function index(){
        
        return view('custom.academic_calendars');
        
    }
}
