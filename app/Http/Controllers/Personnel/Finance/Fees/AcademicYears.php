<?php

namespace App\Http\Controllers\Personnel\Finance\Fees;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;

class AcademicYears extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $academicYears = AcademicYear::where('end_date', '>', '2016-01-01')->orderBy('id', 'desc')->paginate(20);
        return view('finance.fees.academic_years', compact('academicYears'));
    }
}