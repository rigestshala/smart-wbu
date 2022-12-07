<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;
use App\Models\Semester;
use PhpParser\Node\Stmt\Switch_;

class PrintController extends Controller
{
    public function studentContract(Student $student)
    {
        $pdf = Pdf::loadView('print.contracts.2022.bachelor', compact('student'));
        return $pdf->stream();
    }

    public function studentCertificate(Student $student, Semester $semester)
    {
        $pdf = Pdf::loadView('print.certificates_al.2022.bachelor', compact('student', 'semester'));
        return $pdf->stream();
    }
}
