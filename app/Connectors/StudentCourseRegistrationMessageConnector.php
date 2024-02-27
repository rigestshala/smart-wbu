<?php

namespace App\Connectors;

class StudentCourseRegistrationMessageConnector extends Connector
{
    public function modifyQuery($query)
    {
        $remoteStudentCourseRegIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('student_course_registration_messages')->pluck('student_course_reg_uuid');
        $localStudentCourseRegIds = \DB::table('student_course_registrations')->pluck('id');

        $notAvailableStudents = $remoteStudentCourseRegIds->diff($localStudentCourseRegIds)->values()->unique();
        // dd($notAvailableStudents->toArray());
        return $query->whereNotIn('student_course_reg_uuid', $notAvailableStudents->toArray());
    }

    public function columnMap()
    {
        return [
            'student_course_reg_uuid' => 'student_course_reg_id',
            'message_from' => $this->oneIsStudent('message_from'),
            'message' => 'message',
            'message_status' => $this->oneIsApproved('message_status'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
