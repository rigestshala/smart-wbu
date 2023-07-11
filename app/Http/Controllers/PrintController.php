<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseExam;
use App\Models\PersonnelAppointment;
use App\Models\Student;
use \rigestshala\LaravelPdf\Facades\Pdf;
use GuzzleHttp\Client;
class PrintController extends Controller
{
    public function studentContract(Student $student, $programType)
    {
        if ($programType === 'bachelor') {
            $view = 'print.contracts.2023.bachelor';
        } elseif ($programType === 'master_sci') {
            $view = 'print.contracts.2023.master_sci';
        } elseif ($programType === 'master_pro') {
            $view = 'print.contracts.2023.master_pro';
        }else {
            return response('Invalid program type.', 400);
        }

        $mpdf = Pdf::loadView($view, compact('student'));
        return  $mpdf->stream();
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


    public function progressReport(Student $student)
    {
        $url = 'https://bis.beder.edu.al/transcript-info-json?code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd&student_no=' . $student->number;

        $client = new Client();
        $response = $client->get($url);
        $jsonData = $response->getBody();

        $data = json_decode($jsonData, true);

        $targetYear = '2022-2023';
        $filteredSemesters = [];

        foreach ($data['transcript']['semesters'] as $semester) {
            if ($semester['year'] === $targetYear) {
                $filteredSemesters[] = $semester;
            }
        }

        $mpdf = Pdf::loadView('print.student_affairs.student_progress_report', compact('data', 'filteredSemesters'));

        return $mpdf->stream();
    }

    public function courseSyllabus(Course $course, $locale = 'en')
    {
        \App::setLocale($locale);
        $pdf = Pdf::loadView('print.courses.syllabus', compact('course'));

        return $pdf->stream();
    }


    public function courseAttendanceList(Course $course, $docType)
    {
        \App::setLocale('sq');

        $department = $course->version->curriculaVersions()->first()->studyProgram->department;

        $facultyName = $department->faculty->name;

        $departmentName = $department->name;

        $semester = app('currentSemester');

        $semesterName = $semester->name;

        $academicYear = $semester->academicYear->name;

        $hourCount = ($docType === 'seminar') ? $course->seminar_hour_per_week : (($docType === 'lab') ? $course->lab_hour_per_week : $course->lecture_hour_per_week);

        $mpdf = Pdf::loadView(
            'print.courses.attendance_list',
            compact(
                'course',
                'facultyName',
                'departmentName',
                'semesterName',
                'academicYear',
                'docType',
                'hourCount'
            )
        );

        return $mpdf->stream();
    }

    public function examAttendanceList(Course $course, CourseExam $exam)
    {
        \App::setLocale('sq');

        $studyProgram = $course->version->curriculaVersions()->first()->studyProgram;

        $facultyName = $studyProgram->department->faculty->name;

        $departmentName =  $studyProgram->department->name;

        $semester = app('currentSemester');

        $semesterName = $semester->name;

        $academicYear = $semester->academicYear->name;

        $mpdf = Pdf::loadView(
            'print.courses.exam_attendance_list',
            compact(
                'course',
                'exam',
                'facultyName',
                'departmentName',
                'semesterName',
                'academicYear'
            )
        );

        return $mpdf->stream();
    }


    public function gradesListPoints(Course $course, CourseExam $exam)
    {
        \App::setLocale('sq');

        $studyProgram = $course->version->curriculaVersions()->first()->studyProgram;

        $facultyName = $studyProgram->department->faculty->name;

        $departmentName =  $studyProgram->department->name;

        $semester = app('currentSemester');

        $semesterName = $semester->name;

        $academicYear = $semester->academicYear->name;

        $secretaryRoleId = \DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_secretary')
            ->first()?->id;

        $secretary = PersonnelAppointment::active()
            ->where('personnel_role_id', $secretaryRoleId)
            ->first();

        $secretaryName = $secretary->personnel->fullname;

        $mpdf = Pdf::loadView(
            'print.courses.grades.grades_list_points',
            compact(
                'course',
                'exam',
                'facultyName',
                'departmentName',
                'semesterName',
                'academicYear',
                'secretaryName'
            )
        );

        return $mpdf->stream();
    }


    public function gradesFinalEvaluation(Course $course)
    {
        \App::setLocale('sq');

        $studyProgram = $course->version->curriculaVersions()->first()->studyProgram;

        $facultyName = $studyProgram->department->faculty->name;

        $departmentName =  $studyProgram->department->name;

        $semester = app('currentSemester');

        $semesterName = $semester->name;

        $academicYear = $semester->academicYear->name;

        

        $secretaryRoleId = \DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_secretary')
            ->first()?->id;

        $secretary = PersonnelAppointment::active()
            ->where('personnel_role_id', $secretaryRoleId)
            ->first();

        $secretaryName = $secretary->personnel->fullname;


        $students = $course->students->sortBy('fullname');
        foreach ($students as $student) {
            $registration = $course->studentRegistrations()->where('student_id', $student->id)->first();
            $isRepeat = $registration ? $registration->isRepeat : null;
            $student->isRepeat = $isRepeat;
        }

        $exams = $course->exams->sortByDesc('type');

        $examGrades = $exams->map(fn($e) => $e->grades()->with(['student', 'exam'])->get());

        
        
        // dd($examGrades);
        $allGrades = $examGrades->flatten();
        $studentGrades = $allGrades->groupBy('student.id');


        $studentOverallPoints = $studentGrades->mapWithKeys(function($studentExamGrades){
            $student = $studentExamGrades->first()->student;
        
            return [$student->id => $this->calculateOverallPoints($studentExamGrades)];
        });

        // dd($studentOverallPoints);

        $mpdf = Pdf::loadView(
            'print.courses.final_evaluation_table.grades_final_evaluation_table',[],
            compact('course', 'exams', 'secretaryName', 'studyProgram',
                    'facultyName', 'departmentName', 'semesterName', 'academicYear', 
                    'students', 'examGrades', 'studentOverallPoints'),['format' => 'A4-L']
        );

        return $mpdf->stream();
    }
    
    private function calculateOverallPoints($grades){
        $overall = 0;
        foreach($grades as $grade) {
            $overall += $grade->grade_point / $grade->exam->over_point * $grade->exam->percent;
        }
        return $overall;
    }
}
