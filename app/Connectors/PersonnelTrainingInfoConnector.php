<?php

namespace App\Connectors;

class PersonnelTrainingInfoConnector extends Connector
{
    public $remoteTable = 'personnel_training_info';

    public function modifyQuery($query)
    {
        return $query
            ->whereNot('country_id', 0)
            ->whereNot('personnel_id', 137);
    }

    public function columnMap()
    {
        return [
            'training_id' => 'id',
            'type' => 'type',
            'year_completed' => 'year_completed',
            'institution' => 'institution',
            'country_id' => 'country_id',
            'status' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'personnel_id' => 'personnel_id',
            'topic' => 'topic',
        ];
    }
}
