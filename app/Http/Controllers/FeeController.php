<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\UniversityFee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FeeController extends Controller
{
    public function index()
    {
        
        // $fees = UniversityFee::with('academicYear')->orderBy('id', 'DESC')->paginate(30);

        // dd(Str::after('2021-2022', '-'));

        // $academic_years = AcademicYear::where(Str::after('name', '-'), '>', (Carbon::now()->year)-7 )->orderBy('id', 'DESC')->get();

        return view('fees.index',
        [
            'academic_years'  => AcademicYear::where(Str::after('name', '-'), '>', (Carbon::now()->year)-7 )->orderBy('id', 'DESC')->paginate(20),
            'year_ids' => UniversityFee::pluck('year_id')->toArray(),
        ]);
    }

    public function show($id)
    {
        return view('fees.show',
        [
            'fees'  => \DB::table('university_fees as f')
                    ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
                    ->where('f.year_id', $id)
                    ->where('f.is_beder', false)
                    ->where('f.country_group', 2)
                    ->orderBy('f.id','desc')
                    ->get(),
            'academic_year' => AcademicYear::findOrFail($id)
        ]);
    }

    public function create($id)
    {
        return view('fees.create', [
            'academic_year' => AcademicYear::findOrFail($id),
            'fees'  => \DB::table('university_fees as f')
                    ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
                    ->where('f.year_id', $id-1)
                    ->where('f.is_beder', false)
                    ->where('f.country_group', 2)
                    ->orderBy('f.id','desc')
                    ->get(),
        ]);
    }

    public function store(Request $request, $id)
    {
        // dd();
        $copied = UniversityFee::where('year_id', $id-1)->get()->toArray();
        // dd($copied[0]);
        // $fees = $request->input();
        // dd($fees);
        foreach ($copied as $key => $value) {
            // dd($value);
            // $fee = UniversityFee::create();
            $fee = new UniversityFee($value);
            $fee->year_id = $id;
            $fee->save();
        }

        return redirect()->route('fees.index')
            ->with('status', 'Fees created successfully!');
    }
}
