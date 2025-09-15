<?php

namespace App\Exports\StudentAffairs;

use App\Models\StudyProgram;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class StudentBasicRegisterExport implements FromCollection, WithHeadings, WithCustomStartCell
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
        // Group students by registration year
        $groupedStudents = $this->students->groupBy(function($student) {
            return Carbon::parse($student->reg_date)->format('Y');
        })->sortKeys();

        $data = collect();

        foreach ($groupedStudents as $year => $students) {
            $data->push([$year]);

            foreach ($students as $index => $student) {
                $regDate = Carbon::parse($student->reg_date);
                $authorizedPerson = $regDate->lt(Carbon::parse('2023-12-01')) ? 'Bismiljana Demaj' : 'Gesjana Kaba';

                $data->push([
                    $index + 1,
                    $student->matriculation_number,
                    $student->first_name . ' ' . $student->father_name . ' ' . $student->last_name,
                    Carbon::parse($student->birthdate)->format('d.m.Y'),
                    $student->gender ? 'M' : 'F',
                    $student->marital_status ? 'Martuar' : 'Beqare',
                    $student->birthplace_city,
                    $student->birthplaceCountry->nationality_female_sh,
                    '', // Data dhe Nr. i Certifikatës së mbrojtjes së Gjuhës Shqipe
                    $student->address_city,
                    $student->phone,
                    $student->email,
                    '', // Gjuha e huaj e Mbrojtur
                    $student->highSchool->school_name,
                    $student->previousUniversity?->school_name ?? '',
                    '', // Emri i IAL-së ku ka kryer studimet e Ciklit të Dytë
                    $student->highSchool?->matriculation_no ?? '',
                    $student->id_document_type == 'id' ? 'Kartë Identiteti' : 'Pasaportë',
                    $student->id_personal_number,
                    $regDate->format('d.m.Y'),
                    $student->studyProgram->type === 'bachelor' ? 'Program i parë' : 'Program i dytë',
                    '', // Numri I Matrikullimit të mëparshëm
                    '', // IAL-ja nga është transferuar
                    '', // Data e regjistrimit në programin e e studimit në IAL-në nga është transferuar
                    '', // Numri dhe data e vendimit të Komisionit të Njohjes së sasisë së krediteve ECTS dhe viteve akademike
                    $authorizedPerson,
                    $authorizedPerson,
                    $student->termination ? Carbon::parse($student->termination->date)->format('d.m.Y') : '',
                    $student->termination?->reason?->reason ?? '',
                    $authorizedPerson,
                    $authorizedPerson,
                    $student->status,
                    '', // Shënime
                ]);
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
                [
                    'Nr. Rendor',
                    'Nr. i Matrikullimit',
                    'Emri Atësia Mbiemri',
                    'Datëlindja',
                    'Gjinia',
                    'Gendja Civile',
                    'Vendindja Qyteti/Fshati, Bashkia/Komuna, Rrethi',
                    'Shtetësia',
                    'Data dhe Nr. i Certifikatës së mbrojtjes së Gjuhës Shqipe',
                    'Adresa e Vendbanimit në RSH',
                    'Telefon',
                    'Email',
                    'Gjuha e huaj e Mbrojtur',
                    'Emri i shkollës së Mesme ku ka kryer studimet parauniversitare',
                    'Emri i IAL-së ku ka kryer studimet e Ciklit të Parë',
                    'Emri i IAL-së ku ka kryer studimet e Ciklit të Dytë',
                    'ID e Maturës Shtetërore/Nr. i Regjistrit të Veçantë',
                    'Lloji i Dokumentit të Identifikimit',
                    'Numri Personal i Identitetit/Numri i Dokumentit të Identitetit',
                    'Data e Regjistrimit',
                    'Lloji i Regjistrimit',
                    'Numri I Matrikullimit të mëparshëm',
                    'IAL-ja nga është transferuar',
                    'Data e regjistrimit në programin e e studimit në IAL-në nga është transferuar',
                    'Numri dhe data e vendimit të Komisionit të Njohjes së sasisë së krediteve ECTS dhe viteve akademike',
                    'Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 1-34',
                    'Emër Mbiemër Firmë e Kryesekretarit pas plotësimit të kolonës 34',
                    'Data e ndërprerjes së studimeve/Data e rifillimit të studimeve/Data e çregjistrimit',
                    'Të dhëna për çegjistrimin',
                    'Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 37-38',
                    'Emër Mbiemër Firmë e Kryesekretarit pas plotësimit të kolonës 38',
                    'Statusi i studentit',
                    'Shënime',
                ],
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
