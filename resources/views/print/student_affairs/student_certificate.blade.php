<html>
<head>
<style type="text/css">

    body {
        margin:0;
        padding:0;
        font-family:arial;
        font-size:12px;
        color:#000;
        padding-top:10pt;
        line-height:25px;
    }
    
    p {
        text-align:justify;
    }
    
    h1 {
        font-size:15px;
        margin-bottom:2pt;
        padding-bottom:10px;
    }
    
    h2 {
        font-size:14px;
        margin-bottom:2pt;
        padding-bottom:10px;
        text-align:center;
    }
    
    div.head {
        margin-bottom:35pt;
    }
    
    div.head .left {
        width:50%;
        float:left;
    }
    
    div.head .right {
        width:48%;
        float:right;
        text-align:right;
    }
    
    .container {
        width:100%;
        margin:0 auto;
        /*padding:0 60px;*/
    }
    
    table {
        border-width: 0px;
        border-spacing: 0px;
        border-style: none;
        border-collapse: collapse;
    }
    table th {
        border-width: 0px;
        padding: 5px;
        border-style: solid;
    }
    table td {
        border-width: 0px;
        padding: 5px;
        border-style: solid;
    }
    
    table.info {
        border-collapse:collapse;
        width:60%;
        margin:0 0;
        color:#000;
        margin-bottom:2em;
        font-size:12px;
    }
    
    table.info td {
        border:1px solid #999;
        padding:5px;
    }
    
    table.info th{
        border:1px solid #999;
        text-align:left;
        padding:5px;
    }
    
    
    div.sign {
        font-size:12px;
        margin-top:60px;
    }
    
    div.sign strong {
        font-size:13px;
        margin-bottom:20px;
    }
    
</style>
</head>
<body>
    <div class="container">

        <h1>{{  Str::upper( trans('certificate.office') ) }}</h1>
        <h2>{{  Str::upper( trans('certificate.title') ) }}</h2>
    
        <div class="head">
            <div class="left">{{  Str::ucfirst( trans('certificate.prot_no') ) }} : ________</div>
            <div class="right">{{  Str::ucfirst( trans('certificate.city') ) }} ____ . ____ . _______</div>
        </div>
    
        <table class="info">
            <tr>
                <th width="45%">{{  Str::ucfirst( trans('certificate.name') ) }} - {{  Str::ucfirst( trans('certificate.surname') ) }}</th>
                <td width="55%">: {{ $student->fullname }}</td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.fathers_name') ) }}</th>
                <td>: {{ $student->father_name }}</td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.student_id') ) }}</th>
                <td>: {{ $student->number }}</td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.matriculation_number') ) }}</th>
                <td>: {{ $student->matricullation_number }}</td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.birthdate') ) }} {{  Str::ucfirst( trans('certificate.birthplace') ) }}</th>
                <td>: {{ $student->birthdate->format('d.m.Y') }} - {{ $student->birthplace_city }} / {{ \App::isLocale('sq') ? $student->birthplaceCountry->name_sh : $student->birthplaceCountry->name }}</td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.passport_number') ) }}</th>
                <td>: {{ $student->id_personal_number }}</td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.citizenship') ) }}</th>
                <td>
                    @if (\App::isLocale('sq'))
                        @if ($student->gender)
                            : {{ $student->nationality->nationality_male_sh }}
                        @else
                            : {{ $student->nationality->nationality_female_sh }}
                        @endif
                    @else
                        : {{ $student->nationality->nationality }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.study_language') ) }}</th>
                <td>: {{ $student->program_langs->map(fn($l) => App::isLocale('sq') ? $l->name_sh : $l->name)->join(', ') }}</td>
            </tr>
            @if (strpos($student->studyProgram->name_en, 'Psycho-Pedagogical') == false)   
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.semester') ) }}</th>
                <td>: {{ $student->semesters->isEmpty() ? 1 : $student->semester_count }}</td>
            </tr>
            @endif
            <tr>
                <th>{{  Str::ucfirst( trans('certificate.study_level') ) }}</th>
                <td>
                    @if (\App::isLocale('sq')) 
                        @if ($student->studyProgram->type === 'bachelor')
                            : Cikli i parë / Bachelor
                        @elseif (strpos($student->studyProgram->name_en, 'Psycho-Pedagogical') !== false)
                            : Niveli 7 / Formim i vazhduar
                        @else
                            : Cikli i dytë / Master
                        @endif
                    @else
                        @if ($student->studyProgram->type === 'bachelor')
                            : First Cycle / Bachelor
                        @elseif (strpos($student->studyProgram->name_en, 'Psycho-Pedagogical') !== false)
                            : Level 7 / Continuing formation
                        @else
                            : Second Cycle / Master
                        @endif
                    @endif
                </td>
            </tr>
        </table>
        @php
            $faculty_name = str_replace('Fakulteti', 'Fakultetit', str_replace(array(' e ', ' i '), ' të ', $student->studyProgram->department->faculty->name));
            $faculty_name_en = str_replace('Fakulteti', 'Fakultetit', str_replace(array(' e ', ' i '), ' të ', $student->studyProgram->department->faculty->name_en));
        @endphp
    
        {!! trans('certificate.text', [
            'student_name' => $student->fullname,
            'student_reg_date' => $student->reg_date->format('d.m.Y'),
            'faculty' => \App::isLocale('en') ? $faculty_name_en : $faculty_name,
            'department' =>\App::isLocale('en') ? $student->studyProgram->department->name_en : $student->studyProgram->department->name ,
            'study_program' => \App::isLocale('en') ? $student->studyProgram->name_en : $student->studyProgram->name,
            'study_program_ects' => $student->studyProgram->ects_total,
            'academic_year' => app('currentAcademicYear')->name,
        ]) !!}
       
        <div class="sign">
            {{-- <strong>Bismiljana Demaj</strong><br/> --}}
            <strong>Gesjana Kaba</strong><br/>
            {{ Str::ucfirst( trans('certificate.office_employer_role') ) }}
        </div>
    </div>

    <htmlpagefooter name="footer">
        <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-010-008-AL  Pub. Date: 01/10/2012 Upd: 01</div>
    </htmlpagefooter>

    <setpagefooter name="footer"/>
</body>
</html>