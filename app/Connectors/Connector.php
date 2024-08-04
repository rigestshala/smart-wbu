<?php

namespace App\Connectors;

use Carbon\Carbon;

class Connector
{
    public $model;
    public $remoteTable;
    public $localTable;
    protected $remotePrimaryKey;
    protected $runUpdateUuid;
    protected $orderBy;

    public function after() {

    }

    public static function run($batchSize = 2000)
    {
        // config(['connectorIsRunning' => true]);
        try{
            $class = get_called_class();
            $nc = (new $class);
            $nc->transfer($batchSize); // call transfer function. 
        }
        catch(\Exception $e) {
            dd($e->getMessage());
        }
        

        echo "$class has finished running.\n";
    }

    public function setModel($model)
    {
        $this->model = $model;
    }

    public function getTable()
    {
        if ($this->model) return (new $this->model)->getTable();

        $className = get_class($this);
        $className = \Str::of($className)
        ->afterLast('\\')
        ->before('Connector');

        $className = "App\Models\\{$className}";
        $filePath = app_path( \Str::after($className, 'App\\') . '.php');
        $filePath = str_replace('\\', DIRECTORY_SEPARATOR, $filePath);

        if(!file_exists($filePath)) return;
        $this->setModel(get_class(new $className));

        return (new $className)->getTable();
    }

    private function transfer($batchSize = 100)
    {
        $remoteTable = $this->remoteTable ?: $this->getTable();
        $localTable = $this->localTable ?: $this->getTable();
        $this->getTable();

        $connection = \DB::connection(env('CONNECTOR_CONNECTION'))->table($remoteTable);

        $columns = collect($this->columnMap())->filter()->keys();

        $updatedColumns = [];
        foreach ($columns as $column) {
            $column = str_replace('_1','', $column);
            $updatedColumns[] = $column;
        }

        $query = $connection
            ->select(...$updatedColumns)
            ->orderBy($this->remotePrimaryKey ?: $updatedColumns[0]);
            // ->orderBy( $this->orderBy ? $this->orderBy : ($this->remotePrimaryKey ?: $updatedColumns[0]));


        $query = $this->modifyQuery($query) ?: $query;

        $i = 0;
        $query->chunk($batchSize, function ($rows) use ($remoteTable, $localTable, &$i, $batchSize) {
            $i += $batchSize;
            // print('started ' . $i . "\n");
            $translatedRows = array_map([$this, 'translate'], $rows->toArray());
            try{
                \DB::table($localTable)->insert($translatedRows);
            }
            catch(\Exception $e) {
                print($e->getMessage());
                // dd([$translatedRows]);
            }
            // print('ended ' . $i . "\n");

        });

        // if((new $this->model)?->getKeyType() !== 'string') {
        if($this->model && (new $this->model)?->getKeyType() !== 'string') {
            $primaryKey = $this->model ? (new $this->model)?->primaryKey ?? (new $this->model)?->getKeyName() : null;
            if($primaryKey !== null){
    
                $nextId = \DB::table($localTable)->max($primaryKey) + 1;
    
                \DB::update(
                    \DB::raw("ALTER SEQUENCE {$localTable}_id_seq RESTART WITH {$nextId}")
                );
            }
        }
    }

    // protected function updateUuid() {
    //     $modelInstances = forward_static_call([$this->model, 'query'])->whereNull('uuid')->get();

    //     foreach ($modelInstances->chunk(5000) as $chunk) {
    //         $cases = [];
    //         $ids = [];
    //         $params = [];
            
    //         foreach ($chunk as $ct) {
    //             $id = $ct->getAttributes()['id'];
    //             $cases[] = "WHEN {$id} then ?";
    //             $params[] = $id;
    //             $ids[] = $id;
    //         }
            
    //         $ids = implode(',', $ids);
    //         $cases = implode(' ', $cases);
            
    //         $tableName = (new $this->model)->getTable();
    //         if (!empty($ids)) {
    //             \DB::update("UPDATE {$tableName} SET uuid = CASE id {$cases} END WHERE id in ({$ids})", $params);
    //         }
    //     }
    // }

    protected function modifyQuery($query)
    {
        //
    }

    protected function columnMap()
    {
        //
    }

    private function translate($row)
    {
        $output = [];
        $columns = collect($this->columnMap())->filter();

        foreach ($columns as $old => $new) {
            $old = str_replace('_1','', $old);
            $value = $row->{$old};
            $newColumn = $new;
            if (is_array($new)) {
                $value = $new[1]($value);
                $newColumn = $new[0];
            }

            $output[$newColumn] = $value;
        }

        return $output;
    }

    protected function zeroIsNull($column)
    {
        return [$column, fn ($d) => $d == 0 ? null : $d];
    }

    protected function trueIsNow($column)
    {
        return [$column, fn ($d) => $d ? Carbon::now() : null];
    }

    protected function isDate($column)
    {
        return [$column, fn ($d) => $d ? Carbon::parse($d) : null];
    }

    protected function twoIsFalse($column)
    {
        return [$column, fn ($d) => $d == 2 ? false : true];
    }

    protected function zeroIsFalse($column)
    {
        return [$column, fn ($d) => $d == 1 ? true : false];
    }

    protected function studentGender($column)
    {
        return [$column, fn ($g) => $g == 1 ? false : true];
    }

    protected function oneIsBachelor($column)
    {
        return [$column, fn ($d) => $d == 1 ? 'bachelor' : 'master'];
    }

    protected function studentEducationType($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'high school' : ($type == 2 ? 'bachelor' : 'master')];
    }
    protected function studentSchoolType($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'public' : 'private'];
    }

    protected function twoIsPassport($column)
    {
        return [$column, fn ($d) => $d == 2 ? 'passport' : 'id'];
    }

    protected function oneIsSingle($column)
    {
        return [$column, fn ($s) => $s == 1 ? false : true];
    }

    protected function zeroIsThree($column)
    {
        return [$column, fn ($cat) => $cat == 0 ? 3 : ($cat == 2 ? 2 : 1)];
    }

    protected function oneIsStudent($column)
    {
        return [$column, fn ($updated_by) => $updated_by == 1 ? 'student' : 'advisor'];
    }

    //this function is for student_course_registrations, approval_status column.
    protected function oneIsApproved($column)
    {
        return [$column, fn ($status) => $status == 1 ? 'approved' : ($status == 2 || $status == 0 ? 'waiting' : 'rejected')];
    }


    //this function is for student_course_registrations, approval_status column.
    protected function zeroIsInactive($column)
    {
        return [$column, fn ($status) => $status == 0 ? 'inactive' : 'processed even once'];
    }

    //this function is for semester_course_registrations, user_type column.
    protected function userType($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'App\Models\Personnel' : 'App\Models\Student'];
    }

    //this function is for semester_course_registrations, type column.
    protected function type($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'registration' : 'add_drop'];
    }


    //this function is for personnel_courses, role_type column.
    protected function oneIsLecturer($column)
    {
        return [$column, fn ($role) => $role == 1 ? 'lecturer' : ($role == 2 ? 'assistant' : 'guest')];
    }

    protected function finalGradeCourseType($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'normal' : ($type == 2 ? 'deficiency' : 'additional_exam')];
    }

    //this function is for borrowed_books table, status column.
    protected function oneIsTaken($column)
    {
        return [$column, fn ($status) => $status == 1 ? 'taken' : 'returned'];
    }

    //this function is for admissions table, status column.
    protected function oneIsWaiting($column)
    {
        return [$column, fn ($status) => $status == 1 ? 'waiting' : 'registered'];
    }

    protected function unitType($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'administrative' : ($type == 2 ? 'academic' : 'council')];
    }

    //this function is for student_course_registrations, add_drop_status column.
    protected function oneIsApprovedAddDrop($column)
    {
        return [$column, fn ($status) => $status == 1 ? 'approved' : null];
    }
    //this function is for student_course_registrations, add_drop_status column.
    protected function zeroIsAdvisor($column)
    {
        return [$column, fn ($status) => $status == 1 ? 'advisor' : null];
    }

    protected function courseExamType($column)
    {
        return [$column, fn ($type) => $type == 1 ? 'midterm':
            ($type == 2 ? 'quiz':
            ($type == 3 ? 'project':
            ($type == 4 ? 'term_project':
            ($type == 5 ? 'lab':
            ($type == 6 ? 'final':'attendance')))))];
    }

    protected function convertToDecimal($column)
    {
        return [$column, fn ($ects) => number_format($ects, 2, '.', '')];
    }

    protected function convertToInteger($column)
    {
        return [$column, fn ($semester) => intval($semester)];
    }

    protected function convertToInt($column)
    {
        return [
            $column,
            fn ($c) => $c !== null && $c !== '' ? intval($c) : null
        ];
    }
}
