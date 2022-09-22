<?php

namespace App\Connectors;

class SyllabusConnector extends Connector
{
    public $remoteTable = 'syllabuses';
    public $localTable = 'syllabuses';
    public $remotePrimaryKey = 'syllabus_id';

    public function modifyQuery($query)
    {
        $syllabusCourseIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('syllabuses')->pluck('course_id');
        $localCourseIds = \DB::table('courses')->pluck('id');

        $notAvailableCourses = $syllabusCourseIds->diff($localCourseIds)->values()->unique();

        return $query->whereNotIn('course_id', $notAvailableCourses->toArray());
    }

    public function columnMap()
    {
        return [
            'syllabus_id' => 'id',
            'semester_id' => 'semester_id',
            'course_id' => 'course_id',
            'section_order' => 'section_order',
            'course_desc' => 'course_desc',
            'course_objective' => 'course_objective',
            'syllabus_lang_id' => 'syllabus_lang_id',
            'basic_concepts' => 'basic_concepts',
            'lecturer_notes' => 'lecturer_notes',
            'is_locked' => $this->zeroIsFalse('is_locked'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
