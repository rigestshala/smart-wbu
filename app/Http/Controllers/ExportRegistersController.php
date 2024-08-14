<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Exports\StudentAffairs\StudentDiplomasRegisterExport;
use App\Exports\StudentAffairs\StudentAchievementsRegisterExport;
use App\Exports\StudentAffairs\StudentBasicRegisterExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class ExportRegistersController extends Controller
{
    public function export_diplomas_register(StudyProgram $program) 
    {
        if (in_array($program->id, [5, 6])) {
            $relatedPrograms = StudyProgram::whereIn('id', [5, 6])->get();
            $students = $relatedPrograms->flatMap(function ($program) {
                return $program->students()
                    ->join('student_graduations', 'students.id', '=', 'student_graduations.student_id')
                    ->where('student_graduations.diploma_register_no', '<>', null)
                    ->get();
            })->sortBy('diploma_register_no');
        } elseif (in_array($program->id, [16, 17])) {
            $relatedPrograms = StudyProgram::whereIn('id', [16, 17])->get();
            $students = $relatedPrograms->flatMap(function ($program) {
                return $program->students()
                    ->join('student_graduations', 'students.id', '=', 'student_graduations.student_id')
                    ->where('student_graduations.diploma_register_no', '<>', null)
                    ->get();
            })->sortBy('diploma_register_no');
        } else {
            $students = $program->students()
                ->join('student_graduations', 'students.id', '=', 'student_graduations.student_id')
                ->where('student_graduations.diploma_register_no', '<>', null)
                ->orderBy('diploma_register_no')
                ->get();
        }

        $programName = strtolower(str_replace([' ', '/', '\\'], '_', $program->name));
        $fileName = $programName . '_regjistri_diplomave_' . date('d_m_Y') . '.xlsx';

        return Excel::download(new StudentDiplomasRegisterExport($students, $program), $fileName);
    }

    public function export_basic_register(StudyProgram $program) 
    {
        $students = $program->students;
        $programName = strtolower(str_replace([' ', '/', '\\'], '_', $program->name));
        $fileName = $programName . '_regjistri_themeltar_' . date('d_m_Y') . '.xlsx';

        return Excel::download(new StudentBasicRegisterExport($students, $program), $fileName);
    }

    public function export_achievements_register(StudyProgram $program) 
    {
        set_time_limit(3000);
        $students = $program->studentsOrderedByName()->with('coursesWithFinalGrades')->get();
        $courses = $program->curricula->courses->sortBy('code')->groupBy('pivot.semester');

        // This sorts the grouped semesters, ensuring that semester '0' appears at the end
        $sortedCourses = $courses->sortKeysUsing(function ($key1, $key2) {
            if ($key1 == 0) return 1;
            if ($key2 == 0) return -1;
            return $key1 - $key2;
        });

        $programName = strtolower(str_replace([' ', '/', '\\'], '_', $program->name));
        $fileName = $programName . '_regjistri_arritjeve_akademike_' . date('d_m_Y') . '.xlsx';

        return Excel::download(new StudentAchievementsRegisterExport($program, $students, $sortedCourses), $fileName);
    }
}
