<?php

namespace App\Connectors;

class PersonnelCourseConnector extends Connector
{
    public $remoteTable = 'course_assign';
    public $localTable = 'personnel_courses';
    public $remotePrimaryKey = 'course_assign_id';

    public function modifyQuery($query)
    {
        $remoteCourseIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_assign')->pluck('course_id');
        $localCourseIds = \DB::table('courses')->pluck('id');

        $notAvailablePersonnel = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_assign')->whereIn('personnel_id', [0, -1, 103])->pluck('personnel_id');

        $notAvailableCourses = $remoteCourseIds->diff($localCourseIds)->values()->unique();

        return $query->whereNotIn('personnel_id', $notAvailablePersonnel->toArray())->whereNotIn('course_id', $notAvailableCourses->toArray());
    }

    public function columnMap()
    {
        return [
            'course_assign_id' => 'id',
            'course_id' => 'course_id',
            'personnel_id' => 'personnel_id',
            'role_type' => $this->oneIsLecturer('role_type'),
        ];
    }
}
