<html>
<head>
<meta charset=utf-8 />
<style type="text/css">

body {
    margin:0;
    padding:0;
    font-family:times;
}

.container {
    width:100%;
    margin:0 auto;
    padding-top: -30; 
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


table.list {
    border-collapse:collapse;
    width:100%;
    margin:0 0;
    color:#000;
    margin-bottom:2em;
    font-size:12px;
}

table.list td {
    position: relative;
    border:1px solid #999;
    padding:10px 5px;
    text-align:center;
}

table.list th{
    border:1px solid #999;
    text-align:center;
    padding:5px;
    background-color:#95b3d7;
}

table.finfo {
    border-collapse:collapse;
    width:100%;
    margin:0 0;
    color:#000;
    margin-bottom:2em;
    font-size:12px;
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
    font-size:12px;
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

table.list tr.strikeout{
  /* this solution worked with MPDF while the ::before selectors and position absolute seemed to fail*/
  background: linear-gradient(to bottom, rgba(0,0,0,0) 0%,rgba(0,0,0,0) 48%,rgba(0,0,0,1) 48%,rgba(0,0,0,0) 52%,rgba(0,0,0,0) 100%,rgba(0,0,0,0) 100%);
}

</style>
</head>
<body>

<htmlpageheader name="header">
    @include('print.courses.exam_header')
</htmlpageheader>
<sethtmlpageheader name="header" value="on" show-this-page="1" />

<htmlpagefooter name="footer">
    @include('print.courses.exam_footer')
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
            <td>{{ Str::ucfirst($course->translated_level) }}</td>
        </tr>
        <tr>
            <th>Viti Akademik</th>
            <td>{{ $academicYear }}</td>
        </tr>232
        <tr>
            <th>Semestri</th>
            <td>{{ Str::ucfirst($semesterName) }}</td>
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
            <th>Lloji i provimit</th>
            <td>{{ Str::ucfirst($exam->type_al) }}</td>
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
            <td>{{ $exam->time }}</td>
        </tr>
        <tr>
            <th>Auditori</th>
            <td>{{ $exam->classroom?->name }}</td>
        </tr>
    </table>



    <table class="list">
        <tr>
            <th width="15%">Nr.</th>
            <th width="15%">Nr. ID Studentit</th>
            <th width="30%">EMËR - MBIEMËR</th>
            <th width="40%">NËNSHKRIMI</th>
        </tr>

        @php $count = 1; @endphp
        @foreach($course->approved_students->sortBy('first_name') as $student)
            {{-- TODO: check if student has repeated status for this course, also if course is thsesis. See old bis code. --}}
            @if ($exam->type == 'final' && $student->generateAttendancePercent($course) < config('app.attendance_required_percent_master'))  
             
            @elseif ($exam->type == 'final' && $student->generateAttendancePercent($course) < config('app.attendance_required_percent_master'))
                
            @else
                @if ($student->financeStatus === true)
                    @continue
                @endif
                <tr {!! $student->financeStatus === false ? 'class="strikeout"' : '' !!}>
                    <td>{{ $count }}.</td>
                    <td>{!! $student->financeStatus === false ? '*' : '' !!} {{ $student->number }}</td>
                    <td>{{ $student->fullname }}</td>
                    <td>&nbsp;</td>
                    @if (false)
                        <td>Has: {{ $student->generateAttendancePercent($course) }}</td>
                    @endif
                </tr>
                @php $count++; @endphp
            @endif
        @endforeach
    </table>


    <div class="sign">
        <div class="left">
            Vëzhguesi: {{ $exam->observer?->title }} {{ $exam->observer?->fullname }}<br /><br />
            <span class="emptysign">(...........................)</span>
        </div>
        <div class="right">
            Lektori:  {{ $exam->course->lecturer->title }} {{ $exam->course->lecturer->fullname }}<br /><br />
            <span class="emptysign">(...........................)</span>
        </div>
    </div>



</div>

</body>
</html>
