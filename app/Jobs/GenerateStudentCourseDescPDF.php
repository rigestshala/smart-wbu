<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use \rigestshala\LaravelPdf\Facades\Pdf;
use App\Models\Student;

class GenerateStudentCourseDescPDF implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $student;
    protected $locale;


    /**
     * Create a new job instance.
     *
     * @param  Student  $student
     * @param  string  $locale
     * @return void
     */
    public function __construct(Student $student, $locale = 'en')
    {
        $this->student = $student;
        $this->locale = $locale;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $locale = $this->locale;
        \App::setLocale($locale);

        $student = $this->student;

        $semesterCourses = $student->courses->groupBy('code')
            ->map(fn($cList) => $cList->sortBy('semester_id')->first())
            ->groupBy('semester_id');

        $mpdf = Pdf::loadView('print.student_affairs.student_course_desc_new', compact('student', 'semesterCourses'));

    }
}
