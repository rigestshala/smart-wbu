<?php

namespace App\Connectors;

class StudentGraduationConnector extends Connector
{
    public function columnMap()
    {
        return [
            'graduation_id' => 'id',
            'student_id' => 'student_id',
            'thesis_defence_date' => 'thesis_defence_date',
            'graduation_date' => 'graduation_date',
            'graduation_decision_date' => 'graduation_decision_date',
            'graduation_decision_number' => 'graduation_decision_number',
            'graduation_diploma_no' => 'graduation_diploma_no',
            'graduation_issue_date' => 'graduation_issue_date',
            'graduation_is_reg_docs' =>  $this->zeroIsFalse('graduation_is_reg_docs'),
            'graduation_is_grad_docs' =>  $this->zeroIsFalse('graduation_is_grad_docs'),
            'graduation_is_finalized' =>  $this->zeroIsFalse('graduation_is_finalized'),
            'graduation_finalized_date' => 'graduation_finalized_date',
            'thesis_name_sh' => 'thesis_name',
            'thesis_name_en' => 'thesis_name_en',
            'diploma_withdrawn' => 'diploma_withdrawn',
            'diploma_register_no' => $this->convertToInt('diploma_register_no'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
