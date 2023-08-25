<?php

namespace App\Providers;

use App\ConnectorsInv\AdmissionPreviousEducationConnectorInv;
use App\ConnectorsInv\AdmissionsConnectorInv;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class TransferDataToOldBisProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        return;
        DB::listen(function (QueryExecuted $query) {
            if ($query->connectionName === 'vps') return;

            $parsedQuery = new \marcocesarato\sqlparser\LightSQLParser($query->sql);
            $method = $parsedQuery->getMethod();

            if (!in_array($method, ['SELECT'])) {
                $table = $parsedQuery->getTable();
                $fields = $parsedQuery->getFields();
                $values =  $query->bindings;

                // if(in_array($table, ['admissions', 'admission_previous_education'])) return;
                // if (
                //     ($method === 'INSERT' && $table === 'admissions')
                //     || ($method === 'INSERT' && $table === 'admission_previous_education')
                //     || ($method === 'UPDATE' && $table === 'admissions')
                // ) {

                //     return;
                // }


                // dd([
                //     'table' => $table,
                //     'fields' => $fields,
                //     'values' => $values,
                // ]);

                // try{
                $invertor = (new ($this->convertTableToInverseConnector($table)));
                $invertedData = $invertor->invert($fields, $values);
                // dd([$invertor->remoteTable, $invertedData]);

                switch ($method) {
                    case 'INSERT':
                        return DB::connection('vps')
                            ->table($invertor->remoteTable)
                            ->insert($invertedData);
                    case 'UPDATE':
                        return DB::connection('vps')
                            ->table($invertor->remoteTable)
                            ->update($invertedData);
                }

                // }
                // catch(Exception $e) {
                //     dd($e);
                // }
                dd($query);
            }
        });
    }


    private function convertTableToInverseConnector($table)
    {
        switch ($table) {
            case 'admissions':
                return AdmissionsConnectorInv::class;
            case 'admission_previous_education':
                return AdmissionPreviousEducationConnectorInv::class;
        }
    }
}
