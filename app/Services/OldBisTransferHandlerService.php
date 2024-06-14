<?php

namespace App\Services;

use App\ConnectorsInv\AdmissionApplicationConnectorInv;
use App\ConnectorsInv\AdmissionLanguageConnectorInv;
use App\ConnectorsInv\AdmissionPreviousEducationConnectorInv;
use App\ConnectorsInv\AdmissionsConnectorInv;
use App\ConnectorsInv\AdmissionStudyProgramsConnectorInv;
use App\ConnectorsInv\StudentConnectorInv;
use App\ConnectorsInv\StudentDocumentConnectorInv;
use App\ConnectorsInv\StudentPreviousEducationConnectorInv;
use App\ConnectorsInv\UserConnectorInv;
use App\ConnectorsInv\StudentLanguageInfoConnectorInv;
use App\ConnectorsInv\StudentFeeConnectorInv;
use App\ConnectorsInv\StudentRegistrationPaymentConnectorInv;
use App\ConnectorsInv\PersonnelConnectorInv;
use App\ConnectorsInv\PersonnelEducationInfoConnectorInv;
use App\ConnectorsInv\PersonnelTrainingInfoConnectorInv;
use App\ConnectorsInv\PersonnelLanguageInfoConnectorInv;
use App\ConnectorsInv\PersonnelAppointmentConnectorInv;
use App\ConnectorsInv\PersonnelPublicationConnectorInv;
use App\ConnectorsInv\PersonnelContactConnectorInv;
use App\ConnectorsInv\PersonnelDocumentConnectorInv;
use App\ConnectorsInv\PersonnelCourseConnectorInv;
use App\ConnectorsInv\CourseConnectorInv;
use App\ConnectorsInv\StudentTerminationConnectorInv;
use App\ConnectorsInv\StudentGraduationConnectorInv;
use App\ConnectorsInv\CourseExamConnectorInv;
use App\ConnectorsInv\StudentDiplomaConnectorInv;
use App\ConnectorsInv\SyllabusConnectorInv;
use App\ConnectorsInv\SyllabusOutcomeConnectorInv;
use App\ConnectorsInv\SyllabusOutlineConnectorInv;
use App\ConnectorsInv\CourseTextbookConnectorInv;
use App\ConnectorsInv\CourseReferenceConnectorInv;
use App\ConnectorsInv\CourseAttendanceConnectorInv;
use App\ConnectorsInv\CourseAttendanceDetailConnectorInv;
use App\ConnectorsInv\StudentExamGradeConnectorInv;
use App\ConnectorsInv\StudentFinalGradeConnectorInv;
use Illuminate\Support\Facades\DB;

class OldBisTransferHandlerService
{

    private $query, $method, $table, $fields, $wheres, $values, $parsedQuery;
    private $invertedFields, $invertedWheres;

    private $supportedMethods = ['INSERT', 'UPDATE'];

    private $supportedTables = [
        'admissions',
        'admission_previous_education',
        'admission_applications',
        'students',
        'users',
        'student_documents',
        'student_previous_education',
        'admission_languages',
        'student_language_info',
        'student_fees',
        'student_registration_payments',
        'personnel',
        'personnel_education_info',
        'personnel_training_info',
        'personnel_language_info',
        'personnel_appointments',
        'personnel_publications',
        'personnel_contact',
        'personnel_documents',
        'personnel_courses',
        'courses',
        'student_terminations',
        'student_graduations',
        'course_exams',
        'student_diplomas',
        'syllabuses',
        'syllabus_outcomes',
        'syllabus_outlines',
        'course_textbooks',
        'course_references',
        'student_exam_grades',
        'student_final_grades',
        // 'course_attendances',
        // 'course_attendance_details',
    ];

    private $exceptionTables = [
        // 'admission_study_programs',
    ];

    public function __construct($query)
    {

        $this->parsedQuery = new QueryParserService($query->sql);

        $this->query = $query;
        $this->method = $this->parsedQuery->getMethod();
        $this->table = $this->parsedQuery->getTable();
        $this->fields = $this->parsedQuery->getFields();
        $this->values =  $query->bindings;
        
        $this->wheres = $this->parsedQuery->getWhere();
    }

    public function run()
    {
        $allowedTables = [...$this->supportedTables, ...$this->exceptionTables];
        $allowedMethods = $this->supportedMethods;
        
        if (! in_array($this->method, $allowedMethods)) return;
        if (! in_array($this->table, $allowedTables)) {
            return;
            dd($this->query); 
            return;
        }
        
        if (in_array($this->table, $this->exceptionTables)) return $this->exceptionInvertors();

        if($this->table === 'admission_previous_education') \Log::info(json_encode([$this->query, $this->query->bindings]));

        $invertor = (new ($this->convertTableToInverseConnector($this->table)));

        if($this->method === 'INSERT') {
            $className = 'App\\Models\\' . \Str::replace(' ', '', \Str::headline(\Str::singular($this->table)));
    
            if(class_exists($className)) {
                $model = new $className;
            }
    
            if($keyName = $model?->getKeyName()) {
                if(!in_array($keyName, $this->fields)) {
                    $this->fields[] = $keyName;
                    $this->values[] = $model?->max($keyName);
                }
            }
        }

        ['fields' => $this->invertedFields, 'wheres' => $this->invertedWheres] = $invertor->invert($this->fields, $this->values, $this->wheres);

 
        // $this->debug();

        $connection = DB::connection('vps')->table($invertor->remoteTable);

        switch ($this->method) {
            case 'INSERT':
                return $connection->insert($this->invertedFields);
            case 'UPDATE':
                $normalWheres = array_map(function ($v) {
                    return array_map(function ($x) {
                        return $x === '_null_' ? null : $x;
                    }, array_filter(array_values($v), fn($z) => $z !== null));
                }, $this->invertedWheres['normal']);
    
                $inWheres = $this->invertedWheres['in'];
        
                $c =  $connection->where($normalWheres);
                foreach($inWheres as $w) {
                    $value = $w['value'] === '_null_' ? null : $w['value'];
                    $c->whereIn($w['column'], $value);
                }

                \Log::info(json_encode($c->toSql()));
                if(collect($this->invertedWheres['normal'])->contains(['column' => '0', 'operation' => '=', 'value' => '1']) === false) {
                    $c->update($this->invertedFields);
                }
        }
    }


    private function convertTableToInverseConnector($table)
    {
        switch ($table) {
            case 'admissions':
                return AdmissionsConnectorInv::class;
            case 'admission_previous_education':
                return AdmissionPreviousEducationConnectorInv::class;
            case 'admission_applications':
                return AdmissionApplicationConnectorInv::class;
            case 'students':
                return StudentConnectorInv::class;
            case 'users':
                return UserConnectorInv::class;
            case 'student_documents':
                return StudentDocumentConnectorInv::class;
            case 'student_previous_education':
                return StudentPreviousEducationConnectorInv::class;
            case 'admission_languages':
                return AdmissionLanguageConnectorInv::class;
            case 'student_language_info':
                return StudentLanguageInfoConnectorInv::class;
            case 'student_fees':
                return StudentFeeConnectorInv::class;
            case 'student_registration_payments':
                return StudentRegistrationPaymentConnectorInv::class;
            case 'personnel':
                return PersonnelConnectorInv::class;
            case 'personnel_education_info':
                return PersonnelEducationInfoConnectorInv::class;
            case 'personnel_training_info':
                return PersonnelTrainingInfoConnectorInv::class;
            case 'personnel_language_info':
                return PersonnelLanguageInfoConnectorInv::class;
            case 'personnel_appointments':
                return PersonnelAppointmentConnectorInv::class;
            case 'personnel_publications':
                return PersonnelPublicationConnectorInv::class;
            case 'personnel_contact':
                return PersonnelContactConnectorInv::class;
            case 'personnel_documents':
                return PersonnelDocumentConnectorInv::class;
            case 'personnel_courses':
                return PersonnelCourseConnectorInv::class;
            case 'courses':
                return CourseConnectorInv::class;
            case 'student_terminations':
                return StudentTerminationConnectorInv::class;
            case 'student_graduations':
                return StudentGraduationConnectorInv::class;
            case 'course_exams':
                return CourseExamConnectorInv::class;
            case 'student_diplomas':
                return StudentDiplomaConnectorInv::class;
            case 'syllabuses':
                return SyllabusConnectorInv::class;
            case 'syllabus_outcomes':
            return SyllabusOutcomeConnectorInv::class;
            case 'syllabus_outlines':
                return SyllabusOutlineConnectorInv::class;
            case 'course_textbooks':
                return CourseTextbookConnectorInv::class;
            case 'course_references':
                return CourseReferenceConnectorInv::class;
            case 'course_attendances':
                return CourseAttendanceConnectorInv::class;
            case 'course_attendance_details':
                return CourseAttendanceDetailConnectorInv::class;
            case 'student_exam_grades':
                return StudentExamGradeConnectorInv::class;
            case 'student_final_grades':
                return StudentFinalGradeConnectorInv::class;
        }
    }

    private function exceptionInvertors()
    {
        if ($this->table === 'admission_study_programs') return AdmissionStudyProgramsConnectorInv::run(null, null, $this->values);
    }

    private function debug() {
        $dd = [
            'query' => $this->query->sql,
            'table' => $this->table,
            'fields' => $this->fields,
            'values' => $this->values,
            'parsed' => $this->parsedQuery,
            'where' => $this->wheres,
            'inv' => ['fields' => $this->invertedFields, 'wheres' => array_map(function ($v) {
                return array_map(function ($x) {
                    return $x === '_null_' ? null : $x;
                }, array_filter(array_values($v)));
            }, $this->invertedWheres)],
        ];
        dd($dd);
    }
}
