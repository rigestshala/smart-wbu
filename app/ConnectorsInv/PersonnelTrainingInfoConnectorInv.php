<?php

namespace App\ConnectorsInv;

class PersonnelTrainingInfoConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_training_info';
    public $localTable = 'personnel_training_info';
    public $remotePrimaryKey = 'training_id';

    public function columnInvMap()
    {
        return [
            'id' => 'training_id',
            'personnel_id' => 'personnel_id',
            'type' => 'type',
            'year_completed' => 'year_completed',
            'institution' => 'institution',
            'country_id' => 'country_id',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'topic' => 'topic',
        ];
    }
}
