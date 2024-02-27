<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

class StudentFinanceController extends Controller
{
    public function index(){

        $student = Auth::user()->person;
        
        return view('student.finance.index', compact('student'));
    }
}
