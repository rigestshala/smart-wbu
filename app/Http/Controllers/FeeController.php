<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\UniversityFee;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FeeController extends Controller
{


    public function index()
    {

        return view(
            'fees.index',
            [
                'academicYears'  => AcademicYear::whereYear('end_date', '>', 2015)->orderBy('id', 'desc')->paginate(20),
            ]
        );
    }

    public function show($id)
    {
        if (!AcademicYear::findOrFail($id)->fees()->exists()) {
            abort(404);
        };
        return view(
            'fees.show',
            [
                'fees'  =>  UniversityFee::query()
                    ->has('studyProgram')
                    ->with('studyProgram')
                    ->where('year_id', $id)
                    ->where('is_beder', false)
                    ->get()
                    ->groupBy('year_id')
                    ->sortDesc()
                    ->first()
                    ->groupBy(['study_program_id'])
                    ->map(fn ($program) => $program->sortBy('country_group')->first())
                    ->sortBy(['studyProgram.type', 'studyProgram.name']),

                'academic_year' => AcademicYear::findOrFail($id),
            ]
        );
    }

    public function create(AcademicYear $academicYear)
    {
        $this->canNotEditBecauseHasStudents($academicYear);

        $previousAcademicYear = AcademicYear::query()
            ->orderByDesc('start_date')
            ->where('start_date', '<', $academicYear->start_date)
            ->first();

        return view(
            'fees.create',
            [
                'academic_year' => $academicYear,
                'fees'  => $previousAcademicYear
                    ->fees()
                    ->has('studyProgram')
                    ->with('studyProgram')
                    ->where('is_beder', false)
                    ->get()
                    ->groupBy(['study_program_id'])
                    ->map(fn ($program) => $program->sortBy('country_group')->first())
                    ->sortBy(['studyProgram.type', 'studyProgram.name']),
            ]
        );
    }

    public function edit(AcademicYear $academicYear)
    {
        $this->canNotEditBecauseHasStudents($academicYear);

        return view(
            'fees.edit',
            [
                'academic_year' => $academicYear,
                'fees'  =>  $academicYear->fees()
                    ->has('studyProgram')
                    ->with('studyProgram')
                    ->where('is_beder', false)
                    ->get()
                    ->groupBy(['study_program_id'])
                    ->map(fn ($program) => $program->sortBy('country_group')->first())
                    ->sortBy(['studyProgram.type', 'studyProgram.name']),
            ]
        );
    }

    public function store(Request $request, $id)
    {
        $fees = $request->input('fee');

        $fees = collect($fees)->map(fn ($f, $spid) => [
            'study_program_id' => $spid,
            'study_program_type' => \App\Models\StudyProgram::find($spid)->type,
            'fee' => $f,
            'is_beder' => false,
            'country_group' => 0,
        ])->values()->toArray();

        // dd($fees);
        try {
            AcademicYear::find($id)->fees()->createMany($fees);
            return redirect()->route('fees.index')
                ->with('status', 'Fees created successfully!');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('fees.index')
                ->with('status', 'There was an error!');
        }
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $universityFees = collect($request->input('fee'))
            ->map(fn ($fee, $id) => ['id' => $id, 'fee' => $fee]);

        try {
            $universityFees->each(function ($fee) {
                UniversityFee::where('id', $fee['id'])
                    ->update(['fee' => $fee['fee']]);
            });
            return redirect()->route('fees.index')
                ->with('status', 'Fees updated successfully!');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('fees.index')
                ->with('status', 'Error updating fees!');
        }
    }

    private function canNotEditBecauseHasStudents($academicYear)
    {
        $hasStudents = !$academicYear->students->isEmpty();

        if ($hasStudents) return abort(403);
    }
}
