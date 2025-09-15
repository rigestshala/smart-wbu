<?php

namespace App\Exports\StudentAffairs;

use App\Models\StudyProgram;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class StudentDiplomasRegisterExport implements FromCollection, WithHeadings, WithCustomStartCell
{
    protected $students;
    protected $program;

    public function __construct(Collection $students, StudyProgram $program)
    {
        $this->students = $students;
        $this->program = $program;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Group students by program name and then by graduation year
        $groupedStudents = $this->students->groupBy('program_name')->map(function ($programGroup) {
            return $programGroup->groupBy(function ($student) {
                return Carbon::parse($student->graduation_date)->format('Y');
            });
        });

        $data = collect();

        foreach ($groupedStudents as $programName => $yearsGroup) {
            // Add program name header
            $data->push([$programName]);

            foreach ($yearsGroup as $year => $students) {
                $data->push([$year]);

                foreach ($students as $student) {
                    $graduationDate = Carbon::parse($student->graduation_date);
                    $data->push([
                        $student->diploma_register_no,
                        $student->first_name,
                        $student->father_name,
                        $student->last_name,
                        $student->id_personal_number,
                        ($graduationDate > '2023-12-01') ? 'Gesjana Kaba' : 'Bismiljana Dema',
                        ($graduationDate > '2023-12-01') ? 'Gesjana Kaba' : 'Bismiljana Dema',
                        $graduationDate->format('d.m.Y'),
                        $student->graduation_diploma_no,
                        $student->full_name . ' ' . $student->id_personal_number . ' ' . ($student->graduation_issue_date ? Carbon::parse($student->graduation_issue_date)->format('d.m.Y') : ''),
                        ($graduationDate > '2023-12-01') ? 'Gesjana Kaba' : 'Bismiljana Dema',
                        ($graduationDate > '2023-12-01') ? 'Gesjana Kaba' : 'Bismiljana Dema',
                        'Diplomuar',
                        $student->notes,
                    ]);
                }

                // Add a blank row after each year's group
                $data->push(['']);
            }
        }

        return $data;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            ['2. Emërtimi i IAL', 'Universiteti WESTERN BALKANS'],
            ['3. Emërtimi i Njësisë Kryesore', $this->program->department->faculty->name],
            ['4. Emërtimi i Programit të Studimit', $this->program->name],
            ['5. Cikli i studimeve', $this->program->type === 'bachelor' ? 'Cikli I' : 'Cikli II'],
            ['6. Lloji i Programit të Studimit', $this->program->type],
            ['7. Forma e Studimit', 'Kohë e Plotë'],
            ['8. Nr. i regjistrit themeltar', ''],
            [], // Blank row
            [
                '1. Nr. Rendor',
                '9. Emri',
                '10. Atësia',
                '11. Mbiemri',
                '12. Numri personal I identitetit / Nr. I dokumentit të identifikimit',
                '13. Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 1-12',
                '14. Emër Mbiemër Firmë e Kryesekretares pas plotësimit të kolonës 13',
                '15. Data e diplomimit',
                '16. Numri i diplomës',
                '17. Dita e tërheqjes së diplomës dhe të dhënat e personit që tërhoqi diplomën',
                '18. Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 15-17',
                '19. Emër Mbiemër Firmë e Kryesekretares pas plotësimit të kolonës 18',
                '20. Statusi i studentit, i diplomuar',
                '21. Shënime',
            ],
        ];
    }

    /**
     * @return string
     */
    public function startCell(): string
    {
        return 'A1';
    }
}
