<?php

namespace App\Connectors;

class StudentFinalGradeConnector extends Connector
{
    public function columnMap()
    {
        return [
            'final_grade_id' => 'id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'semester_id' => $this->convertToInteger('exam_session_id'),
            'course_type' => $this->finalGradeCourseType('course_type'),
            'grade_type' => $this->zeroIsFalse('grade_type'),
            'grade_point' => 'grade_point',
            'grade_letter' => 'grade_letter',
            'grade_over_four' => 'grade_over_four',
            'grade_over_ten' => 'grade_over_ten',
            'is_na' => $this->zeroIsFalse('is_na'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
