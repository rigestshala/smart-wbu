<html>
<head>
<meta charset=utf-8 />
<style type="text/css">

body {
    margin:0;
    padding:0;
    font-family: times;
    font-size:10pt;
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
    font-weight: normal;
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
    font-size:10pt;
    margin-bottom: 1mm;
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
    font-size:10pt;
    margin-top:60px;
}

div.sign strong {
    font-size:10pt;
    margin-bottom: 0;
}
</style>
</head>
<body>
<div class="container">

    <h1>{{ Str::upper( trans('graduation_certificate.office') ) }}</h1>
    
    <div class="head">
        <div class="left">{{ trans('graduation_certificate.prot_no') }} : ________</div>
        <div class="right">{{ trans('graduation_certificate.city') }} ____ . ____ . _______</div>
    </div>
    
    <h2 style="margin-bottom: 1cm;">{{ Str::upper( trans('graduation_certificate.title') ) }}</h2>

    <table class="info" style="width: 100%;">
        <tr>
            <th width="55%">{{  trans('graduation_certificate.name') }} {{  trans('graduation_certificate.surname') }}</th>
            <td width="45%">:  &nbsp;&nbsp; {{ $student->full_name }}</td>
        </tr>
        <tr>
            <th>{{ trans('graduation_certificate.father_name') }}</th>
            <td>: &nbsp;&nbsp; {{ $student->father_name }}</td>
        </tr>
        <tr>
            <th>{{ trans('graduation_certificate.birthdate') }} {{trans('graduation_certificate.birthplace') }}</th>
            <td>: &nbsp;&nbsp;
                {{ $student->birthdate->format('d.m.Y') }} / {{ $student->birthplace_city }}
            
                @if ($student->birthplace_country_sh && $student->birthplace_country_sh !== 'Shqipëri')
                    , {{ $student->birthplace_country_sh }}
                @endif
            </td>
        </tr>
        @if ($student->study_program_id != 45)  {{-- Not Psycho-Pedagogical Formation  --}}  
            <tr>
                <th>{{ trans('graduation_certificate.matriculation_no') }}</th>
                <td>: &nbsp;&nbsp; {{ $student->matriculation_number }}</td>
            </tr>
        @endif
        <tr>
            <th>{{ trans('graduation_certificate.study_program_duration') }}</th>
            <td>: &nbsp;&nbsp; 
                @if ($student->study_program_id != 45)  {{-- Not Psycho-Pedagogical Formation  --}}  
                    {{ $student->studyProgram->ects_total / 60 }} 
                    @if (app()->getLocale() === 'en') Academic Years @else Vite Akademike @endif
                @else
                    1 @if (app()->getLocale() === 'en')  Semester @else Semestër @endif
                @endif
            </td>
        </tr>
        <tr>
            <th>{{ trans('graduation_certificate.student_reg_date') }}</th>
            <td>: &nbsp;&nbsp; {{ $student->reg_date->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <th>{{ trans('graduation_certificate.student_graduation_date') }}
                @if ($student->study_program_id != 45)
                    @if ($student->studyProgram->type === 'bachelor')
                        @if (app()->getLocale() === 'sq') të Ciklit të Parë  @endif
                    @else
                        @if (app()->getLocale() === 'sq') të Ciklit të Dytë  @endif
                    @endif
                @endif
            </td>
            <td>: &nbsp;&nbsp; {{ $student->graduation->graduation_date->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <th>{{ trans('graduation_certificate.form_of_study') }}</th>
            <td>: &nbsp;&nbsp; @if (app()->getLocale() === 'en') Full Time @else Kohë e Plotë @endif</td>
        </tr>
    </table>

    {!! $translatedText !!}

    <table style="text-align: center; width: 100%;">
        <tr>
            <td width="50%;">
                <div class="sign">
                    <strong>Bismiljana DEMAJ</strong><br/>
                    {{ trans('graduation_certificate.office_employer_role') }}
                </div>
            </td>
            <td width="50%;">
                <div class="sign">
                    <strong>Prof.Dr. Gjergji SINANI</strong><br/>
                    {{ trans('graduation_certificate.rector') }}
                </div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
