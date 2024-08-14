@php
    $rows = [];

    $students = \App\Models\Student::limit(10)->get();

    foreach($students as $index=>$student){
        $rows[] = getStudent($index, $student);
    }
    

    function getStudent($index, $student){
        return [
                [
                    'label' => 'Nr. Rendor',
                    'value' => $index + 1,
                ],
                [
                    'label' => 'Nr. i Matrikullimit',
                    'value' => $student?->matriculation_number,
                ],
                [
                    'label' => 'Emri',
                    'value' => $student?->first_name,
                ],
                [
                    'label' => 'Atësia',
                    'value' => $student?->father_name,
                ],
                [
                    'label' => 'Mbiemri',
                    'value' => $student?->last_name,
                ],
                [
                    'label' => 'Datëlindja',
                    'value' => $student?->birthdate,
                ],
                [
                    'label' => 'Gjinia',
                    'value' => $student?->gender,
                ],
                [
                    'label' => 'Gendja Civile',
                    'value' => $student?->marital_status,
                ],
                [
                    'label' => 'Vendindja Qyteti/Fshati, Bashkia/Komuna, Rrethi',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Shtetësia',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Data dhe Nr. i Certifikatës së mbrojtjes së Gjuhës Shqipe',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Adresa e Vendbanimit në RSH',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Telefon',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Email',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Gjuha e huaj e Mbrojtur',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emri i shkollës së Mesme ku ka kryer studimet parauniversitare',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emri i IAL-së ku ka kryer studimet e Ciklit të Parë',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emri i IAL-së ku ka kryer studimet e Ciklit të Dytë',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'ID e Maturës Shtetërore/Nr. i Regjistrit të Veçantë',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Lloji i Dokumentit të Identifikimit',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Numri Personal i Identitetit/Numri i Dokumentit të Identitetit',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Data e Regjistrimit',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Lloji i Regjistrimit',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Numri I Matrikullimit të mëparshëm',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'IAL-ja nga është transferuar',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Data e regjistrimit në programin e e studimit në IAL-në nga është transferuar',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Numri dhe data e vendimit të Komisionit të Njohjes së sasisë së krediteve ECTS dhe viteve akademike',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 1-34',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emër Mbiemër Firmë e Kryesekretarit pas plotësimit të kolonës 34',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Data e ndërprerjes së studimeve/Data e rifillimit të studimeve/Data e çregjistrimit;',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Të dhëna për çegjistrimin ',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emër Mbiemër Firmë e Personit të Autorizuar që hodhi të dhënat në kolonat 37-38',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Emër Mbiemër Firmë e Kryesekretarit pas plotësimit të kolonës  38',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Statusi i studentit',
                    'value' => $student?->abc,
                ],
                [
                    'label' => 'Shënime',
                    'value' => $student?->abc,
                ]
                ];
    }

@endphp 


<table>
    <thead>
        <tr>
            <td>Te dhenat e programit<td>
        </tr>
        <tr>
            @foreach($rows[0] as $column)
                <td>{{ $column['label'] }}</td>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $row)
            <tr>
                @foreach($row as $column)
                    <td>{{ $column['value'] }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

