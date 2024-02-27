<?php

namespace App\Connectors;

class StudentCourseRegistrationConnector extends Connector
{
    public $remoteTable = 'student_course_registration';
    public $localTable = 'student_course_registrations';
    public $remotePrimaryKey = 'student_course_reg_id';

    public function modifyQuery($query)
    {
        $remoteStudentIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('student_course_registration')->pluck('student_id');
        $localStudentIds = \DB::table('students')->pluck('id');

        $notAvailableStudents = $remoteStudentIds->diff($localStudentIds)->values()->unique();
        return $query->whereNotIn('student_id', $notAvailableStudents->toArray())->whereNotIn('semester_id', [-57]);
    }
    public function columnMap()
    {
        return [
            'student_course_reg_uuid' => 'id',
            'student_course_reg_id' => 'old_id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'approval_status' => $this->oneIsApproved('course_reg_status'),
            'update_date' => 'created_at',
            'updated_by' => $this->oneIsStudent('course_reg_updated_by'),
            'add_drop' => $this->oneIsApprovedAddDrop('add_drop_status'),
            'add_drop_status' => $this->zeroIsAdvisor('add_drop_updated_by'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
