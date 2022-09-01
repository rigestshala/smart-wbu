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

        return view(
            'fees.index',
            [
                'academic_years'  => AcademicYear::has('fees')->orderBy('id', 'desc')->paginate(20),
                'year_ids' => \DB::table('university_fees')->pluck('year_id')->toArray(),
            ]
        );
    }

    public function show($id)
    {
        return view(
            'fees.show',
            [
                'fees'  => \DB::table('university_fees as f')
                    ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
                    ->where('f.year_id', $id)
                    ->where('f.is_beder', false)
                    ->whereIn('f.country_group', [0, 1])
                    ->whereNull('p.deleted_at')
                    ->orderBy('f.study_program_type')
                    ->get(),
                'academic_year' => AcademicYear::findOrFail($id)
            ]
        );
    }

    public function create($id)
    {
        return view(
            'fees.create',
            [
                'academic_year' => AcademicYear::findOrFail($id),
                'fees'  => \DB::table('university_fees as f')
                    ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
                    ->where('f.year_id', $id)
                    ->where('f.is_beder', false)
                    ->whereIn('f.country_group', [0, 1])
                    ->whereNull('p.deleted_at')
                    ->orderBy('f.study_program_type')
                    ->get(),
            ]
        );
    }

    public function store(Request $request, $id)
    {
        // dd();
        $copied = \DB::table('university_fees as f')
            ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
            ->where('f.year_id', $id)
            ->where('f.is_beder', false)
            ->whereIn('f.country_group', [0, 1])
            ->whereNull('p.deleted_at')
            ->orderBy('f.study_program_type')
            ->get()
            ->toArray();

        // dd($copied);
        foreach ($copied as $key => $value) {
            // dd($value);
            $fee = new UniversityFee($value);
            $fee->year_id = $id;
            $fee->save();
        }

        return redirect()->route('fees.index')
            ->with('status', 'Fees created successfully!');
    }
}
