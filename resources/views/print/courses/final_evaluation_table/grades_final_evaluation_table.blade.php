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
    width:100%;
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
    font-size:12px;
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
        @include('print.courses.final_evaluation_table.header_grades_final_evaluation_table')
    </htmlpageheader>
    <sethtmlpageheader name="header" value="on" show-this-page="1" />

    <htmlpagefooter name="footer">
        @include('print.courses.final_evaluation_table.footer_grades_final_evaluation_table')
    </htmlpagefooter>
    <sethtmlpagefooter name="footer" value="on" />
<div class="container">


    <table class="info">
        <tr>
            <th>Fakulteti</th>
            <td>{{ ucfirst($facultyName) }}</td>
        </tr>
        <tr>
            <th>Departamenti</th>
            <td>{{ ucfirst($departmentName) }}</td>
        </tr>
        <tr>
            <th>Cikli i studimit</th>
            <td>{{ ucfirst($course->version->level) }}</td>
        </tr>
        <tr>
            <th>Viti Akademik</th>
            <td>{{ $academicYear }}</td>
        </tr>
        <tr>
            <th>Semestri</th>
            <td>{{ ucfirst($semesterName) }}</td>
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
            <th>Data</th>
            <td>{{ \Carbon\Carbon::now()->format('d.m.Y') }}</td>
        </tr>
    </table>

    <table class="list">
        <thead>
        <tr>
            <th width="39%" colspan="3">&nbsp;</th>
            @foreach ($exams as $exam)
                <th>{{ ucfirst($exam->type) }}</th>
            @endforeach
            <th width="15%" colspan="2" rowspan="2">&nbsp;</th>
        </tr>
        <tr class="desc">
            <th colspan="3" style="text-align:right;" align="right">Përqindjet e vlerësimit :</th>
            @foreach ($exams as $exam)
                <th>{{ $exam->percent }}%</th>
            @endforeach
        </tr>
        <tr>
            <th width="6%">Nr.</th>
            <th width="8%">ID e studentit</th>
            <th width="17%">Emër - Mbiemër</th>
            @foreach ($exams as $exam)
                <th>Pikët/{{ $exam->over_point }}</th>
            @endforeach

            <th>Pikët finale/100</th>
            <th>Nota shkronjë</th>
        </tr>
        </thead>
    </table>

    <table class="list">
        
        @php $count = 1 @endphp
        @foreach ($students as $student)
            <tr>
                <td>{{ $count }}</td>
                <td>{{ $student->number }}</td>
                <td>{{ $student->fullname }}</td>
                @foreach ($exams as $exam)
                    @php
                        $grade = '';
                        $class = '';
                        if ($student['grades']['exam_'.$exam['exam_id']]['grade'] === null) {
                            $grade = '?';
                            $class = 'empty';
                        } elseif ($student['grades']['exam_'.$exam['exam_id']]['grade_type'] == 2) {
                            $grade = $student['grades']['exam_'.$exam['exam_id']]['grade_letter'];
                            $class = 'warn';
                        } else {
                            $grade = $student['grades']['exam_'.$exam['exam_id']]['grade'];
                            $class = 'ok';
                        }
                    @endphp
                    <td class="{{ $class }}">{{ $grade }}</td>
                @endforeach

                <td class="sp">
                    @if ($student['overall']['grade_type'] == 1)
                        @if ($student['overall']['grade'] !== null)
                            {{ number_format($student['overall']['grade'], 2) }}
                        @else
                            ?
                        @endif
                    @elseif ($student['overall']['grade_type'] == 2)
                        @if ($student['overall']['grade_letter'] !== null)
                            -
                        @else
                            ?
                        @endif
                    @endif
                </td>
                <td class="sp">
                    @if ($student['overall']['grade_type'] == 1)
                        @if ($student['overall']['grade'] !== null)
                            {{ $student['overall']['grade_letter'] }}
                        @else
                            ?
                        @endif
                    @elseif ($student['overall']['grade_type'] == 2)
                        @if ($student['overall']['grade_letter'] !== null)
                            {{ $student['overall']['grade_letter'] }}
                        @else
                            ?
                        @endif
                    @endif
                    @if ($student['is_repeat'] == true) (R)@endif
                </td>
            </tr>
            @php $count++; @endphp
        @endforeach

    </table>

</div>
</body>
</html>
