<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use \rigestshala\LaravelPdf\Facades\Pdf;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Models\AcademicYear;
use App\Models\Personnel;
use App\Models\PersonnelCourse;
use App\Models\StudentTermination;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'find-miss-match';
    protected $signature = 'create-outlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate termination documents for a specific year and store them in archive';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // $courseIds = [];

        // $springFinalGradeData = \App\Models\FinalGradeData::whereIn('course_id', $courseIds)->get();

        // $mismatches = [];

        // foreach ($springFinalGradeData as $fg) {
        //     $decodedData = json_decode($fg->data);

        //     foreach ($decodedData as $data) {
        //         $sfg = \App\Models\StudentFinalGrade::where('course_id', $fg->course_id)
        //             ->where('student_id', $data->id)
        //             ->first();

        //         if ($sfg && isset($data->overall->grade_letter)) {
        //             if ($sfg->grade_letter !== $data->overall->grade_letter) {
        //                 $mismatches[] = [
        //                     'student_id' => $data->id,
        //                     'course_id' => $fg->course_id,
        //                     'db_grade' => $sfg->grade_letter,
        //                     'json_grade' => $data->overall->grade_letter,
        //                 ];
        //             }
        //         }
        //     }
        // }

        // if (count($mismatches) > 0) {
        //     $this->info("Found mismatches:\n");
        //     foreach ($mismatches as $mismatch) {
        //         $this->line("Student ID: {$mismatch['student_id']}, Course ID: {$mismatch['course_id']}, DB Grade: {$mismatch['db_grade']}, JSON Grade: {$mismatch['json_grade']}");
        //     }
        // } else {
        //     $this->info("All grade letters are synchronized.");
        // }


        // $naStudents = \App\Models\StudentFinalGrade::where('exam_session_id', 81)
        // ->where('grade_letter', 'NA')
        // ->get();

        // $report = [];

        // foreach ($naStudents as $sfg) {
        //     $currentCourseCode = $sfg->course->code;

        //     // Find previous course with same code but from a different semester
        //     $latestPrevCourse = $sfg->student->courses()
        //         ->where('code', $currentCourseCode)
        //         ->where('courses.semester_id', '!=', 81)
        //         ->orderByDesc('courses.semester_id')
        //         ->first();

        //     if ($latestPrevCourse) {
        //         $prevGrade = \App\Models\StudentFinalGrade::where('student_id', $sfg->student_id)
        //             ->where('course_id', $latestPrevCourse->id)
        //             ->first();

        //         if ($prevGrade && $prevGrade->grade_letter != 'NA') {
        //             $report[] = [
        //                 'student_id' => $sfg->student_id,
        //                 'student_name' => $sfg->student->full_name ?? 'N/A',
        //                 'current_course_id' => $sfg->course_id,
        //                 'course_code' => $currentCourseCode,
        //                 'prev_grade' => $prevGrade->grade_letter,
        //             ];
        //         }
        //     }
        // }

        // dd($report);

        $syllabusId = '32f76b2a-2f08-4871-b63d-aff42298a9b0';

// $outlines = [
//     'Introduction to Advanced English and Course Overview',
//     'Reading Strategies: Skimming, Scanning, and Inference',
//     'Vocabulary Expansion: Phrasal Verbs and Idiomatic Expressions',
//     'Advanced Grammar Review: Conditionals and Passive Voice',
//     'Listening Practice: Understanding Native-Level Speech',
//     'Speaking Skills: Argumentation and Debate',
//     'Writing Skills: Developing Clear and Coherent Essays',
//     'Midterm Exam',
//     'Academic Presentations: Structure and Delivery',
//     'Reading Comprehension: Analyzing Academic Texts',
//     'Grammar in Context: Reported Speech and Relative Clauses',
//     'Writing Formal Emails and Reports',
//     'Advanced Listening: Note-Taking and Summarizing',
//     'Critical Thinking: Evaluating Arguments in Texts',
//     'Review and Practice for Final Exam',
//     'Final Exam',
// ];

$outcomes = [
    'Demonstrate knowledge of figurative education principles and practices.',
    'Apply figurative tools to enhance social studies instruction.',
    'Design engaging and research-informed lesson plans.',
    'Critically analyze case studies and solve teaching problems.',
    'Effectively assess and evaluate learning outcomes using figurative methods.',
];




        // foreach ($outlines as $index => $text) {
        //     \App\Models\SyllabusOutline::create([
        //         'syllabus_id' => $syllabusId,
        //         'text' => $text,
        //         'order' => $index + 1,
        //     ]);
        // }



               

        foreach ($outcomes as $index => $text) {
            \App\Models\SyllabusOutcome::create([
                'syllabus_id' => $syllabusId,
                'text' => $text,
                'order' => $index + 1,
            ]);
        }


        // \App\Models\Syllabus::create([
        //     'semester_id' => 9,
        //     'course_id' => 1209,
        //     'course_desc' => 'het',
        //     'course_objective' => 'het',
        //     'lang_id' => 2,
        // ]);


        return Command::SUCCESS;
    }
}
