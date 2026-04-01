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
        return StudyProgram::query()//->active()
            ->with('department')
            ->orderBy('type')
            ->get()
            ->map(fn ($sp) => collect($sp)->put('students_without_advisor', $sp->students_without_advisor->count()));
            // ->map(fn ($sp) => collect($sp->only('id', 'name'))
            //     ->put('department_name', $sp->department->name));
    }

    public function getProgramLecturers(StudyProgram $program)
    {
        // return \App\Models\SchoolUnit::whereHas('appointments')->where('type', 'academic')
        //     ->whereHas('appointments', function ($query) use ($program) {
        //         $query->lecturers()->active();
        //     })
        //     ->with(['appointments.lecturers' => function ($q) {
        //         $q->active()->select('id', 'fullname', 'photo');
        //     }])
        //     ->get()
        //     ->flatMap(fn ($unit) => $unit->appointments->flatMap(fn ($a) => $a->lecturers))
        //     ->unique('id')
        //     ->values();

            // ->with('appointments', function ($query) {
            //     return $query->lecturers()->active();
            // })
            // ->get()
            // // ->filter(fn ($a) => $a?->appointments && $a->appointments->lecturers)
            // ->map(fn ($a) => $a?->appointments()->get()->load('lecturers')->lecturers?->only(['id', 'fullname', 'photo']))
            // ->unique('id')
            // ->values();

            // ->lecturers()
            // ->active()
            // ->get()
            // ->map(fn ($a) => $a->academicSchoolUnit->appointments->lecturers->only(['id', 'fullname', 'photo']))
            // ->unique('id')
            // ->values();
        // return $program
        //     ->department
        //     ->academicSchoolUnit
        //     ->appointments()
        //     ->lecturers()
        //     ->active()
        //     ->get()
        return
            \App\Models\Personnel::whereHas('appointments')
            ->get()
            ->map(fn ($p) => $p->only(['id', 'fullname', 'photo']))
            ->unique('id')
            ->values();
    }

    public function getProgramStudents(StudyProgram $program)
    {
        return $program->students()
            ->ongoing()
            ->orderByDesc('reg_date')
            ->get()
            ->map(fn ($s) => collect($s->only('id', 'number', 'fullname', 'email', 'reg_date', 'photo'))
                ->put('advisor', $s->advisor?->personnel?->only('id', 'fullname')));
    }

    // public function store(Request $request)
    // {
    //     $data = collect($request->all());

    //     // Filter out entries with personnel_id 0 or null
    //     $filteredData = $data->filter(function ($item) {
    //         return $item['personnel_id'] !== 0 && $item['personnel_id'] !== null;
    //     });

    //     $students = $filteredData->pluck('student_id');
    //     StudentAdvisor::whereIn('student_id', $students)->update(['deleted_at' => now()]);

    //     $filteredData->each(fn ($s) => StudentAdvisor::create($s));

    //     return redirect()->back()->with('status', 'Student advisors updated successfully!');
    // }

    public function store(Request $request)
    {
        $data = collect($request->all());

        // Filter out entries where personnel_id is not provided (allow null for removing advisor)
        $filteredData = $data->filter(function ($item) {
            return $item['student_id'] !== 0; // Keep students with IDs
        });

        // Get student IDs
        $students = $filteredData->pluck('student_id');

        // Soft delete current advisors for these students
        StudentAdvisor::whereIn('student_id', $students)->update(['deleted_at' => now()]);

        // Update advisors for each student (handle null)
        $filteredData->each(function ($s) {
            if ($s['personnel_id']) {
                // Add advisor if personnel_id is provided
                StudentAdvisor::create($s);
            }
        });

        return redirect()->back()->with('status', 'Student advisors updated successfully!');
    }

}
