<?php

namespace App\ConnectorsInv;

use Carbon\Carbon;

abstract class ConnectorInv {
    public $remoteTable;
    public $localTable;

    abstract public function columnInvMap();

    public function invert($fields, $values){
        $newFields = [];
        $cols = $this->columnInvMap();
        foreach($fields as $fIndex => $field) {
            $newCol = $cols[$field] ?? null;
            $newValue = $values[$fIndex];
            if($newCol === null) continue;
            else if(is_array($newCol))
            {
                $calcVal = $newCol[1]($values[$fIndex]);
                $newCol = $newCol[0];
                $newValue = $calcVal;
            }

            $newFields[$newCol] = $newValue;
        }

        return $newFields;
    }

    /* ========================
     * INVERSE FUNCTIONS BELOW
     */

    protected function studentGender($column)
    {
        return [$column, fn ($g) => $g ? 0 : 1];
    }

    protected function oneIsWaiting($column)
    {
        return [$column, fn ($status) => $status == 'waiting' ? 1 : 2];
    }

    protected function isDate($column)
    {
        return [$column, fn ($d) => $d ? Carbon::parse($d)->format('Y-m-d') : null];
    }

    protected function trueIsNow($column)
    {
        return [$column, fn ($d) => $d ? 1 : 0];
    }

    protected function zeroIsNull($column)
    {
        return [$column, fn ($d) => $d === null ? 0 : $d];
    }

    protected function twoIsPassport($column)
    {
        return [$column, fn ($d) => $d == 'passport' ? 2 : 1];
    }

    protected function oneIsSingle($column)
    {
        return [$column, fn ($s) => $s ? 0 : 1];
    }

    protected function twoIsFalse($column)
    {
        return [$column, fn ($d) => $d ? 1 : 2];
    }

    protected function studentEducationType($column)
    {
        return [$column, fn ($type) => $type == 'high school' ? 1 : ($type == 'bachelor' ? 2 : 3)];
    }
    protected function studentSchoolType($column)
    {
        return [$column, fn ($type) => $type == 'public' ? 1 : 2];
    }

}
