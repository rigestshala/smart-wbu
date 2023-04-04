<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateStudentCourseDescPDF;
use App\Models\Course;
use App\Models\Student;
use \rigestshala\LaravelPdf\Facades\Pdf;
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

        $mpdf = Pdf::loadView('print.student_affairs.student_certificate', compact('student'));
        
        return $mpdf->stream();
    }

    public function studentCourseDesc(Student $student, $locale = 'en')
    {
        // GenerateStudentCourseDescPDF::dispatch($student, $locale)->onQueue('pdf');

        // return redirect()->route('student.show', $student->id)
        // ->with('status', ['type' => 'success', 'title' => 'PDF generation started!']);

        \App::setLocale($locale);

        // $courses = $student->courses()->orderBy('semester_order')->get();

        $semesterCourses = $student->courses->groupBy('code')
            ->map(fn($cList) => $cList->sortBy('semester_id')->first())
            ->groupBy('semester_id');

        $mpdf = Pdf::loadView('print.student_affairs.student_course_desc_new', compact('student', 'semesterCourses'));

        return $mpdf->stream();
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
