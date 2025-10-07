<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Models\Course;
use App\Models\CourseExam;
use App\Models\PersonnelAppointment;
use App\Models\Student;
use \rigestshala\LaravelPdf\Facades\Pdf;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;

class PrintController extends Controller
{
    public function studentContract(Student $student, $lang)
    {
        App::setLocale($lang);

        $locale = App::currentLocale();
 
        if (App::isLocale('en')) {
            if ($student->studyProgram->type === 'bachelor') {
                $view = 'print.contracts.2024.english.bachelor';
            } elseif ($student->studyProgram->master_type === 'science') {
                $view = 'print.contracts.2024.english.master_sci';
            } elseif ($student->studyProgram->master_type === 'professional' && $student->study_program_id != 45) {
                $view = 'print.contracts.2024.english.master_pro';
            } elseif ($student->study_program_id == 45) {
                $view = 'print.contracts.2024.english.psycho_pedagogical';
            }else {
                return response('Invalid program type.', 400);
            }
        } else {
            if ($student->studyProgram->type === 'bachelor') {
                $view = 'print.contracts.2024.bachelor';
            } elseif ($student->studyProgram->master_type === 'science') {
                $view = 'print.contracts.2024.master_sci';
            } elseif ($student->studyProgram->master_type === 'professional' && $student->study_program_id != 45) {
                $view = 'print.contracts.2024.master_pro';
            } elseif ($student->study_program_id == 45) {
                $view = 'print.contracts.2024.psycho_pedagogical';
            }else {
                return response('Invalid program type.', 400);
            }
        }

        $view = 'print.contracts.2025.PIND_with_excellence_scholarship';
        // $view = 'print.contracts.2025.PIND_with_institutional_discount';
        // $view = 'print.contracts.2025.first_cycle_with_excellence_scholarship';

        $fileName = $student->fullname . ' - Contract.pdf';

        $mpdf = Pdf::loadView($view, compact('student', 'fileName'));

        // return  $mpdf->download($fileName);
        return  $mpdf->stream();
    }

    public function studentCertificate(Student $student, $locale = 'en')
    {
        if($student->status === 'graduated' || $student->status === 'terminated') abort(403);

        App::setLocale($locale);

        $fileName = $student->fullname . ' - Certificate.pdf';

        $mpdf = Pdf::loadView('print.student_affairs.student_certificate', compact('student', 'fileName'));

        return $mpdf->download($fileName);
    }

    public function studentCourseDesc(Student $student, $locale = 'en')
    {
        App::setLocale($locale);

        $semesterCourses = $student->courses->where('is_sealed')->groupBy('code')
            ->map(fn($cList) => $cList->sortBy('semester_id')->first())
            ->sortBy('id')
            ->groupBy('semester_id');

        $mpdf = Pdf::loadView('print.student_affairs.student_course_desc_new', compact('student', 'semesterCourses'));

        $mpdf->shrink_tables_to_fit=0;

        return $mpdf->stream();
    }


    public function progressReport(Student $student)
    {
        $url = 'https://bis.beder.edu.al/transcript-info-json?code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd&student_no=' . $student->number;

        $client = new Client();
        $response = $client->get($url);
        $jsonData = $response->getBody();

        $data = json_decode($jsonData, true);

        // return $data;

        $targetYear = '2022-2023';
        $filteredSemesters = [];

        foreach ($data['transcript']['semesters'] as $semester) {
            if ($semester['year'] === $targetYear) {
                $filteredSemesters[] = $semester;
            }
        }
        $registrationDate = $student->reg_date;

        $registrationDate = Carbon::parse($registrationDate);
        $currentDate = Carbon::now();

        $yearOfStudies = $currentDate->diffInYears($registrationDate) + 1;

        $fileName = $student->fullname . '.pdf';

        $mpdf = Pdf::loadView('print.student_affairs.student_progress_report', compact('data', 'filteredSemesters', 'student', 'yearOfStudies', 'fileName'));

        return $mpdf->stream($fileName);
    }

    public function courseSyllabus($locale, ?StudyProgram $studyProgram, Course $course)
    {
        App::setLocale($locale);
    
        if ($studyProgram) {
            // Logic when studyProgram is provided
            $courseInCurricula = $studyProgram->curricula->courses
                ->where('pivot.course_definition_version_id', $course->version_id)
                ->first();
            
            $courseType = $courseInCurricula->pivot->type ?? 'N/A';
        } else {
            // Logic when studyProgram is not provided
            $courseType = $course->type ?? 'N/A';
        }
    
        $fileName = strtolower($course->code . '_syllabus.pdf');
        $fileName = str_replace(' ', '_', $fileName);
    
        $pdf = Pdf::loadView('print.courses.syllabus', compact('course', 'fileName', 'courseType'));
    
        return $pdf->stream($fileName);
    }


    public function courseAttendanceList(Course $course, $docType)
    {
        App::setLocale('sq');

        $department = $course->department;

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

    public function combinedCourseAttendanceList(Course $course)
    {
        // App::setLocale('sq');

        $department = $course->department;

        $facultyName = $department->faculty->name;

        $departmentName = $department->name;

        $semester = app('currentSemester');

        $semesterName = $semester->name;

        $academicYear = $semester->academicYear->name;

        
        $hourTypes = [];

        // Check and include hour types with more than 0 hours per week
        if ($course->lecture_hour_per_week > 0) {
            $hourTypes[] = [
                'name' => $course->lecture_hour_per_week > 1 ? 'leksione' : 'leksion',
                'name_en' => $course->lecture_hour_per_week > 1 ? 'lectures' : 'lecture',
                'hours' => ceil($course->lecture_hour_per_week),
            ];
        }
    
        if ($course->seminar_hour_per_week > 0) {
            $hourTypes[] = [
                'name' => $course->seminar_hour_per_week > 1 ? 'seminare' : 'seminar',
                'name_en' => $course->seminar_hour_per_week > 1 ? 'seminars' : 'seminar',
                'hours' => ceil($course->seminar_hour_per_week),
            ];
        }
    
        if ($course->lab_hour_per_week > 0) {
            $hourTypes[] = [
                'name' => $course->lab_hour_per_week > 1 ? 'laboratore' : 'laborator',
                'name_en' => $course->lab_hour_per_week > 1 ? 'laborators' : 'laborator',
                'hours' => ceil($course->lab_hour_per_week),
            ];
        }
    
        $hourCount = array_sum(array_column($hourTypes, 'hours'));

        $mpdf = Pdf::loadView(
            'print.courses.attendance_list_combined',[],
            compact(
                'course',
                'facultyName',
                'departmentName',
                'semesterName',
                'academicYear',
                'hourCount',
                'hourTypes'
            ),
            ['format' => 'A4-P', 'margin_top' => 20, 'margin_bottom' => 20]
        );

        return $mpdf->download($course->code . '_attendance_list.pdf');
        return $mpdf->stream();
    }

    public function examAttendanceList(Course $course, CourseExam $exam)
    {
        App::setLocale('sq');

        $studyProgram = $course->version->curriculaVersions()->first()->studyProgram;

        $facultyName = $studyProgram->department->faculty->name;

        $departmentName = $course->department->name;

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
        App::setLocale('sq');

        $studyProgram = $course->version->curriculaVersions()->first()->studyProgram;

        $facultyName = $studyProgram->department->faculty->name;

        $department = $course->department;
        $departmentName = $department->name;
        $departmentNameEn = $department->name_en;

        $semester = app('currentSemester');

        $semesterName = $semester->name;

        $academicYear = $semester->academicYear->name;

        $schoolUnits = [
            59 => 'Department of Education and English Language',
            61 => 'Department of Economy and Business',
            56 => 'Department of Computer Sciences',
            42 => 'Department of Islamic Sciences',
            39 => 'Department of Communication Sciences',
            43 => 'Department of Law',
        ];
    
        $schoolUnitId = array_search(trim($departmentNameEn), $schoolUnits) ?? null;

        $secretaryRoleId = \DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_coordinator')
            ->first()?->id;

        $secretary = PersonnelAppointment::active()
            ->where('personnel_role_id', $secretaryRoleId)
            ->where('school_unit_id', $schoolUnitId)
            ->first();

        $secretaryName = $secretary?->personnel->full_name_with_title;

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


    public function gradesFinalEvaluation(Course $course, $locale = 'en')
    {
        App::setLocale('sq');
        
        $studyProgram = $course->version->curriculaVersions()->first()->studyProgram;
        
        $facultyName = $studyProgram->department->faculty->name;
        
        $department = $course->department;
        $departmentName = $department->name;
        $departmentNameEn = $department->name_en;
        
        $semester = app('currentSemester');
        
        $semesterName = $semester->name;
        
        $academicYear = $semester->academicYear->name;
        
        $schoolUnits = [
            'Department of Education and English Language' => 59,
            'Department of Economy and Business' => 61,
            'Department of Computer Sciences' => 56,
            'Department of Islamic Sciences' => 42,
            'Department of Communication Sciences' => 39,
            'Department of Law' => 43,
        ];

        $schoolUnitId = $schoolUnits[trim($departmentNameEn)] ?? null;

        $secretaryRoleId = \DB::table('personnel_roles')->select('id')
            ->where('bis_role_key', 'bis_department_coordinator')
            ->first()?->id;

        $secretary = PersonnelAppointment::active()
            ->where('personnel_role_id', $secretaryRoleId)
            ->where('school_unit_id', $schoolUnitId)
            ->first();

        $secretaryName = $secretary?->personnel->fullname;
        
        $fileName = strtolower($course->code . '_final_eval_table.pdf');
        $fileName = str_replace(' ', '_', $fileName);
        
        // $gradeCalculator = app('gradeCalculator');
        // $allStudentsWithGrades = $gradeCalculator->calculateOverallGrades($course->id);
        
        $allStudentsWithGrades = json_decode($course->finalGradeData->data, true);
            
        $mpdf = Pdf::loadView(
            'print.courses.final_evaluation_table.grades_final_evaluation_table',[],
            compact('course', 'secretaryName', 'studyProgram', 'fileName', 'facultyName', 
            'departmentName', 'semesterName', 'academicYear', 'allStudentsWithGrades'),
            [
                'format' => 'A4-L',
                'margin_top' => 25, //distance in mm from top of page to start of text (ignoring any headers)
                'margin_left' => 15,
                'margin_right' => 15, 
                'margin_header' => 5, //distance in mm from top of page to start of header
                'margin_footer' => 5, //distance in mm from bottom of page to bottom of footer
            ]
        );
      

        return $mpdf->stream();
       
    }

    public function terminationDocument(Student $student, $locale = 'en')
    {
        if($student->status != 'terminated') abort(403);

        App::setLocale($locale);

        $fileName = $student->fullname . ' - termination_document.pdf';

        $mpdf = Pdf::loadView('print.student_affairs.termination_document', compact('student', 'fileName'));

        return $mpdf->download($fileName);
    }

    public function graduationCertificate(Student $student, $locale)
    {
        if($student->status == 'terminated'){
            echo '<h2>Student is terminated!</h2>';
            die();
        }

        App::setLocale($locale);

        $fileName = $student->fullname . '_graduation_certificate.pdf';

        if ($locale === 'sq') {
            $fileName = $student->fullname . '_vertetim_diplomimi.pdf';
        }

        $diplomaOrCertificate = $student->study_program_id != 45
            ? trans('graduation_certificate.diploma')
            : trans('graduation_certificate.certificate');

        $translatedText = trans('graduation_certificate.text', [
            'study_program' => $student->studyProgram->name,
            'graduation_date' => $student->graduation->graduation_date->format('d.m.Y'),
            'diploma_or_certificate' => $diplomaOrCertificate
        ]);

        $mpdf = Pdf::loadView('print.student_affairs.graduation.certificate', compact('student', 'fileName', 'translatedText'));

        return $mpdf->stream();//$mpdf->download($fileName);
    }



    public function registrationForm(Student $student, $lang)
    {
        App::setLocale($lang);
        $studentName = strtolower(str_replace([' ', '/', '\\'], '_',  $student->fullName));
        $fileName = $studentName . '_formulari_regjistrimit_' . date('d_m_Y') . '.pdf';

        if ($lang === 'en') {
            $fileName = $studentName . '_registration_form_' . date('d_m_Y') . '.pdf';
        }

        $mpdf = Pdf::loadView('print.student_affairs.registration_form', [], compact('student', 'fileName'),
        [
            'format' => 'A4',
            'margin_top' => 15,
            'margin_bottom' => 20,
            'margin_footer' => 5,
        ]);


        return $mpdf->stream();//$mpdf->download($fileName);
    }


}
