<html>
<style type="text/css">
    body {
        margin:0;
        padding:0;
        font-family:arial;
        margin:0%;
    }
    
    .content {
        width:98%;
        margin:0 auto;
    }
    
    table {
        border-collapse:collapse;
        font-size:8pt;
        line-height:1.5em;
        margin-bottom:15pt;
        width:100%;
        page-break-inside: avoid;
    }
    
    td, th {
        padding:2pt;
        border:1px solid #eee;
    }
    
    .leftmain .info table {
        width:100%;
    }
    
    .leftmain .info td.th {
        width:25%;
        font-weight:bold;
    }
    
    td.desc  {
        padding:4px;
        text-align:justify;
    }
    
    table th.header {
        background-color:#eee;
    }
    
    h3 {
        margin:5pt 0;
    }
    
    .sign-container {
        margin-top:40px;
        margin-bottom:40px;
    }
    
    div.sign {
        width:50%;
        float:left;
        font-size:12px;
    }
    
    div.date {
        width:45%;
        float:right;
        text-align:right;
        font-size:12px;
    }
</style>
<div class="content">
    <h3>{{  Str::upper( trans('course_descriptions.title') ) }}</h3>
    <div class="leftmain">
        <div class="info">
            <table border="0" cellspacing="0" cellpadding="0" >
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.name') ) }} - {{  Str::ucfirst( trans('course_descriptions.surname') ) }}</td>
                    <td>{{ $student->fullname }}</td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.student_id') ) }}</td>
                    <td>{{ $student->number }}</td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.matriculation_number') ) }}</td>
                    <td>{{ $student->matricullation_number }}</td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.birthdate') ) }}</td>
                    <td>{{ $student->birthdate->format('d.m.Y') }}</td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.reg_date') ) }}</td>
                    <td>{{ $student->reg_date->format('d.m.Y') }}</td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.study_level') ) }}</td>
                    <td>
                        @if (App::getLocale() === 'al') 
                            @if ($student->studyProgram->type === 'bachelor')
                                Cikli i parë
                            @else
                                Cikli i dytë
                            @endif
                        @else
                            @if ($student->studyProgram->type === 'bachelor')
                                First Cycle
                            @else
                                Second Cycle
                            @endif
                        @endif
                    </td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.program') ) }}</td>
                    <td>
                        @if (App::getLocale() === 'al') 
                            {{ $student->studyProgram->name }}
                        @else
                            {{ $student->studyProgram->name_en }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.department') ) }}</td>
                    <td>
                        @if (App::getLocale() === 'al') 
                            {{ $student->studyProgram->department->name }}
                        @else
                            {{ $student->studyProgram->department->name_en }}
                        @endif
                    </td>
                </tr>

                @if ($student->studyProgram->type === 'bachelor')
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.minor') ) }}</td>
                    <td>-</td>
                </tr>
                @else
                <tr>
                    <td align="left" valign="top" class="th">Drejtimi</td>
                    <td>-</td>
                </tr>
                @endif

                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.status') ) }}</td>
                    <td>
                        
                        @if (App::getLocale() === 'al') 
                            @if ($student->status === 'ongoing')
                                Në vijim
                            @elseif ($student->status === 'graduated')
                                Diplomuar
                            @elseif ($student->status === 'terminated')
                                Ndërprerë
                            @else
                                Shkëmbyer
                            @endif
                        @else
                        @if ($student->status === 'ongoing')
                                Ongoing
                            @elseif ($student->status === 'graduated')
                                Graduated
                            @elseif ($student->status === 'terminated')
                                Terminated
                            @else
                                Exchanged
                            @endif
                        @endif
                    </td>
                </tr>
                <tr>
                    <td align="left" valign="top" class="th">{{  Str::ucfirst( trans('course_descriptions.grad_date') ) }}</td>
                    <td>-</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="rightmain">
        @foreach ($courses as $course)
        <table cellspacing="0">
            <tr>
                <th align="left" colspan="7" class="header">
                    @if (App::getLocale() === 'al') 
                        {{ $course->code }} - {{ $course->name }}
                    @else
                        {{ $course->code }} - {{ $course->name_en }}
                    @endif
                </th>
            </tr>

            <tr>
                <th align="center" width="14%">{{  Str::ucfirst( trans('course_descriptions.course_type') ) }}</th>
                <th align="center" width="14%">{{  Str::ucfirst( trans('course_descriptions.semester') ) }}</th>
                <th align="center" width="15%">{{  Str::ucfirst( trans('course_descriptions.lectures') ) }}</th>
                <th width="15%" align="center">{{  Str::ucfirst( trans('course_descriptions.seminars') ) }}</th>
                <th width="15%" align="center">{{  Str::ucfirst( trans('course_descriptions.lab') ) }}</th>
                <th width="14%" align="center">{{  Str::ucfirst( trans('course_descriptions.credits') ) }}</th>
                <th width="13%" align="center">ECTS</th>
            </tr>
            <tr>
                <td align="center" width="14%">{{ $course->type }}</td>
                <td align="center" width="14%">{{ $course->semester_order }}</td>
                <td align="center" width="15%">{{ $course->lecture_hour_per_week }}</td>
                <td width="15%" align="center">{{ $course->seminar_hour_per_week }}</td>
                <td width="15%" align="center">{{ $course->lab_hour_per_week }}</td>
                <td width="14%" align="center">{{ $course->credit }}</td>
                <td width="13%" align="center">{{ $course->ects }}</td>
            </tr>
            <tr>
                <td align="justify" colspan="7" class="desc">
                    @if (App::getLocale() === 'al') 
                        {{ $course->description_alb }}
                    @else
                        {{ $course->description_en }}
                    @endif
                </td>
            </tr>
        </table>
        <htmlpagefooter name="footer">
            <div align="right" style="font-size: 10px; border-top: 2px solid gray;"><b><em>{PAGENO} / {nbpg}</em></b></div>
        </htmlpagefooter>
        
        <setpagefooter name="footer"/>
        @endforeach
    </div>
    <div class="sign-container">
        <div class="sign">
            <strong>Bismiljana Demaj</strong><br/>
            {!!  Str::ucfirst( trans('course_descriptions.office_employer_role') ) !!}
        </div>

        <div class="date">
            {{  Str::ucfirst( trans('course_descriptions.city') ) }} {{ \Carbon\Carbon::now()->format('d.m.Y') }}
        </div>
    </div>
</div>
</html>

   

