<?php

namespace App\Connectors;

class CurriculaDefinitionVersionCourseConnector extends Connector
{

    public function columnMap()
    {
        return [
            'id' => 'id',
            'curricula_definition_version_id' => 'curricula_definition_version_id',
            'course_definition_version_id' => $this->zeroIsNull('course_definition_version_id'),
            'semester' => 'semester',
            'type' => 'type',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
            'deleted_at' => 'deleted_at',
        ];
    }
}