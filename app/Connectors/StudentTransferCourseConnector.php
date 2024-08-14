<?php

namespace App\Connectors;

class StudentTransferCourseConnector extends Connector
{
    public function columnMap()
    {
        return [
            'student_transfer_course_id' => 'id',
            'course_id' => ['course_id', fn($g) => ($g != 0) ? $g : null],
            'student_id' => 'student_id',
            'grade_type' => 'grade_type',
            'grade_point' => 'grade_point',
            'grade_letter' => 'grade_letter',
            'grade_over_four' => 'grade_over_four',
            'grade_over_ten' => 'grade_over_ten',
            'transfer_id' => 'transfer_id',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
