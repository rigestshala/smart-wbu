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
        width:100%;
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

        <h1>ZYRA E SEKRETARISË MËSIMORE</h1>
        <h2>VËRTETIM ÇREGJISTRIMI</h2>
    
        <div class="head">
            <div class="left">{{  Str::ucfirst( trans('certificate.prot_no') ) }} : ________</div>
            <div class="right">{{  Str::ucfirst( trans('certificate.city') ) }} ____ . ____ . _______</div>
        </div>
    
        <table class="info">
            <tr>
                <th colspan="2">{{  Str::ucfirst( trans('certificate.name') ) }} - {{  Str::ucfirst( trans('certificate.surname') ) }}</th>
                <td>: {{ $student->fullname }}</td>
            </tr>
            <tr>
                <th colspan="2">{{  Str::ucfirst( trans('certificate.fathers_name') ) }}</th>
                <td>: {{ $student->father_name }}</td>
            </tr>
            <tr>
                <th colspan="2">{{  Str::ucfirst( trans('certificate.birthdate') ) }} {{  Str::ucfirst( trans('certificate.birthplace') ) }}</th>
                <td>: {{ $student->birthdate->format('d.m.Y') }} - {{ $student->birthplace_city }} / {{ \App::isLocale('sq') ? $student->birthplaceCountry->name_sh : $student->birthplaceCountry->name }}</td>
            </tr>
            <tr>
                <th colspan="2">{{  Str::ucfirst( trans('certificate.citizenship') ) }}</th>
                <td>
                    @if (\App::isLocale('sq'))
                        : {{ $student->nationality->nationality_sh }}
                    @else
                        : {{ $student->nationality->nationality }}
                    @endif
                </td>
            </tr>
            <tr>
                <th colspan="2">{{  Str::ucfirst( trans('certificate.matriculation_number') ) }}</th>
                <td>: {{ $student->matricullation_number }}</td>
            </tr>
            <tr>
                <th colspan="2">Emri i shkollës së mesme</th>
                <td>: {{ $student->highSchool->school_name }}</td>
            </tr>
            <tr>
                <th colspan="2">ID e maturës shtetërore / Nr. regjistrit të veçantë</th>
                <td>: {{ $student->highSchool->diploma_no }}</td>
            </tr>
            <tr>
                <th colspan="2">Nr. personal i identitetit</th>
                <td>: {{ $student->id_personal_number }}</td>
            </tr>
            <tr>
                <th colspan="2">Data e regjistrimit</th>
                <td>: {{ $student->reg_date->format('d.m.Y') }}</td>
            </tr>
            @if (strpos($student->studyProgram->name_en, 'Psycho-Pedagogical') == false)   
            <tr>
                <th colspan="2">Data e përfundimit të studimeve</th>
                <td>: {{ $student->termination?->date->format('d.m.Y') }}</td>
            </tr>
            @endif
            <tr>
                <th colspan="2">Cikli i studimit / Forma e studimit</th>
                <td>
                    @if (\App::isLocale('sq')) 
                        @if ($student->studyProgram->type === 'bachelor')
                            : Bachelor / Kohë e Plotë
                        @elseif (strpos($student->studyProgram->name_en, 'Psycho-Pedagogical') !== false)
                            : Program i Integruar / Kohë e Plotë
                        @elseif (strpos($student->studyProgram->name_en, 'Professional Master') !== false)
                            : Master Profesional / Kohë e Plotë
                        @else
                            : Master Shkencor / Kohë e Plotë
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

        <div>
            <p>
                Vërtetojmë që z/znj. <strong>{{ $student->fullname }}</strong> ka ndërprerë studimet me 
                <strong>Kolegjin Universitar "Bedër"</strong> më datë <em>{{  $student->termination->date->format('d.m.Y') }}</em>, 
                nga 
                @if (strpos($student->studyProgram->name, 'Integruar') == false)
                    programi 
                    <em> {{ $student->studyProgram->name }}</em>, {{ $student->studyProgram->department->faculty->name }}.
                @else
                    <em> {{ $student->studyProgram->name }}</em>, {{ $student->studyProgram->department->faculty->name }}.
                @endif
            </p>
            <p>Ky vërtetim lëshohet me kërkesën e të interesuarit.</p>
        </div>
       
        <div class="sign">
            {{-- <strong>Bismiljana Demaj</strong><br/> --}}
            <strong>Gesjana KABA</strong><br/>
            {{ Str::ucfirst( trans('certificate.office_employer_role') ) }}
        </div>
    </div>

    <htmlpagefooter name="footer">
        <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-010-008-AL  Pub. Date: 01/10/2012 Upd: 01</div>
    </htmlpagefooter>

    <setpagefooter name="footer"/>
</body>
</html>