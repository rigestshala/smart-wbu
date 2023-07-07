<?php

namespace App\Http\Controllers\Personnel\Finance\Fees;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\UniversityFee;

class Index extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke($yearId)
    {
        $academicYear = AcademicYear::findOrFail($yearId);
        
        if (!$academicYear->fees()->exists()) {
            abort(404);
        };

        $programsFees = UniversityFee::query()
                ->has('studyProgram')
                ->with('studyProgram')
                ->where('year_id', $academicYear->id)
                ->where('is_beder', false)
                ->get()
                ->groupBy('year_id')
                ->sortDesc()
                ->first()
                ->groupBy(['study_program_id'])
                ->map(fn ($program) => $program->sortBy('country_group')->first())
                ->sortBy(['studyProgram.type', 'studyProgram.name']);

        return view('finance.fees.index', compact('academicYear', 'programsFees'));
    }
}