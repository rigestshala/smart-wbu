<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Student;
use App\Country;

use Illuminate\Http\Request;

class DisplayController extends Controller
{
    public function index(){
        
        $students = DB::table('students')->paginate(8);

        return view('index', compact('students'));
    }
}
