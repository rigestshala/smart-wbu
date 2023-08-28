<?php

namespace App\ConnectorsInv;

use Illuminate\Support\Facades\DB;

class AdmissionStudyProgramsConnectorInv {
    public static function run($query, $fields, $values) {
        $applicationId = $values[0];
        $programIds = array_filter($values, fn($key) => $key % 2 !== 0, ARRAY_FILTER_USE_KEY);

        DB::connection('vps')
            ->table('admission_form')
            ->where('admission_form_id', $applicationId)
            ->update(['interested_program_ids' => implode(',', $programIds)]);

    }
}