<html>
<head>
<meta charset=utf-8 />
<style type="text/css">

body {
    margin:0;
    padding:0;
    font-family:arial;
    color:#000;
}

.container {
    width:100%;
    margin:0 auto;
    padding-top: -70px;
    /*padding:0 60px;*/
}
table {
	border-width: 1px;
	border-spacing: 0px;
	border-style: none;
	border-collapse: collapse;
}
table th {
	border-width: 1px;
	padding: 5px;
	border-style: solid;
}
table td {
	border-width: 1px;
	padding: 5px;
	border-style: solid;
}

table.info {
    border-collapse:collapse;
    width:60%;
    margin:0 0;
    color:#000;
    margin-bottom:2em;
    font-size:11px;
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


table.list {
    border-collapse:collapse;
    width:90%;
    margin:0 0;
    color:#000;
    margin-bottom:2em;
    font-size:11px;
}

table.list td {
    border:1px solid #999;
    padding:3px 3px;
    text-align:center;
}

table.list th{
    border:1px solid #999;
    text-align:center;
    padding:3px;
    background-color:#eaeaea;
}

table.list tr.desc th {
    background-color:#dfdfdf;
}

table.list td.sp {
    font-weight:bold;
}

table.list td.empty {
    background-color:#fec5c6;
    font-size:11px;
    font-weight:bold;
}

table.finfo {
    border-collapse:collapse;
    width:100%;
    margin:0 0;
    color:#000;
    margin-bottom:2em;
    font-size:11px;
}

table.finfo td {
    border:1px solid #999;
    padding:5px;
    padding:10px 5px;
}

table.finfo th{
    border:1px solid #999;
    text-align:left;
    padding:5px;
}

div.sign {
    font-size:11px;
}

div.sign .left {
    width:45%;
    float:left;
}

div.sign .right {
    width:45%;
    float:right;
}

div.sign .emptysign {
    font-size:14px;
    line-height:40px;
    letter-spacing:0.4em;
}

</style>
</head>
<body>
    <htmlpageheader name="header">
        @include('print.courses.grades.grades_list_points_header')
    </htmlpageheader>
    <sethtmlpageheader name="header" value="on" show-this-page="1" />
    
    <htmlpagefooter name="footer">
        @include('print.courses.grades.grades_list_points_footer')
    </htmlpagefooter>
    <sethtmlpagefooter name="footer" value="on" />

<div class="container">

    <table class="info">
        <tr>
            <th>Fakulteti</th>
            <td>{{ $facultyName }}</td>
        </tr>
        <tr>
            <th>Departamenti</th>
            <td>{{ $departmentName }}</td>
        </tr>
        <tr>
            <th>Cikli i studimit</th>
            <td>{{ ucfirst($course->translated_level) }}</td>
        </tr>
        <tr>
            <th>Viti Akademik</th>
            <td>{{ $academicYear }}</td>
        </tr>
        <tr>
            <th>Semestri</th>
            <td>{{ $semesterName }}</td>
        </tr>
        <tr>
            <th>Lënda</th>
            <td>{{ $course->code }} - {{ $course->section_order }} / {{ $course->name }}</td>
        </tr>
        <tr>
            <th>Lektori</th>
            <td>{{ $course->lecturer->title }} {{ $course->lecturer->fullname }}</td>
        </tr>
        <tr>
            <th>Lloji i vlerësimit</th>
            <td>{{ ucfirst($exam->type_al) }}</td>
        </tr>
        <tr>
            <th>Data</th>
            <td>
                @if (strlen($exam->date) > 2)
                    {{ date('d.m.Y', strtotime($exam->date)) }}
                @else
                    &nbsp;
                @endif
            </td>
        </tr>
        <tr>
            <th>Ora</th>
            <td>{{ \Carbon\Carbon::parse($exam->time)->format('H:i') }}</td>
        </tr>
        <tr>
            <th>Auditori</th>
            <td>{{ $exam->classroom?->name }}</td>
        </tr>
    </table>


    <table class="list">
        <tr>
            <th width="10%">Nr.</th>
            <th width="20%">Nr. ID Studentit</th>
            <th width="30%">Emër - Mbiemër</th>
            <th width="40%">Pikë (Nga {{ $exam->over_point }})</th>
        </tr>
    
        @php $count = 1; @endphp
        @foreach ($course->studentRegistrations()->with('student')->get()->sortBy('student.fullname') as $courseRegistration)
            @php 
                $student = $courseRegistration->student; 
                $existingStudentExam = $student->examGrades->where('exam_id', $exam->id)->where('course_id', $course->id)->first();
            @endphp
            @if ( $exam->type === 'final' && $student->generateAttendancePercent($course) < config('app.attendance_required_percent_master') && 
                    ( !$courseRegistration->isRepeat || ( $courseRegistration->isRepeat && !$existingStudentExam?->student_attended )) && 
                    !$course->version->is_thesis)
                @continue
            @else
                <tr>
                    <td>{{ $count }}.</td>
                    <td>{{ $student->number }}</td>
                    <td>{{ $student->fullname }}</td>
                    <td class="sp">
                        @if ( $existingStudentExam?->student_attended === false)
                            NA
                        @else
                            {{ $existingStudentExam?->grade_point }}
                        @endif
                    </td>
                </tr>
                @php $count++; @endphp
            @endif
        @endforeach
    </table>
    

</div>
</body>
</html>