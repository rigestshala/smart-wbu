<?php

namespace App\Connectors;

class UniversityFeeConnector extends Connector
{

    public function modifyQuery($query){
        return $query->whereNotIn('program_rel_id', [10, 14, 21]);
    }

    public function columnMap(){
        return [
            'fee_id' => 'id',
            'year_id' => 'year_id',
            'program_type_id' => $this->oneIsBachelor('study_program_type'),
            'program_rel_id' => 'study_program_id',
            'is_beder' => 'is_beder',
            'country_group' =>  $this->zeroIsThree('fee_category_id'),
            'fee' => 'fee',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
