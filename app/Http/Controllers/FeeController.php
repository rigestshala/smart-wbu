<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\UniversityFee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FeeController extends Controller
{
    public function index(){
        
        // $fees = UniversityFee::with('academicYear')->orderBy('id', 'DESC')->paginate(30);

        // dd(Str::after('2021-2022', '-'));

        $academic_years = AcademicYear::where(Str::after('name', '-'), '>', (Carbon::now()->year)-7 )->orderBy('id', 'DESC')->get();

        return view('fees.index', compact('academic_years'));
    }
}
