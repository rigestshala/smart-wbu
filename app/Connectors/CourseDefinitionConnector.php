<?php

namespace App\Connectors;

class CourseDefinitionConnector extends Connector
{

    public function columnMap()
    {
        return [
            'id' => 'id',
            'code' => 'code',
            'last' => 'last',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
            'deleted_at' => $this->trueIsNow('deleted_at'),
        ];
    }
}