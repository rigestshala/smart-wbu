<?php

namespace App\ConnectorsInv;

use Carbon\Carbon;

abstract class ConnectorInv
{
    public $remoteTable;
    public $localTable;
    public $remotePrimaryKey;

    abstract public function columnInvMap();

    public function invert($fields, $values, $wheres)
    {
        // dd($fields, $values, $wheres);
        $newFields = $this->invertFields($fields, $values);
        $newWheres = $this->invertWheres($fields, $values, $wheres);

        return ['fields' => $newFields, 'wheres' => $newWheres];
    }

    private function invertQualifiedField($field) {
        $exploded = explode('.', $field, 2);
        if(count($exploded) > 1) {
            $exploded[0] = $this->remoteTable;
        }

        return array_reverse($exploded);
    }

    private function invertFields($fields, $values) {
        $newFields = [];
        $cols = $this->columnInvMap();
        foreach ($fields as $fIndex => $field) {
            $newColName = $this->invertQualifiedField($field);
            
            $newCol[0] = $cols[$newColName[0]] ?? null;
            if ($newCol[0] === null) continue;
            $newValue = $values[$fIndex];
            if (is_array($newCol[0])) {
                $calcVal = $newCol[0][1]($values[$fIndex]);
                $newCol[0] = $newCol[0][0];
                $newValue = $calcVal;
            }

            $newColName = implode('.', array_reverse($newCol));
            $newFields[$newColName] = $newValue;
        }

        return $newFields;
    }

    private function invertWheres($fields, $values, $wheres) {
        $newWheres = ['normal' => [], 'in' => []];
        $fieldsCount = count($fields);
        $cols = $this->columnInvMap();
        // dd([$fieldsCount, $values]);
        $countHasBinding = 0;

        foreach ($wheres as $wIndex => $field) {
            $newColName = $this->invertQualifiedField($field['column']);
            
            $newCol[0] = $cols[$newColName[0]] ?? null;
            if(is_numeric($newColName[0])) $newCol[0] = $newColName[0];
            if ($newCol[0] === null) continue;
            // if($field['column'] === 'uuid') {
            //     dd([$fields, $values, $fieldsCount, $wIndex, $field]);
            // }

            if(\Str::of($field['value'])->contains('?')) {
                
                $newValue = []; //$field['value'];
                $instancesToReplace = preg_match_all('/\?/', $field['value']);
            
                for($i = 0; $i < $instancesToReplace; $i++) {
                    $newValue[] =  $values[$fieldsCount + $countHasBinding++] ?? null;
                    // $newValue = preg_replace('/\?/', $replaceWith, $newValue, 1);
                }
            } else {
                $newValue = $field['value'];
            }
            //if(count($wheres) > 3) dd(['fields'=>$fields, 'values' => $values, 'wheres' =>$wheres]);

            if(\Str::of($field['column'])->contains('uuid')) {
                if(!\Str::of($newValue[0])->contains('-')) $newCol[0] = $this->remotePrimaryKey;
            }

            if (is_array($newCol[0])) {
                $calcVal = $newCol[0][1]($newValue);
                $newCol[0] = $newCol[0][0];
                $newValue = $calcVal;
            }

            $newColName = implode('.', array_reverse($newCol));
            if($field['operation'] === 'in' || $field['operation'] === 'IN') {
                $newWheres['in'][] = ['column' => $newColName, 'value' => $newValue];
            }
            else {
                $newWheres['normal'][] = ['column' => $newColName, 'operation' => $field['operation'], 'value' => $newValue];
            }
        }

        return $newWheres;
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

    protected function invOneIsAdmitted($column)
    {
        return [$column, fn ($status) => $status == 'admitted' ? 1 : 2];
    }

    protected function isDate($column)
    {
        return [$column, fn ($d) => $d ? Carbon::parse($d)->format('Y-m-d') : null];
    }

    protected function trueIsNow($column)
    {
        return [$column, fn ($d) => $d && $d !== '_null_' ? 1 : 0];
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

    protected function zeroIsFalse($column)
    {
        return [$column, fn ($d) => $d ? 1 : 0];
    }

    protected function courseExamType($column)
    {
        return [$column, fn ($type) => $type == 'midterm' ? 1:
            ($type == 'quiz' ? 2 :
            ($type == 'project' ? 3 :
            ($type == 'term_project' ? 4 :
            ($type == 'lab' ? 5 :
            ($type == 'final' ? 6 : 7)))))];
    }

    protected function convertToInteger($column)
    {
        return [$column, fn ($semester) => number_format(floatval($semester), 1, '.', '')];
    }

    protected function finalGradeCourseType($column)
    {
        return [$column, fn ($type) => $type == 'normal' ? 1 : ($type == 'deficiency' ? 2 : 3)];
    }
}
