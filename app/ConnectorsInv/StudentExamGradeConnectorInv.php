<?php

namespace App\ConnectorsInv;

class StudentExamGradeConnectorInv extends ConnectorInv
{
    public $remoteTable = 'student_exam_grades';
    public $localTable = 'student_exam_grades';
    public $remotePrimaryKey = 'grade_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'grade_uuid',
            'old_id' => 'grade_id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'exam_id' => 'exam_uuid',
            'semester_id' => 'semester_id',
            'grade_point' => 'grade_point',
            'grade_type' => $this->zeroIsFalse('grade_type'),
            'grade_letter' => ['grade_letter', fn($g) => ($g === 'I' || $g === 'P') ? $g : null],
            'student_attended' => $this->zeroIsFalse('student_attended'),
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}

