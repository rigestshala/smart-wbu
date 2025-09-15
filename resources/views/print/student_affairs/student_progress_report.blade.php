<html>
<head>
<style type="text/css">

body {
    margin:0;
    padding:0;
    font-family:arial;
    font-size:12px;
    color:#000;
    padding-top:0px;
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

.container {
    width:100%;
    margin:0 auto; 
}
.title {
    text-align: center;
    font-size: 12px;
    padding-bottom: -20px;
}
table.sample {
    border-width: 1px;
    border-spacing: 0px;
    border-style: none;
    border-color: #999;
    border-collapse: collapse;
    margin-top: 14px;
}
table.sample th {
    border-width: 1px;
    padding: 5px;
    border-style: inset;
    border-color: #999;
}
table.sample td {
    border-width: 1px;
    padding: 5px;
    border-style: inset;
    border-color: #999;
}
td {
    text-align: center;
}

@page {
    margin-top: 4.5rem;
    margin-bottom: 1rem;
}
    
</style>
<title>{{ $fileName }}</title>
</head>
<body>
    <div class="container">
       <h4 class="title">WESTERN BALKANS University. Tirana. Albania</h4>
       <h4 class="title">Student Progress Report</h4>

       <table class="sample" cellpadding="5" cellspacing="0" width="100%">
            <tr>
                <th width="30%" align="left">Student name</th>
                <td colspan="6">{{ $data['student']['name'] }} {{ $data['student']['surname'] }}</td>
            </tr>
            <tr>
                <th width="30%" align="left">Student ID number</th>
                <td colspan="6">{{ $data['student']['pid_no'] }}</td>
            </tr>
            <tr>
                <th width="30%" align="left">Academic year</th>
                <th colspan="6">2022/2023</th>
            </tr>
            <tr>
                <th rowspan="2" width="30%" align="left">Semester of studies</th>
                <th colspan="3">winter semester</th>
                <th colspan="3">summer semester</th>
            </tr>
            <tr>
                <th colspan="3">&#8730</th>
                <th colspan="3">&#8730</th>
            </tr>
            <tr>
                <th width="30%" align="left">Year of studies</th>
                <td colspan="6">
                    @if ($yearOfStudies == 1)
                        {{ $yearOfStudies }}<sup>st</sup>
                    @elseif ($yearOfStudies == 2)
                        {{ $yearOfStudies }}<sup>nd</sup>
                    @elseif ($yearOfStudies == 3)
                        {{ $yearOfStudies }}<sup>rd</sup>
                    @else
                        {{ $yearOfStudies }}<sup>th</sup>
                    @endif
                </td>
            </tr>
            <tr>
                <th colspan="7" style="background-color: #FBD4B4;">&nbsp;</th>
            </tr>
            <tr>
                <th rowspan="2" width="30%">Subject</th>
                <th colspan="5">Final grade</th>
                <th rowspan="3">Remarks</th>
            </tr>
            <tr>
                <th rowspan="2">Credits</th>
                <th rowspan="2">Score %</th>
                <th rowspan="2">Final <br> score %</th>
                <th colspan="2">Grade</th>
            </tr>
            <tr>
                <th>WINTER SEMESTER</th>
                <th>Grade</th>
                <th>ECTS</th>
            </tr>
            @foreach ($filteredSemesters[0]['courses']['include_average'] as $course)
                <tr>
                    <td align="left"> <strong>{{ $loop->iteration }}. {{ $course['code'] }}</strong> - {{ $course['name'] }}</td>
                    <td>{{ $course['credit'] }}</td>
                    <td>100%</td>
                    <td>{{ $course['grade_point'] }}</td>
                    <td>{{ $course['grade_letter'] }}</td>
                    <td>{{ $course['ects'] }}</td>
                    <td></td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" style="background-color: #FBD4B4; border-top: none; border-bottom: none;"></td>
                <td>GPA</td>
                <td colspan="2" style="background-color: #FBD4B4; border-bottom: none;"></td>
            </tr>
            <tr>
                <td colspan="3" style="background-color: #FBD4B4; border-top: none; border-bottom: none;"></td>
                <td>7.50</td>
                <td>{{ number_format($filteredSemesters[0]['total']['total_average_ten'], 2) }}</td>
                <td>10.0</td>
                <td colspan="1" style="background-color: #FBD4B4; border-top: none; border-bottom: none;"></td>
            </tr>
            <tr>
                <td colspan="7" style="background-color: #FBD4B4; border-top: none;">&nbsp;</td>
            </tr>
            @if (isset($filteredSemesters[1]))
                <tr style="background-color: #FBD4B4;">
                    <th>SUMMER SEMESTER</th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>
                @foreach ($filteredSemesters[1]['courses']['include_average'] as $course)
                    <tr>
                        <td align="left"> <strong> {{ $loop->iteration }}. {{ $course['code'] }}</strong> - {{ $course['name'] }}</td>
                        <td>{{ $course['credit'] }}</td>
                        <td>100%</td>
                        <td>{{ $course['grade_point'] }}</td>
                        <td>{{ $course['grade_letter'] }}</td>
                        <td>{{ $course['ects'] }}</td>
                        <td></td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" style="background-color: #FBD4B4; border-top: none; border-bottom: none;"></td>
                    <td>GPA</td>
                    <td colspan="2" style="background-color: #FBD4B4; border-bottom: none;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="background-color: #FBD4B4; border-top: none; border-bottom: none;"></td>
                    <td>7.50</td>
                    <td>{{ number_format($filteredSemesters[1]['total']['total_average_ten'], 2) }}</td>
                    <td>10.0</td>
                    <td colspan="1" style="background-color: #FBD4B4; border-top: none; border-bottom: none;"></td>
                </tr>
                <tr>
                    <td colspan="7" style="background-color: #FBD4B4; border-top: none;">&nbsp;</td>
                </tr>
            @endif
            <tr>
                <td colspan="2" style="background-color: #dbe5f1;"></td>
                <td>CGPA</td>
                <td colspan="4" style="background-color: #dbe5f1;"></td>
            </tr>
            <tr>
                <td colspan="1" style="background-color: #dbe5f1;"></td>
                <td>7.50</td>
                <td>{{ number_format($data['transcript']['final']['average_ten'], 2) }}</td>
                <td>10.0</td>
                <td colspan="3" style="background-color: #dbe5f1;"></td>
            </tr>
            <tr>
                <td colspan="7" style="background-color: #dbe5f1;">&nbsp;</td>
            </tr>
        </table>

        <pagebreak>

        <table class="sample" cellpadding="5" cellspacing="0" width="100%">
            <tr>
                <th width="25%" align="left"></th>
                <th>good</th>
                <th>very good</th>
                <th>excellent</th>
            </tr>
            <tr>
                <th width="25%" align="left">Attendance</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th width="25%" align="left">Discipline and behavior</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th width="25%" align="left">Overall attitude</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th width="25%" align="left">Leadership</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th width="25%" align="left">Participation in community activities</th>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="4" style="background-color: #FBD4B4;">&nbsp;</th>
            </tr>
            <tr>
                <th width="25%">Date of report</th>
                <th colspan="3">Signature</th>
            </tr>
            <tr>
                <th width="25%">&nbsp;</th>
                <td colspan="3"></td>
            </tr>
        </table>
    </div>
</body>
</html>