<?php

namespace App\Connectors;

class SemesterConnector extends Connector
{

    public function columnMap()
    {
        return [
            'semester_id' => 'id',
            'year_id' => 'year_id',
            'semester_start_date' => 'start_date_bachelor',
            'semester_end_date' => 'end_date_bachelor',
            'semester_start_date_1' => 'start_date_master',
            'semester_end_date_1' => 'end_date_master',
            'semester_name' => 'name',
            'semester_name_en' => 'name_en',
            'semester_name_en_1' => $this->nameToNumber('number'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'semester_week_count' => 'week_count',
            'semester_type' => ['type', fn($type) => $type == 1 ? 'normal' : ( $type == 2 ? 'summer' : 'other')],
        ];
    }
}

