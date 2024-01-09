<?php

namespace App\ConnectorsInv;

class StudentGraduationConnectorInv extends ConnectorInv
{
    public $remoteTable = 'student_graduations';
    public $localTable = 'student_graduations';
    public $remotePrimaryKey = 'graduation_id';

    public function columnInvMap()
    {
        return [
            'id' => 'graduation_id',
            'student_id' => 'student_id',
            'thesis_defence_date' => 'thesis_defence_date',
            'graduation_date' => 'graduation_date',
            'graduation_decision_date' => 'graduation_decision_date',
            'graduation_decision_number' => 'graduation_decision_number',
            'graduation_diploma_no' => 'graduation_diploma_no',
            'graduation_issue_date' => 'graduation_issue_date',
            'graduation_is_reg_docs' => ['graduation_is_reg_docs', fn ($s) => $s ? 1 : 0],
            'graduation_is_grad_docs' => ['graduation_is_grad_docs', fn ($s) => $s ? 1 : 0],
            'graduation_is_finalized' => ['graduation_is_finalized', fn ($s) => $s ? 1 : 0],
            'graduation_finalized_date' => 'graduation_finalized_date',
            'thesis_name' => 'thesis_name_sh',
            'thesis_name_en' => 'thesis_name_en',
            'diploma_withdrawn' => 'diploma_withdrawn',
            'diploma_register_no' => 'diploma_register_no',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
