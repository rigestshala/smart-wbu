<?php

use Illuminate\Support\Facades\Route;
use App\Models\StudyProgram;
use App\Models\Personnel;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
//www.beder.edu.al routes
Route::get('program/{program}/personnel', function(StudyProgram $program){
    $personnel = Personnel::withWhereHas('appointments', function ($query) use ($program) {
        $query->active()
        ->whereIn('school_unit_id', $program->department->schoolUnits->pluck('id'));
    })->get();

    [$headOfDepartment, $departmentPersonnel] = $personnel->partition(fn($p) => $p->appointments->where('personnel_role_id', 5)->count());

    $departmentPersonnel = $departmentPersonnel->filter(fn($p) => $p->appointments->where('role_type', 'academic')->count());
    $titles = collect(Personnel::$title)->map(fn($t) => Str::slug($t))->toArray();

    $departmentPersonnel = $departmentPersonnel->sort(function($v1, $v2) use ($titles) {
        $p1 = array_search(Str::slug($v1['title']), $titles);
        $p2 = array_search(Str::slug($v2['title']), $titles);

        if($p1-$p2 === 0) {
            $name1 = $v1['first_name'] . $v1['last_name'];
            $name2 = $v2['first_name'] . $v2['last_name'];

            return strcmp($name1, $name2);
        }

        return $p1 - $p2;
    });
    $fields = ['title', 'first_name', 'last_name', 'email', 'photo', 'gender'];

    return [
        'head' => $headOfDepartment->first()?->only($fields),
        'personnel' => $departmentPersonnel->map->only($fields)->values(),
    ];
});

