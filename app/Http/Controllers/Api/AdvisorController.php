<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudyProgram;
use App\Models\StudentAdvisor;

class AdvisorController extends Controller
{
    public function getPrograms()
    {
        return StudyProgram::query()
            ->with('department')
            ->get()
            ->map(fn ($sp) => collect($sp->only('id', 'name'))
                ->put('department_name', $sp->department->name));
    }

    public function getProgramLecturers(StudyProgram $program)
    {
        return $program
            ->department
            ->schoolUnit
            ->appointments()
            ->where('personnel_role_id', 19)
            ->get()
            ->filter(fn ($a) => $a->isActive)
            ->map(fn ($a) => $a->personnel->only(['id', 'fullname', 'photo']))
            ->unique('id')
            ->values();
    }

    public function getProgramStudents(StudyProgram $program)
    {
        return $program
            ->students()
            ->where('status', 'ongoing')
            ->get()
            ->map(fn ($s) => collect($s->only('id', 'number', 'fullname', 'email', 'reg_date', 'photo'))
                ->put('advisor', $s->advisor->personnel->only('id', 'fullname')));
    }

    public function store(Request $request)
    {
        $data = collect($request->all());

        $students = $data->pluck('student_id');
        StudentAdvisor::whereIn('student_id', $students)->update(['deleted_at' => now()]);

        $data->each(fn ($s) => StudentAdvisor::create($s));

        // return StudentAdvisor::upsert($data, ['student_id', 'deleted_at'], ['personnel_id'])->toSql();
        return redirect()->back()->with('status', 'Student advisors update sucessfully!');
    }
}
