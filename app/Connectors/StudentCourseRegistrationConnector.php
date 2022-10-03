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
            'student_course_reg_id' => 'id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'program_rel_id' => 'study_program_id',
            'approval_status' => $this->oneIsApproved('approval_status'),
            'updated_by' => $this->oneIsStudent('updated_by'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'course_list_status' => $this->zeroIsInactive('course_list_status'),
            'add_drop' => 'add_drop',
            'add_drop_status' => 'add_drop_status',
            'add_drop_update_date' => $this->isDate('add_drop_update_date'),
        ];
    }
}
