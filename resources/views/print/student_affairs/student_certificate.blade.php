<html>
<head>
<meta charset=utf-8 />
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

footer {
                position: fixed; 
                bottom: -5mm; 
                left: 0px; 
                right: 0px;
                height: 50px; 
            }
</style>
</head>
<body>
<div class="container">

    <h1>ZYRA E SEKRETARISË MËSIMORE</h1>
    <h2>{{  Str::upper( trans('certificate.title') ) }}</h2>

    <div class="head">
        <div class="left">Nr. Prot : ________</div>
        <div class="right">Tiranë, më ____ . ____ . _______</div>
    </div>

    <table class="info">
        <tr>
            <th width="45%">Emër - Mbiemër</th>
            <td width="55%">{{ $student->fullname }}</td>
        </tr>
        <tr>
            <th>Atësia</th>
            <td>{{ $student->father_name }}</td>
        </tr>
        <tr>
            <th>ID e Studentit</th>
            <td>{{ $student->number }}</td>
        </tr>
        <tr>
            <th>Nr. i Matrikullimit</th>
            <td>{{ $student->matricullation_number }}</td>
        </tr>
        <tr>
            <th>Datëlindja / Vendlindja</th>
            <td>{{ $student->birthdate->format('d.m.Y') }} - {{ $student->birthplace_city }} / {{ $student->birthplaceCountry->name }}</td>
        </tr>
        <tr>
            <th>Nr. personal</th>
            <td>{{ $student->id_personal_number }}</td>
        </tr>
        <tr>
            <th>Shtetësia</th>
            <td>{{ $student->nationality->name }}</td>
        </tr>
        <tr>
            <th>Gjuha e Mësimdhënies</th>
            <td>TODO</td>
        </tr>
        <tr>
            <th>Semestri</th>
            <td>{{ $student->semester_count }}</td>
        </tr>
        <tr>
            <th>Niveli i studimit</th>
            <td>
                @if ($student->studyProgram->type === 'bachelor')
                    Cikli i parë / Bachelor
                @else
                    Cikli i dytë / Master
                @endif
            </td>
        </tr>
    </table>

    {!! trans('certificate.text', [
        'student_name' => $student->fullname
    ]) !!}
    {{-- <p>
        Vërtetojmë që z/znj. <strong>{{ $student->fullname }}</strong> është regjistruar në  <strong>Kolegjin Universitar "Bedër"</strong> më <em>{{ $student->reg_date->format('d.m.Y') }}</em>, pranë <?=str_replace('Fakulteti', 'Fakultetit', str_replace(array(' e ', ' i '), ' të ', $student->studyProgram->department->faculty->name)); ?>,  <?=$student->studyProgram->department->name; ?>, në programin <em><?=$student->studyProgram->name; ?></em> (<?= $student->studyProgram->ects_total ?> ECTS), me kohë të plotë.
    </p>
    <p>
    Studenti është në vazhdim të studimeve në vitin akademik {{ $student->academicYear->name }}.
    </p>
    <p>
    Lëshohet ky vërtetim me kërkesën e personit të interesuar.
    </p> --}}

    <div class="sign">
        <strong>Bismiljana Demaj</strong><br/>
        Përgjegjëse e Zyrës së Sekretarisë Mësimore
    </div>
</div>
<footer>
    <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-010-008-AL  Pub. Date: 01/10/2012 Upd: 01</div>
</footer>
</body>
</html>