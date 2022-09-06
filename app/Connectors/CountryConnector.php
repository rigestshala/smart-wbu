<?php

namespace App\Connectors;

class CountryConnector extends Connector
{

    public function columnMap()
    {
        return [
            'country_id' => 'id',
            'country_name' => 'name',
            'country_name_sh' => 'name_sh',
            'nationality' => 'nationality',
            'nationality_male_sh' => 'nationality_male_sh',
            'nationality_female_sh' => 'nationality_female_sh',
            'nationality_sh' => 'nationality_sh',
        ];
    }
}
