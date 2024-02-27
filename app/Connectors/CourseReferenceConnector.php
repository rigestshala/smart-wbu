<?php

namespace App\Connectors;

class CourseReferenceConnector extends Connector
{
    public $remoteTable = 'course_references';
    public $localTable = 'course_references';
    public $remotePrimaryKey = 'reference_id';
    public $runUpdateUuid = true; 

    public function modifyQuery($query)
    {
        $referencesCourseIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_references')->pluck('course_id');
        $localCourseIds = \DB::table('courses')->pluck('id');

        $notAvailableCourses = $referencesCourseIds->diff($localCourseIds)->values()->unique();

        return $query->whereNotIn('course_id', $notAvailableCourses->toArray());
    }

    public function columnMap()
    {
        return [
            'reference_uuid' => 'id',
            'reference_id' => 'old_id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'reference' => 'reference',
            'reference_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
