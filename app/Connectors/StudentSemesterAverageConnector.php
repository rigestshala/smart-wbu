<?php

namespace App\Connectors;

class StudentSemesterAverageConnector extends Connector
{
    public function columnMap()
    {
        return [
            'semester_average_id' => 'id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'credit_attempted' => 'credit_attempted',
            'credit_completed' => 'credit_completed',
            'ects_attempted' => 'ects_attempted',
            'ects_completed' => 'ects_completed',
            'grade_points' => 'grade_points',
            'gpa' => 'gpa',
            'total_credit_attempted' => 'total_credit_attempted',
            'total_credit_completed' => 'total_credit_completed',
            'total_ects_attempted' => 'total_ects_attempted',
            'total_ects_completed' => 'total_ects_completed',
            'total_grade_points' => 'total_grade_points',
            'cgpa' => 'cgpa',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
