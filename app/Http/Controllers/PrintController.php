<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;
use App\Models\Semester;
use PhpParser\Node\Stmt\Switch_;
use Dompdf\Dompdf;

class PrintController extends Controller
{
    public function studentContract(Student $student)
    {
        $pdf = Pdf::loadView('print.contracts.2022.bachelor', compact('student'));
        return $pdf->stream();
    }

    public function studentCertificate(Student $student, $locale = 'en')
    {
        if($student->status === 'graduated' || $student->status === 'terminated') abort(403);
        
        \App::setLocale($locale);
        
        $pdf = Pdf::loadView('print.student_affairs.student_certificate', compact('student'));
        return $pdf->stream();
    }

    public function studentCourseDesc(Student $student, $locale = 'en')
    {
        \App::setLocale($locale);

        $courses = $student->courses()->orderBy('code')->get();
       
        
        $pdf = Pdf::loadView('print.student_affairs.student_course_desc', compact('student', 'courses'));
        // $pdf->setOption('isPhpEnabled', true);

        return $pdf->stream();
    }

    public function courseSyllabus(Course $course, $locale = 'en')
    {
        \App::setLocale($locale);

        // Output the generated PDF to Browser
        // $dompdf->stream();
        
       
        $pdf = Pdf::loadView('print.courses.syllabus', compact('course'));
        // $pdf->set_option('defaultFont', 'Helvetica');
        // $pdf->setOption(['defaultFont' => 'Courier']);
        // $pdf->setOption('defaultFont', 'Courier');

        return $pdf->stream();
    }
}
