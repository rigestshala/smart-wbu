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

@page :first {
    margin-top: 15rem;
    margin-bottom: 1rem;
    footer: firstPageFooter;
}
@page {
    margin-top: 5rem;
    margin-bottom: 8rem;
    footer: footer;
}
</style>

<div class="container">

    <h1>{{  Str::upper( trans('course_descriptions.office') ) }}</h1>

    <div class="head">
        <div class="left">{{  Str::ucfirst( trans('certificate.prot_no') ) }} : ________</div>
        <div class="right">{{  Str::ucfirst( trans('certificate.city') ) }} ____ . ____ . _______</div>
    </div>

    <h2>{{  Str::ucfirst( trans('course_descriptions.title') ) }}</h2>

    @php
        $faculty_name = str_replace('Fakulteti', 'Fakultetit', str_replace(array(' e ', ' i '), ' të ', $student->studyProgram->department->faculty->name));
        $faculty_name_en = str_replace('Fakulteti', 'Fakultetit', str_replace(array(' e ', ' i '), ' të ', $student->studyProgram->department->faculty->name_en));
    @endphp

    {!! trans('course_descriptions.text', [
        'student_name' => $student->fullname,
        'student_reg_date' => $student->reg_date->format('d.m.Y'),
        'faculty' => \App::getLocale() === 'en' ? $faculty_name_en : $faculty_name,
        'department' =>\App::getLocale() === 'en' ? $student->studyProgram->department->name_en : $student->studyProgram->department->name ,
        'study_program' => \App::getLocale() === 'en' ? $student->studyProgram->name_en : $student->studyProgram->name,
        'study_program_ects' => $student->studyProgram->ects_total,
        'study_period' => $student->status === 'ongoing' ? $student->reg_date->format('Y') . '-' . date('Y') : $student->reg_date->format('Y') . '-' . $student->graduation?->graduation_date->format('Y'),
    ]) !!}

    <div class="sign">
        <strong>Bismiljana DEMAJ</strong><br/>
        {{ Str::ucfirst( trans('course_descriptions.office_employer_role') ) }}
    </div>
    <setpagefooter name="firstPageFooter"/>
    <pagebreak>

@foreach ($semesterCourses as $key => $semester )
    @php $currentSemester = $loop->iteration; @endphp
    @foreach ($semester as $course)

    <setpagefooter name="footer"/>

    <table class="syllabus" autosize="1">
        <tr>
            <th colspan="9" class="tal big darker" align="left">
                <strong>{{  Str::ucfirst( trans('course_descriptions.course_name') ) }} : </strong>
                {{-- @if (App::getLocale() === 'sq')
                    {{ $course->name }}
                @else --}}
                    {{ $course->name_en }}
                {{-- @endif --}}
            </th>
          </tr>
        <tr>
          <th colspan="2" class="darker2" style="width:100px;">{{  Str::ucfirst( trans('course_descriptions.course_code') ) }}</th>
            <th class="darker2" style="width:50px;">{{  Str::ucfirst( trans('course_descriptions.course_type') ) }}</th>
            <th class="darker2" width="100">{{  Str::ucfirst( trans('course_descriptions.semester') ) }}</th>
            <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.lectures') ) }}</th>
            <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.seminars') ) }}</th>
            <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.lab') ) }}</th>
            <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.credits') ) }}</th>
            <th class="darker2">ECTS</th>
        </tr>
        <tbody>
            <tr class="tac">
                <td style="text-align: center;" colspan="2">{{ strtoupper($course->code) }}</td>
                <td style="text-align: center;">{{ $course->type }}</td>
                <td style="text-align: center;">{{ $currentSemester }}</td>
                <td style="text-align: center;">{{ $course->lecture_hour_per_week }}</td>
                <td style="text-align: center;">{{ $course->seminar_hour_per_week }}</td>
                <td style="text-align: center;">{{ $course->lab_hour_per_week }}</td>
                <td style="text-align: center;">{{ $course->credit }}</td>
                <td style="text-align: center;">{{ $course->ects }}</td>
            </tr>
            {{-- <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.lecturer') ) }}</th>
                <td colspan="5">{{ $course->lecturer->fullname }}, {{ $course->lecturer->title }}</td>
            </tr> --}}
            {{-- <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.assistant') ) }}</th>
                <td colspan="5">{{ $course->assistant ? $course->assistant->fullname . ', ' . $course->assistant->title : '' }}</td>
            </tr> --}}
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_lang') ) }}</th>
                <td colspan="6">
                    @if (App::getLocale() === 'sq')
                        {{ $student->program_language->name_sh }}
                    @else
                        {{ $student->program_language->name }}
                    @endif
                </td>
            </tr>
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_level') ) }}</th>
                <td colspan="6">
                    {{ $course->translated_level }}
                </td>
            </tr>
            <setpagefooter name="footer"/>
            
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

            <!-- Outline -->
            <tr>
                <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_outline') ) }}</th>
            </tr>
            <tr><th class="darker2" style="width:30px;">{{  Str::ucfirst( trans('course_descriptions.week') ) }}</th><th colspan="8" class="darker2">{{  Str::ucfirst( trans('course_descriptions.topic') ) }}</th></tr>

            @if (App::getLocale() === 'sq')
                @if ($course->syllabusAlb)
                    @foreach ($course->syllabusAlb?->outlines as $key => $outline)
                        <tr>
                            <th>{{ $key+1 }}</th>
                            <td colspan="8">{{ $outline->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @else
                @if ($course->syllabusEn)
                    @if ($course->syllabusEn->outlines)
                        @foreach ($course->syllabusEn?->outlines as $key => $outline)
                            <tr>
                                <th>{{ $key+1 }}</th>
                                <td colspan="8">{{ $outline->text }}</td>
                            </tr>
                        @endforeach
                    @else
                        @foreach ($course->syllabusAlb?->outlines as $key => $outline)
                            <tr>
                                <th>{{ $key+1 }}</th>
                                <td colspan="8">{{ $outline->text }}</td>
                            </tr>
                        @endforeach
                    @endif
                @endif
            @endif


            <!-- Prerequisites -->
            {{-- <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.prerequisites') ) }}</th>
                <td colspan="5"></td>
            </tr> --}}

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
            {{-- <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.lab_work') ) }}</th>
                <td colspan="5"></td>
            </tr>
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.comp_work') ) }}</th>
                <td colspan="5"></td>
            </tr>
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.other') ) }}</th>
                <td colspan="5"></td>
            </tr> --}}

            <!-- Outcomes -->
            <tr>
                <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_outcome') ) }}</th>
            </tr>

            @if (App::getLocale() === 'sq')
                @if ($course->syllabusAlb)
                    @foreach ($course->syllabusAlb?->outcomes as $key => $outcome)
                        <tr>
                            <th>{{ $key+1 }}</th>
                            <td colspan="8">{{ $outcome->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @else
                @if ($course->syllabusEn)
                    @foreach ($course->syllabusEn?->outcomes as $key => $outcome)
                        <tr>
                            <th>{{ $key+1 }}</th>
                            <td colspan="8">{{ $outcome->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @endif

            <!-- Course Evaluation Methods -->
            <tr>
                <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_evaluation') ) }}</th>
            </tr>
            <tr>
                <th colspan="6" class="darker2">{{  Str::ucfirst( trans('course_descriptions.in_term_studies') ) }}</th>
                <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.quantity') ) }}</th>
                <th colspan="2" class="darker2">{{  Str::ucfirst( trans('course_descriptions.percentage') ) }}</th>
            </tr>
            <tr><td colspan="6">{{  Str::ucfirst( trans('course_descriptions.midterms') ) }}</td><td class="tac">{{ $course->midterm_count }}</td><td colspan="2" class="tac">{{ $course->midterm_count * $course->midterm_percent }}</td></tr>
            <tr><td colspan="6">{{  Str::ucfirst( trans('course_descriptions.quizzes') ) }}</td><td class="tac">{{ $course->quiz_count }}</td><td colspan="2" class="tac">{{ $course->quiz_count * $course->quiz_percent }}</td></tr>
            <tr><td colspan="6">{{  Str::ucfirst( trans('course_descriptions.projects') ) }}</td><td class="tac">{{ $course->project_count }}</td><td colspan="2" class="tac">{{ $course->project_count * $course->project_percent }}</td></tr>
            <tr><td colspan="6">{{  Str::ucfirst( trans('course_descriptions.term_projects') ) }}</td><td class="tac">{{ $course->term_project_count }}</td><td colspan="2" class="tac">{{ $course->term_project_count * $course->term_project_percent }}</td></tr>
            <tr><td colspan="6">{{  Str::ucfirst( trans('course_descriptions.laboratory') ) }}</td><td class="tac">{{ $course->lab_count }}</td><td colspan="2" class="tac">{{ $course->lab_count * $course->lab_percent }}</td></tr>
            <tr><td colspan="6">{{  Str::ucfirst( trans('course_descriptions.class_participation') ) }} </td><td class="tac">{{ $course->attendance_count }}</td><td colspan="2" class="tac">{{ $course->attendance_count * $course->attendance_percent }}</td></tr>
            <tr><th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_eval_percent') ) }}</th><th colspan="2">{{  $course->midterm_count*$course->midterm_percent+$course->quiz_count*$course->quiz_percent+$course->project_count*$course->project_percent+$course->term_project_count*$course->term_project_percent+$course->lab_count*$course->lab_percent+$course->attendance_count*$course->attendance_percent }}</th></tr>
            <tr><th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_final_percent') ) }}</th><th colspan="2">{{ $course->final_percent }}</th></tr>
            <tr><th colspan="7">Total</th><th colspan="2">{{  $course->midterm_count*$course->midterm_percent+$course->quiz_count*$course->quiz_percent+$course->project_count*$course->project_percent+$course->term_project_count*$course->term_project_percent+$course->lab_count*$course->lab_percent+$course->attendance_count*$course->attendance_percent + $course->final_percent }}</th></tr>



            <!-- ECTS -->
            {{-- <tr>
                <th colspan="9" class="darker" align="left">{{  Str::ucfirst( trans('course_descriptions.course_workload') ) }}</th>
            </tr>
            <tr>
                <th colspan="5" class="darker2">{{  Str::ucfirst( trans('course_descriptions.activities') ) }}</th>
                <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.quantity') ) }}</th>
                <th class="darker2">{{  Str::ucfirst( trans('course_descriptions.duration') ) }}</th></th>
                <th colspan="2" class="darker2">{{  Str::ucfirst( trans('course_descriptions.total_workload') ) }}</th>
            </tr>
            <tr class="tac">
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.course_duration') ) }}</td>
                <td>16</td><td>{{ $course->duration_hours }}</td><td colspan="2">{{ 16 * $course->duration_hours }}</td>
            </tr>
            <tr class="tac">
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.off_class_study_hours') ) }}</td>
                <td>{{ $course->off_classroom_study_count }}</td><td>{{ $course->off_classroom_study_hour }}</td><td colspan="2">{{ $course->off_classroom_study_count * $course->off_classroom_study_hour }}</td>
            </tr>
            <tr class="tac">
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.duties') ) }}</td>
                <td>{{ $course->assignment_count }}</td><td>{{ $course->assignment_hour }}</td><td colspan="2">{{ $course->assignment_count * $course->assignment_hour }}</td>
            </tr>
            <tr class="tac">
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.midterms') ) }}</td>
                <td>{{ $course->midterm_count }}</td><td>{{ $course->midterm_hour }}</td><td colspan="2">{{ $course->midterm_count * $course->midterm_hour }}</td>
            </tr>
            <tr class="tac">
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.final_exam') ) }}</td>
                <td>1</td><td>{{ $course->final_hour }}</td><td colspan="2">{{ $course->final_hour }}</td>
            </tr>
            <tr class="tac">
                <td colspan="5">{{  Str::ucfirst( trans('course_descriptions.other') ) }}</td>
                <td>{{ $course->other_count }}</td><td>{{ $course->other_hour }}</td><td colspan="2">{{ $course->other_count * $course->other_hour }}</td>
            </tr>
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_hours_load') ) }}</th>
                <th colspan="2">{{ $course->total_workload }}</th>
            </tr>
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.total_hours_load_over_25') ) }}</th>
                <th colspan="2">{{ number_format($course->total_workload_over_twenty_five, 2) }}</th>
            </tr>
            <tr>
                <th colspan="7">ECTS</th>
                <th colspan="2">{{ $course->ects }}</th>
            </tr> --}}


        </tbody>
    </table>

    @if (!$loop->parent->last)
        <pagebreak>
    @endif

    @endforeach
@endforeach
<htmlpagefooter name="footer">
    <div align="right" style="font-size: 10px; border-top: 2px solid gray;"><b><em>{PAGENO}</em></b></div>
</htmlpagefooter>

<htmlpagefooter name="firstPageFooter">
    <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-010-008-AL  Pub. Date: 01/10/2012 Upd: 01</div>
</htmlpagefooter>

</div>
