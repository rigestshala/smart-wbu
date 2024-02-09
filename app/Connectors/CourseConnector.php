<?php

namespace App\Connectors;

class CourseConnector extends Connector
{

    public function columnMap()
    {
        return [
            'course_id' => 'id',
            'semester_id' => 'semester_id',
            'department_id' => 'department_id',
            'course_code' => 'code',
            'course_name' => 'name',
            'course_type' => 'type',
            'semester_order' => 'semester_order',
            'lecture_hour_per_week' => 'lecture_hour_per_week',
            'seminar_hour_per_week' => 'seminar_hour_per_week',
            'lab_hour_per_week' => 'lab_hour_per_week',
            'credit' => 'credit',
            'ects' => $this->convertToDecimal('ects'),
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
            'off_classrom_study_count' => 'off_classroom_study_count',
            'off_classrom_study_hour' => 'off_classroom_study_hour',
            'assignment_count' => 'assignment_count',
            'assignment_hour' => 'assignment_hour',
            'midterm_hour' => 'midterm_hour',
            'final_hour' => 'final_hour',
            'other_count' => 'other_count',
            'other_hour' => 'other_hour',
            'course_classroom_hours' => 'classroom_hours',
            'course_name_en' => 'name_en',
            'old_id' => 'old_id',
            'is_locked' => 'is_locked',
            'grades_finalized' => $this->zeroIsFalse('grades_finalized'),
            'grades_finalized_1' => $this->zeroIsFalse('is_sealed'),
            'ref_id' => 'ref_id',
            'version_id' => 'version_id',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'comment' => 'comment',
        ];
    }
}
