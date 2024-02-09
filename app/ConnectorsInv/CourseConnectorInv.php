<?php

namespace App\ConnectorsInv;

class CourseConnectorInv extends ConnectorInv
{
    public $remoteTable = 'courses';
    public $localTable = 'courses';
    public $remotePrimaryKey = 'course_id';

    public function columnInvMap()
    {
        return [
            'id' => 'course_id',
            'semester_id' => 'semester_id',
            'department_id' => 'department_id',
            'code' => 'course_code',
            'name' => 'course_name',
            'type' => 'course_type',
            'semester_order' => 'semester_order',
            'lecture_hour_per_week' => 'lecture_hour_per_week',
            'seminar_hour_per_week' => ['seminar_hour_per_week', fn ($e) => intval($e)], //only for localhost
            'lab_hour_per_week' => ['lab_hour_per_week', fn ($e) => intval($e)],  //only for localhost
            'credit' => 'credit',
            'ects' => ['ects', fn ($e) => intval($e)],
            'midterm_count' => 'midterm_count',
            'quiz_count' => 'quiz_count',
            'project_count' => 'project_count',
            'term_project_count' => 'term_project_count',
            'lab_count' => 'lab_count',
            'section_order' => 'section_order',
            'attendance_count' => 'attendance_count',
            'attendance_percent' => 'attendance_percent',
            'midterm_percent' => 'midterm_percent',
            'quiz_percent' => 'quiz_percent',
            'project_percent' => 'project_percent',
            'term_project_percent' => 'term_project_percent',
            'lab_percent' => 'lab_percent',
            'final_percent' => 'final_percent',
            'off_classroom_study_count' => 'off_classrom_study_count',
            'off_classroom_study_hour' => 'off_classrom_study_hour',
            'assignment_count' => 'assignment_count',
            'assignment_hour' => 'assignment_hour',
            'midterm_hour' => 'midterm_hour',
            'final_hour' => 'final_hour',
            'other_count' => 'other_count',
            'other_hour' => 'other_hour',
            'classroom_hours' => 'course_classroom_hours',
            'name_en' => 'course_name_en',
            'old_id' => 'old_id',
            'is_locked' => 'is_locked',
            'grades_finalized' => ['grades_finalized', fn ($d) => $d == true ? 1 : 0],
            'ref_id' => 'ref_id',
            'version_id' => 'version_id',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'comment' => 'comment',
        ];
    }
}
