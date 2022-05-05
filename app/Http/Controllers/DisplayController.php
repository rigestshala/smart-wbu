<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Country;

use Illuminate\Http\Request;

class DisplayController extends Controller
{
    public function index(){
        
        $students = DB::table('students')->paginate(15);

        return view('students.index', compact('students'));
    }

    public function personnel(){

        return view('personnel.index');
    }
}
