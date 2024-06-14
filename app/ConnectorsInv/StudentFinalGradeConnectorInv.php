<?php

namespace App\ConnectorsInv;

class StudentFinalGradeConnectorInv extends ConnectorInv
{
    public $remoteTable = 'student_final_grades';
    public $localTable = 'student_final_grades';
    public $remotePrimaryKey = 'final_grade_id';

    public function columnInvMap()
    {
        return [
            'final_grade_id' => 'id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'exam_session_id' => $this->convertToInteger('semester_id'),
            'course_type' => $this->finalGradeCourseType('course_type'),
            'grade_type' => $this->zeroIsFalse('grade_type'),
            'grade_point' => 'grade_point',
            'grade_letter' => 'grade_letter',
            'grade_over_four' => 'grade_over_four',
            'grade_over_ten' => 'grade_over_ten',
            'is_na' => $this->zeroIsFalse('is_na'),
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}

