<?php

namespace App\Connectors;

class SemesterConnector extends Connector
{
    // protected function modifyQuery($query)
    // {
    //     return $query->whereIn('semester_type', [1, 2]);
    // }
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
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'semester_week_count' => 'week_count',
            'semester_type' => ['type', fn($type) => $type == 1 ? 'normal' : 'summer'],
        ];
    }
}

