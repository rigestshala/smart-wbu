<html>
<head>
<style type="text/css">
    @page{
        /* margin-left: 3cm; */
        /* margin-right: 3cm; */
        /* margin-top: 3cm; */
        /* margin-bottom: 2cm; */

        margin-top: 4.1cm;
        margin-bottom: 2cm;
        margin-right: 2.6cm;
        margin-left: 2.6cm;
    }
    body {
        margin:0;
        padding:0;
        font-family: 'times_new_roman';
        font-size: 12pt;
        color:#000;
        padding-top: 12pt;
        line-height: 24pt;
    }
    
    p {
        text-align:justify;
    }
    
    h1 {
        font-size: 12pt;
        margin-bottom:2pt;
        padding-bottom:10px;
    }
    
    h2 {
        font-size: 12pt;
        margin-bottom: 2pt;
        padding-bottom: 10px;
        text-align:center;
    }
    
    div.head {
        margin-bottom: 0.5cm;
    }
    
    div.head .left {
        width:50%;
        float:left;
    }
    
    div.head .right {
        width: 48%;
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
        padding: 1mm;
        border-style: solid;
    }
    table td {
        border-width: 0px;
        padding: 1mm;
        border-style: solid;
    }
    
    table.info {
        border-collapse:collapse;
        width:60%;
        margin:0 0;
        color:#000;
        margin-bottom:2em;
        font-size:12pt;
    }
    
    table.info td {
        border:1px solid #999;
        padding-top:1mm;
    }
    
    table.info th{
        border:1px solid #999;
        text-align:left;
        padding:1mm;
    }
    
    
    div.sign {
        font-size:  12pt;
        margin-top: 2cm;
    }
    
    div.sign strong {
        font-size: 12pt;
        margin-bottom: 1cm;
    }
    
</style>
</head>
<body>
    <div class="container">

        <h1 style="margin-bottom: 1cm;">{{  Str::upper( trans('certificate.office') ) }}</h1>

        <div class="head">
            <div class="left">Nr. ________ Prot.</div>
            <div class="right">{{  Str::ucfirst( trans('certificate.city') ) }} ____ . ____ . {{ Carbon\Carbon::now()->format('Y') }}</div>
        </div>
    
        <h2 style="margin-bottom: 0.5cm;">{{  Str::upper( trans('certificate.title') ) }}</h2>
    
        <table class="info" style="width: 100%">
            <tr>
                <td width="30%">{{  Str::ucfirst( trans('certificate.name') ) }} {{  Str::ucfirst( trans('certificate.surname') ) }}</td>
                <td width="70%">{{ $student->fullname }}</td>
            </tr>
            <tr>
                <td>{{  Str::ucfirst( trans('certificate.fathers_name') ) }}</td>
                <td>{{ $student->father_name }}</td>
            </tr>
            <tr>
                <td>{{  Str::ucfirst( trans('certificate.passport_number') ) }}</td>
                <td>{{ $student->id_personal_number }}</td>
            </tr>
            <tr>
                <td>{{  Str::ucfirst( trans('certificate.birthdate') ) }}</td>
                <td>{{ $student->birthdate->format('d.m.Y') }}</td>
            </tr>
            <tr>
                <td>{{ Str::ucfirst(trans('certificate.birthplace')) }}</td>
                <td>{{ $student->birthplace_city }} 
                    @if(false)    
                        / {{ \App::isLocale('sq') ? $student->birthplaceCountry->name_sh : $student->birthplaceCountry->name }}
                    @endif
                </td>
            </tr>
             <tr>
                <td>{{  Str::ucfirst( trans('certificate.citizenship') ) }}</td>
                <td>
                    @if (\App::isLocale('sq'))
                        {{ $student->citizenship_str }}
                        {{-- $student->nationality->nationality_sh --}}
                    @else
                        {{ $student->citizenship_str_en }}
                        {{-- $student->nationality->nationality --}}
                    @endif
                </td>
            </tr>
            <tr>
                <td>{{  Str::ucfirst( trans('certificate.matriculation_number') ) }}</td>
                <td>{{ $student->matriculation_number ?? '-' }}</td>
            </tr>
            <tr>
                <td>{{  Str::ucfirst( trans('certificate.registration_date') ) }}</td>
                <td>{{ $student->reg_date->format('d.m.Y') }}</td>
            </tr>
        </table>
        @php
            $faculty_name = str_replace('Fakulteti', 'Fakultetin', str_replace(array(' e ', ' i '), ' e ', $student->studyProgram->department->faculty->name));

            $faculty_name_en = str_replace('Fakulteti', 'Fakultetin', str_replace(array(' e ', ' i '), ' të ', $student->studyProgram->department->faculty->name_en));

            $studyProgram_name = str_replace(' (Shqip)', '', str_replace(' (Anglisht)', '', $student->studyProgram->name));
            $studyProgram_name_en = str_replace('(Albanian)', '', str_replace('(English)', '', $student->studyProgram->name_en));
 
            if($student->studyProgram->qualification_level === 'First Cycle') {
                $studyProgram_name = 'të ciklit të parë ' . $student->studyProgram->name;
                $studyProgram_name_en = 'of the first cycle ' . $student->studyProgram->name_en;
            }

            else if($student->studyProgram->qualification_level === 'Second Cycle') {
                $studyProgram_name = 'të ciklit të dytë ' . $student->studyProgram->name;
                $studyProgram_name_en = 'of the second cycle ' . $student->studyProgram->name_en;
            }

            $studyLanguage = (\App::isLocale('en')) ? $student->studyProgram->language_en : $student->studyProgram->language;

            switch($studyLanguage) {
                case 'albanian':
                    $studyLanguage = 'shqipe';
                    break;
                case 'english':
                    $studyLanguage = 'angleze';
                    break;
            }


            if(!str_contains($studyProgram_name, 'gjuhën')) {
                $studyProgram_name .= " në gjuhën $studyLanguage";
            }

        @endphp

        @if($student->studyProgram->id === 1)
            @if(\App::getLocale() == 'sq')
                <p>
                    Vërtetojmë se, {{ $student->fullname }} vazhdon vitin e {{ $currentClass }} në programin e integruar të ciklit të dytë, Master i Shkencave në Mjekësi në gjuhën angleze, me kohë të plotë, gjatë vitit akademik {{ app('currentAcademicYear')->name }}, në {{ $faculty_name }}, pranë Universitetit Western Balkans.
                </p>
                <p><strong>I lëshohet ky vërtetim për efekt dokumenti.</strong></p>
            @elseif(\App::getLocale() == 'en')
                <p>
                    This is to certify that Mr/Mrs. <strong>{{ $student->fullname }}</strong> has been enrolled at <strong>Western Balkans University</strong>
                    since <em>{{ $student->reg_date->format('d.m.Y') }}</em>, in the {{ $faculty_name }}, {{ $student->studyProgram->department->name_en }} at the
                    <em> {{ $studyProgram_name }}</em>. ({{ $student->studyProgram->ects_total }} ECTS). 
                </p>
                <p>The student is attending full time studies on {{ app('currentAcademicYear')->name }} academic year. </p>
                <p>This statement is issued upon the student's request to be used wherever deemed necessary. </p>
            @endif

       @elseif($student->studyProgram->id === 2)
            @if(\App::getLocale() == 'sq')
                <p>
                    Vërtetojmë se, {{ $student->fullname }} vazhdon vitin e {{ $currentClass }} në programin e integruar të ciklit të dytë, Master i Shkencave në Stomatologji në gjuhën angleze, me kohë të plotë, gjatë vitit akademik {{ app('currentAcademicYear')->name }}, në {{ $faculty_name }}, pranë Universitetit Western Balkans.
                </p>
                <p><strong>I lëshohet ky vërtetim për efekt dokumenti.</strong></p>
            @elseif(\App::getLocale() == 'en')
                <p>
                    This is to certify that Mr/Mrs. <strong>{{ $student->fullname }}</strong> has been enrolled at <strong>Western Balkans University</strong>
                    since <em>{{ $student->reg_date->format('d.m.Y') }}</em>, in the {{ $faculty_name }}, {{ $student->studyProgram->department->name_en }} at the
                    <em> {{ $studyProgram_name }}</em>. ({{ $student->studyProgram->ects_total }} ECTS). 
                </p>
                <p>The student is attending full time studies on {{ app('currentAcademicYear')->name }} academic year. </p>
                <p>This statement is issued upon the student's request to be used wherever deemed necessary. </p>
            @endif
        @else
            {!! trans('certificate.text', [
                'student_name' => $student->fullname,
                'student_reg_date' => $student->reg_date->format('d.m.Y'),
                'faculty' => \App::isLocale('en') ? $faculty_name_en : $faculty_name,
                'department' =>\App::isLocale('en') ? $student->studyProgram->department->name_en : $student->studyProgram->department->name ,
                'study_program' => \App::isLocale('en') ? $studyProgram_name_en : $studyProgram_name,
                'study_program_ects' => $student->studyProgram->ects_total,
                'academic_year' => app('currentAcademicYear')->name,
                'current_class' => $currentClass,
                'study_cycle' => $studyCycle,
                'study_language' => $studyLanguage,
            ]) !!}
        @endif



    
       
        <div class="sign">
            <strong>Axhire BULKU</strong><br/>
            {{ Str::ucfirst( trans('certificate.office_employer_role') ) }}
        </div>
    </div>

    <htmlpagefooter name="footer">
        <!-- <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-010-008-AL  Pub. Date: 01/10/2012 Upd: 01</div> -->
    </htmlpagefooter>

    <setpagefooter name="footer"/>
</body>
</html>