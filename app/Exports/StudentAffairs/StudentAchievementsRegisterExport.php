<?php

namespace App\Exports\StudentAffairs;

use App\Models\StudyProgram;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Carbon\Carbon;

class StudentAchievementsRegisterExport implements FromCollection, WithHeadings, WithCustomStartCell
{
    protected $program;
    protected $students;
    protected $courses;

    public function __construct(StudyProgram $program, Collection $students, Collection $courses)
    {
        $this->program = $program;
        $this->students = $students;
        $this->courses = $courses;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Group students by registration year
        $groupedStudents = $this->students->groupBy(function($student) {
            return Carbon::parse($student->reg_date)->format('Y');
        })->sortKeys();

        $data = collect();

        foreach ($groupedStudents as $year => $students) {
            $data->push([$year]);

            foreach ($students as $index => $student) {
                $normalGrades = $this->courses->map(function ($semesterCourses) use ($student) {
                    return $semesterCourses->map(function ($course) use ($student) {
                        $finalGrades = $student->coursesWithFinalGrades()->where('version_id', $course->id)->where('course_type', 'normal')->get();
                        return $finalGrades->first()?->pivot->grade_letter;
                    })->toArray();
                })->collapse()->toArray();

                $additionalGrades = $this->courses->map(function ($semesterCourses) use ($student) {
                    return $semesterCourses->map(function ($course) use ($student) {
                        $additionalGrades = $student->coursesWithFinalGrades()->where('version_id', $course->id)->where('course_type', 'additional_exam')->get();
                        return $additionalGrades->first()?->pivot->grade_letter;
                    })->toArray();
                })->collapse()->toArray();

                $data->push(array_merge(
                    [
                        $index + 1,
                        $student->matriculation_number,
                        $student->first_name . ' ' . $student->father_name . ' ' . $student->last_name,
                    ],
                    $normalGrades,
                    $additionalGrades
                ));
            }

            // Add a blank row after each year's group
            $data->push(['']);
        }

        return $data;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        $normalCourseHeadings = $this->courses->map(function ($semesterCourses, $semester) {
            return $semesterCourses->map(function ($course) use ($semester) {
                return $course->code . ($semester == 0 ? ' (Me zgjedhje)' : ' (Normale)');
            })->toArray();
        })->collapse()->toArray();

        $additionalCourseHeadings = $this->courses->map(function ($semesterCourses) {
            return $semesterCourses->map(function ($course) {
                return $course->code . ' (Përmirësim)';
            })->toArray();
        })->collapse()->toArray();

        $headings = array_merge([
            '1. Nr. Rendor', 
            '9. Nr. i Matrikullimit', 
            '10. Emri Atësia Mbiemri',
        ], 
        $normalCourseHeadings, 
        $additionalCourseHeadings,
        [
            'Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 1-64',
            'Emër Mbiemër Firmë e Kryesekretares pas plotësimit të kolonës 65',
            'Shënime'
        ]);

        return array_merge(
            [
                ['2. Emërtimi i IAL', 'Universiteti WESTERN BALKANS'],
                ['3. Emërtimi i Njësisë Kryesore', $this->program->department->faculty->name],
                ['4. Emërtimi i Programit të Studimit', $this->program->name],
                ['5. Cikli i studimeve', $this->program->type === 'bachelor' ? 'Cikli I' : 'Cikli II'],
                ['6. Lloji i Programit të Studimit', $this->program->type],
                ['7. Forma e Studimit', 'Kohë e Plotë'],
                ['8. Nr. i regjistrit themeltar', ''],
                [], // Blank row
                $headings
            ]
        );
    }

    /**
     * @return string
     */
    public function startCell(): string
    {
        return 'A1';
    }
}
