<?php

namespace App\Connectors;

class CourseTextbookConnector extends Connector
{
    public $remoteTable = 'course_textbooks';
    public $localTable = 'course_textbooks';
    public $remotePrimaryKey = 'textbook_id';
    public $runUpdateUuid = true; 

    public function modifyQuery($query)
    {
        $textbooksCourseIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('course_textbooks')->pluck('course_id');
        $localCourseIds = \DB::table('courses')->pluck('id');

        $notAvailableCourses = $textbooksCourseIds->diff($localCourseIds)->values()->unique();

        return $query->whereNotIn('course_id', $notAvailableCourses->toArray());
    }

    public function columnMap()
    {
        return [
            'textbook_uuid' => 'id',
            'textbook_id' => 'old_id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'textbook' => 'textbook',
            'book_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}