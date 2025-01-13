<html>
<head>
<meta charset=utf-8 />
<style type="text/css">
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
    h1 {
        font-size:16px;
        margin-bottom:30pt;
        padding-bottom:10px;
    }
    
    h2 {
        font-size:16px;
        margin-bottom:30pt;
        padding-bottom:10px;
        text-align:center;
    }
    p {
        text-align:justify;
        line-height: 2;
    }
    .container {
        width:100%;
        margin:0 auto;
        /*padding:0 60px;*/
    }
    div.sign {
        font-size:14px;
        margin-top:120px;
    }
    
    div.sign strong {
        font-size:14px;
        margin-bottom:20px;
    }
    table {
        border-width: 1px;
        border-spacing: 0px;
        border-style: none;
        border-color: #888;
        border-collapse: collapse;
        font-family:arial;
        font-size:12px;
        width:100%;
        page-break-inside:avoid;
        overflow: wrap;
    }
    table th {
        border-width: 1px;
        padding: 5px;
        border-style: inset;
        border-color: #888;
    }
    table td {
        border-width: 1px;
        padding: 5px;
        border-style: inset;
        border-color: #888;
    
    }
    
    .darker {
        background-color:#fefdc2;
        font-size:14px;
    }

    @page {
        margin-top: 4.5rem;
        margin-bottom: 7rem;
        odd-footer-name: html_footer;
    }
</style>
    <title>{{ $fileName }}</title>
</head>
<body>  
<div class="container">
    <table>
        <tr>
            <th colspan="9" class="darker" align="left">
                <strong>{{  Str::ucfirst( trans('course_descriptions.course_name') ) }} : </strong>
                @if (App::getLocale() === 'sq')
                    {{ $course->name }}
                @else
                    {{ $course->name_en }}
                @endif
            </th>
        </tr>
        <tr>
            <th colspan="2" width="80">{{  Str::ucfirst( trans('course_descriptions.course_code') ) }}</th>
            <th width="80">{{  Str::ucfirst( trans('course_descriptions.course_type') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.semester') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.lectures') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.seminars') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.lab') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.credits') ) }}</th>
            <th>ECTS</th>
        </tr>
        <tbody>
            <tr>
                <td align="center" colspan="2">{{ strtoupper($course->code) }}</td>
                <td align="center">{{ $course->type }}</td>
                <td align="center" width="100">
                    @if (App::getLocale() === 'sq')
                        {{ $course->semester->name }}
                    @else
                        {{ $course->semester->name_en }}
                    @endif
                </td>
                <td align="center">{{ $course->lecture_hour_per_week }}</td>
                <td align="center">{{ $course->seminar_hour_per_week }}</td>
                <td align="center">{{ $course->lab_hour_per_week }}</td>
                <td align="center">{{ $course->credit }}</td>
                <td align="center">{{ $course->ects }}</td>
            </tr>
            <tr>
                <th colspan="9" class="darker">&nbsp;</th>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.lecturer') ) }}</th>
                <td colspan="6">{{ $course->lecturer->fullname }}, {{ $course->lecturer->title }}</td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.assistant') ) }}</th>
                <td colspan="6">{{ $course->assistant ? $course->assistant->fullname . ', ' . $course->assistant->title : '' }}</td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_lang') ) }}</th>
                <td colspan="6">
                    @if (App::getLocale() === 'sq')
                        {{ $course->languages_alb }}
                    @else
                        {{ $course->languages_en }}
                    @endif
                    {{-- {{ $student->program_langs->map(fn($l) => App::isLocale('sq') ? $l->name_sh : $l->name)->join(', ') }} --}}
                </td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_level') ) }}</th>
                <td colspan="6">{{ ucfirst($course->translated_level) }}</td>
            </tr>

            <!-- Description & Objectives -->
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_desc') ) }}</th>
                <td colspan="6">
                    @if (App::getLocale() === 'sq')
                        {{ $course->description_alb }}
                    @else
                        {{ $course->description_en }}
                    @endif
                </td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_objectives') ) }} </th>
                <td colspan="6">
                    @if (App::getLocale() === 'sq')
                        {{ $course->objective_alb }}
                    @else
                        {{ $course->objective_en }}
                    @endif
                </td>
            </tr>

            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.core_concepts') ) }} </th>
                <td colspan="6">
                    @if (App::getLocale() === 'sq')
                        {{ $course->syllabusAlb?->basic_concepts }}
                    @else
                        {{ $course->syllabusEn?->basic_concepts }}
                    @endif
                </td>
            </tr>

            <!-- Outline -->
            <tr>
                <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_outline') ) }}</th>
            </tr>
            <tr>
                <th colspan="2" width="100">{{  Str::ucfirst( trans('course_descriptions.week') ) }}</th>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.topic') ) }}</th>
            </tr>

            @if (App::getLocale() === 'sq')
                @if ($course->syllabusAlb)
                    @foreach ($course->syllabusAlb?->outlines->sortBy('order') ?: [] as $key => $outline)
                        <tr>
                            <th colspan="2">{{ $loop->iteration }}</th>
                            <td colspan="7">{{ $outline->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @else
                @if ($course->syllabusEn)
                    @foreach ($course->syllabusEn?->outlines->sortBy('order') ?: [] as $key => $outline)
                        <tr>
                            <th colspan="2">{{ $loop->iteration }}</th>
                            <td colspan="7">{{ $outline->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @endif
        </tbody>
    </table>
   
    <table>
        <tbody>
            <!-- Prerequisites -->
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.prerequisites') ) }}</th>
                <td colspan="6">
                    @if (App::getLocale() === 'sq')
                        Studenti duhet të frekuentojë lëndën në masën minimale prej 75%.
                    @else
                        The student must attend the course at a minimum rate of 75%.
                    @endif
                </td>
            </tr>

            <!-- Textbook -->
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.literature') ) }}</th>
                <td colspan="6">
                    @if ($course->textbooks)
                    <ul>
                        @foreach ($course->textbooks as $textbook)
                            <li>{{ $textbook->textbook }}</li>
                        @endforeach
                    </ul>
                    @endif
                </td>
            </tr>

            <!-- Other References -->
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.references') ) }}</th>
                <td colspan="6">
                    @if ($course->references)
                    <ul>
                        @foreach ($course->references as $reference)
                            <li>{{ $reference->reference }}</li>
                        @endforeach
                    </ul>
                    @endif
                </td>
            </tr>

            <!-- others -->
            @if (false)
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.lab_work') ) }}</th>
                <td colspan="6"></td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.comp_work') ) }}</th>
                <td colspan="6"></td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.other') ) }}</th>
                <td colspan="6"></td>
            </tr>
            @endif

            <!-- Outcomes -->
            @if (App::getLocale() === 'sq')
                @if (($course->syllabusAlb?->outcomes->isNotEmpty()))
                    <tr>
                        <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_outcome') ) }}</th>
                    </tr>
                @endif
                @if ($course->syllabusAlb)
                    @foreach ($course->syllabusAlb?->outcomes as $key => $outcome)
                        <tr>
                            <th colspan="2" width="100">{{ $key+1 }}</th>
                            <td colspan="7">{{ $outcome->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @else
                @if (($course->syllabusEn?->outcomes->isNotEmpty()))
                    <tr>
                        <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_outcome') ) }}</th>
                    </tr>
                @endif
                @if ($course->syllabusEn)
                    @foreach ($course->syllabusEn?->outcomes as $key => $outcome)
                        <tr>
                            <th colspan="2" width="100">{{ $key+1 }}</th>
                            <td colspan="7">{{ $outcome->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @endif
        </tbody>
    </table>

    <table>
        <tr>
            <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_evaluation') ) }}</th>
        </tr>
        <tbody>
            <!-- Course Evaluation Methods -->
            <tr>
                <th colspan="6">{{  Str::ucfirst( trans('course_descriptions.in_term_studies') ) }}</th>
                <th>{{  Str::ucfirst( trans('course_descriptions.quantity') ) }}</th>
                <th colspan="2">{{  Str::ucfirst( trans('course_descriptions.percentage') ) }}</th>
            </tr>
            <tr>
                <td colspan="6">{{  Str::ucfirst( trans('course_descriptions.midterms') ) }}</td>
                <td align="center">{{ $course->midterm_count }}</td>
                <td colspan="2" align="center">{{ $course->midterm_count * $course->midterm_percent }}</td>
            </tr>
            <tr>
                <td colspan="6">{{  Str::ucfirst( trans('course_descriptions.quizzes') ) }}</td>
                <td align="center">{{ $course->quiz_count }}</td>
                <td colspan="2" align="center">{{ $course->quiz_count * $course->quiz_percent }}</td>
            </tr>
            <tr>
                <td colspan="6">{{  Str::ucfirst( trans('course_descriptions.projects') ) }}</td>
                <td align="center">{{ $course->project_count }}</td>
                <td colspan="2" align="center">{{ $course->project_count * $course->project_percent }}</td>
            </tr>
            <tr>
                <td colspan="6">{{  Str::ucfirst( trans('course_descriptions.term_projects') ) }}</td>
                <td align="center">{{ $course->term_project_count }}</td>
                <td colspan="2" align="center">{{ $course->term_project_count * $course->term_project_percent }}</td>
            </tr>
            <tr>
                <td colspan="6">{{  Str::ucfirst( trans('course_descriptions.laboratory') ) }}</td>
                <td align="center">{{ $course->lab_count }}</td>
                <td colspan="2" align="center">{{ $course->lab_count * $course->lab_percent }}</td>
            </tr>
            <tr>
                <td colspan="6">{{  Str::ucfirst( trans('course_descriptions.class_participation') ) }} </td>
                <td align="center">{{ $course->attendance_count }}</td>
                <td colspan="2" align="center">{{ $course->attendance_count * $course->attendance_percent }}</td>
            </tr>
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_eval_percent') ) }}</th>
                <th colspan="2" align="center">{{  $course->midterm_count*$course->midterm_percent+$course->quiz_count*$course->quiz_percent+$course->project_count*$course->project_percent+$course->term_project_count*$course->term_project_percent+$course->lab_count*$course->lab_percent+$course->attendance_count*$course->attendance_percent }}</th>
            </tr>
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_final_percent') ) }}</th>
                <th colspan="2">{{ $course->final_percent }}</th>
            </tr>
            <tr>
                <th colspan="7">Total</th><th colspan="2">{{  $course->midterm_count*$course->midterm_percent+$course->quiz_count*$course->quiz_percent+$course->project_count*$course->project_percent+$course->term_project_count*$course->term_project_percent+$course->lab_count*$course->lab_percent+$course->attendance_count*$course->attendance_percent + $course->final_percent }}</th>
            </tr>



            <!-- ECTS -->
            <tr>
                <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_workload') ) }}</th>
            </tr>
            <tr>
                <th colspan="5">{{  Str::ucfirst( trans('course_descriptions.activities') ) }}</th>
                <th>{{  Str::ucfirst( trans('course_descriptions.quantity') ) }}</th>
                <th>{{  Str::ucfirst( trans('course_descriptions.duration') ) }}</th></th>
                <th colspan="2">{{  Str::ucfirst( trans('course_descriptions.total_workload') ) }}</th>
            </tr>
            <tr>
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.course_duration') ) }}</td>
                <td align="center">16</td><td align="center">{{ $course->duration_hours }}</td>
                <td colspan="2" align="center">{{ 16 * $course->duration_hours }}</td>
            </tr>
            <tr>
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.off_class_study_hours') ) }}</td>
                <td align="center">{{ $course->off_classroom_study_count }}</td>
                <td align="center">{{ $course->off_classroom_study_hour }}</td>
                <td colspan="2" align="center">{{ $course->off_classroom_study_count * $course->off_classroom_study_hour }}</td>
            </tr>
            <tr>
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.duties') ) }}</td>
                <td align="center">{{ $course->assignment_count }}</td>
                <td align="center">{{ $course->assignment_hour }}</td>
                <td colspan="2" align="center">{{ $course->assignment_count * $course->assignment_hour }}</td>
            </tr>
            <tr>
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.midterms') ) }}</td>
                <td align="center">{{ $course->midterm_count }}</td>
                <td align="center">{{ $course->midterm_hour }}</td>
                <td colspan="2" align="center">{{ $course->midterm_count * $course->midterm_hour }}</td>
            </tr>
            <tr>
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.final_exam') ) }}</td>
                <td align="center">1</td>
                <td align="center">{{ $course->final_hour }}</td>
                <td colspan="2" align="center">{{ $course->final_hour }}</td>
            </tr>
            <tr>
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.other') ) }}</td>
                <td align="center">{{ $course->other_count }}</td>
                <td align="center">{{ $course->other_hour }}</td>
                <td colspan="2" align="center">{{ $course->other_count * $course->other_hour }}</td>
            </tr>
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_hours_load') ) }}</th>
                <th colspan="2">{{ $course->total_workload }}</th>
            </tr>
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_hours_load_over_25') ) }}</th>
                <th colspan="2">{{ number_format(( $course->total_workload / 25), 2) }}</th>
            </tr>
            <tr>
                <th colspan="7">ECTS</th>
                <th colspan="2">{{ $course->ects }}</th>
            </tr>
        </tbody>
    </table>
</div>
<sethtmlpagefooter name="footer" value="on" />
<htmlpagefooter name="footer">
    <div align="right" style="font-size: 10px; border-top: 2px solid gray;"><b><em>{PAGENO}</em></b></div>
</htmlpagefooter>
</body>
    