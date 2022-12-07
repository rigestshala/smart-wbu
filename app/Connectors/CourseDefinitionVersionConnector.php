<?php

namespace App\Connectors;

class CourseDefinitionVersionConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNotIn('department_id', [0]);
    }

    public function columnMap()
    {
        return [
            'id' => 'id',
            'code' => 'code',
            'name' => 'name',
            'name_en' => 'name_en',
            'level' => 'level',
            'department_id' => 'department_id',
            'lecture_hour_per_week' => 'lecture_hour_per_week',
            'seminar_hour_per_week' => 'seminar_hour_per_week',
            'lab_hour_per_week' => 'lab_hour_per_week',
            'credit' => 'credit',
            'ects' => 'ects',
            'start_year' => 'start_year',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
            'deleted_at' => $this->trueIsNow('deleted_at'),
        ];
    }
}