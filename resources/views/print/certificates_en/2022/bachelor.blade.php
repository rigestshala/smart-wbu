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

</style>
</head>
<body>
<div class="container">

    <h1>THE REGISTRAR'S OFFICE</h1>
    <h2>STUDENT CERTIFICATE</h2>

    <div class="head">
        <div class="left">Prot. No : ________</div>
        <div class="right">Tirana, ____ . ____ . _______</div>
    </div>

    <table class="info">
        <tr>
            <th width="45%">Name - Surname</th>
            <td width="55%">{{ $student->fullname }}</td>
        </tr>
        <tr>
            <th>Father’s name</th>
            <td>{{ $student->father_name }}</td>
        </tr>
        <tr>
            <th>Student ID</th>
            <td>{{ $student->number }}</td>
        </tr>
        <tr>
            <th>Matriculation No.</th>
            <td>{{ $student->matricullation_number }}</td>
        </tr>
        <tr>
            <th>Date and Place of Birth</th>
            <td>{{ $student->birthdate->format('d.m.Y') }} - {{ $student->birthplace_city }} / {{ $student->birthplaceCountry->name }}</td>
        </tr>
        <tr>
            <th>{{ $student->id_document_type }}</th>
            <td>{{ $student->id_personal_number }}</td>
        </tr>
        <tr>
            <th>Citizenship</th>
            <td>{{ $student->citizenship }}</td>
        </tr>
        <tr>
            <th>Language of Study</th>
            <? if ($_rd['student']['program_rel_id'] == 18 && date('Y', strtotime($_rd['student']['registration_date'])) == 2021 ): ?>
            <td>: English</td>
            <? else: ?>
            <td>: <?=$_rd['student']['program_langs']; ?> 
            <? endif ?>
        </tr>
        <tr>
            <th>Semester</th>
            <td>{{ $student->semester_count }}</td>
        </tr>
        <tr>
            <th>Level of Study</th>
            <td> 
                @if ($student->studyProgram->type === 'bachelor')
                  First Cycle / Bachelor
                @else
                  Second Cycle / Master
                @endif
            </td>
        </tr>
    </table>

    <p>
        This is to certify that <? if ($_rd['student']['gender']=='Male') : ?>Mr.<? else : ?>Ms.<? endif; ?> <strong><?=$_rd['student']['name'] . ' ' . $_rd['student']['surname']; ?></strong> has been enrolled at <strong>University College "Bedër"</strong> since <em><?=date('d.m.Y', strtotime($_rd['student']['registration_date'])); ?></em>, in the <?=$_rd['student']['faculty_name']; ?>,  <?=$_rd['student']['department_name']; ?> at the <em><?=$_rd['student']['program_name']; ?></em> program. (<?= $_rd['student']['ects_total'] ?>  ECTS).
    </p>
    <p>
    The student is attending full time studies on <?=$_rd['semester']['year_name']; ?> academic year.
    </p>
    <p>
    This statement is issued upon the student's request to be used wherever deemed necessary.
    </p>

    <div class="sign">
        <strong>Bismiljana Demaj</strong><br/>
        Head of Registrar’s Office
    </div>
</div>
</body>
</html>