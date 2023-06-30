<?php

namespace App\Connectors;

class StudentExamGradeConnector extends Connector
{
    public function columnMap()
    {
        return [
            'grade_id' => 'id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'exam_id' => 'exam_id',
            'grade_point' => 'grade_point',
            'grade_type' => $this->zeroIsFalse('grade_type'),
            'grade_letter' => ['grade_letter', fn($g) => ($g === 'I' || $g === 'P') ? $g : null],
            'student_attended' => $this->zeroIsFalse('student_attended'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
