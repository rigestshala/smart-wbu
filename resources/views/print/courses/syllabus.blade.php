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
        font-family: 'Times';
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
    }

    body, table {
        font-family: 'times_new_roman';
    }

</style>
    <title>{{ $fileName }}</title>
</head>
<body>  
<div class="container">
    @foreach($studyPrograms as $studyProgram)
    <table>
        <tr>
            <th colspan="10" align="center">
                {{ trans("course_descriptions.university")}}<br/>
                {{ mb_strtoupper($studyProgram->department->faculty->name) }}<br/>
                {{ mb_strtoupper($studyProgram->name) }}
            </th>
        </tr>
        <tr>
            <th colspan="10" align="center">
                {{ mb_strtoupper(trans("course_descriptions.course_info")) }}<br/>
                <strong>{{  Str::ucfirst( trans('course_descriptions.course_name') ) }}: </strong>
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
            <th width="80">{{  Str::title( trans('course_descriptions.semester') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.lectures') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.seminars') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.lab') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.practice') ) }}</th>
            <th>{{  Str::ucfirst( trans('course_descriptions.credits') ) }}</th>
            <th>ECTS</th>
        </tr>
        <tbody>
            <tr>
                <td align="center" colspan="2">{{ mb_strtoupper($course->code) }}</td>
                @php
                    $courseType = $studyProgram->curricula->courses->where('id', $course->version_id)->first()->pivot->type;
                @endphp
                <td align="center">{{ $courseType }}</td>
                <td align="center" width="80">
                    @php
                        $courseSemester = $studyProgram->curricula->courses->where('id', $course->version_id)->first()->pivot->semester;
                    @endphp
                    {{ ($courseSemester % 2) }} / 
                    @if(App::getLocale() === 'sq')
                        {{ $courseSemester % 2 === 0 ? 'Pranverë' : 'Vjeshtë' }}
                    @else
                        {{ $courseSemester % 2 === 0 ? 'Spring' : 'Fall' }}
                    @endif
                </td>
                <td align="center">{{ $course->lecture_hour_per_week }}</td>
                <td align="center">{{ $course->seminar_hour_per_week }}</td>
                <td align="center">{{ round($course->lab_hour_per_week * 15) }}</td>
                <td align="center">{{ round($course->practice_hour_per_week * 15) }}</td>
                <td align="center">{{ $course->credit }}</td>
                <td align="center">{{ $course->ects }}</td>
            </tr>
            <!-- <tr>
                <th colspan="10" class="darker">&nbsp;</th>
            </tr> -->
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.lecturer') ) }}</th>
                <td colspan="8">{{ $course->lecturer->title }} {{ $course->lecturer->fullname }}</td>
            </tr>
                        <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.lecturer_email') ) }}</th>
                <td colspan="8">{{ $course->lecturer->email }}</td>
            </tr>
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.assistant') ) }}</th>
                <td colspan="8">{{ $course->assistant ?  $course->assistant->title . ' ' . $course->assistant->fullname : '' }}</td>
            </tr>
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.course_lang') ) }}</th>
                <td colspan="8">
                    @if(App::getLocale() === 'sq')
                        @switch($course->version->language)
                            @case('english')
                                Anglisht
                                @break
                            @case('albanian')
                                Shqip
                                @break
                             @case('italian')
                                Italisht
                                @break
                             @case('german')
                                Gjermanisht
                                @break
                            @default
                                {{ Str::ucfirst($course->version->language) }}
                        @endswitch
                    @else
                        {{ Str::ucfirst($course->version->language) }}
                    @endif
                </td>
            </tr>
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.course_required') ) }}</th>
                <td colspan="8">
                    @php
                        $isElective = $studyProgram->curricula->courses->where('id', $course->version_id)->first()->pivot->elective;
                    @endphp
                    @if($isElective) 
                        {{ Str::ucfirst(trans('course_descriptions.elective')) }}
                    @else
                        {{ Str::ucfirst(trans('course_descriptions.compulsory')) }}
                    @endif
                </td>
            </tr>
            <tr>
                <th colspan="4" align="right">{{  Str::ucfirst( trans('course_descriptions.auditor') ) }}</th>
                <td colspan="8"></td>
            </tr>

            <!-- Description & Objectives -->
            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_desc') ) }}</th>
                <td colspan="7">
                    @if (App::getLocale() === 'sq')
                        {{ $course->description_alb }}
                    @else
                        {{ $course->description_en }}
                    @endif
                </td>
            </tr>

            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_objectives') ) }} </th>
                <td colspan="7">
                    @if (App::getLocale() === 'sq')
                        {{ $course->objective_alb }}
                    @else
                        {{ $course->objective_en }}
                    @endif
                </td>
            </tr>

            <tr>
                <th colspan="3" align="right">{{  Str::ucfirst( trans('course_descriptions.course_outcome') ) }} </th>
                <td colspan="7">
                    @if (App::getLocale() === 'sq')
                        @if ($course->syllabusAlb)
                            <ol style="padding-left: 20px;"> 
                                @foreach ($course->syllabusAlb?->outcomes as $key => $outcome)
                                <li>{{ $outcome->text }}</li>
                                @endforeach
                            </ol>
                        @endif
                    @else
                        @if (($course->syllabusEn?->outcomes->isNotEmpty()))
                            <table> 
                                @foreach ($course->syllabusEn?->outcomes as $key => $outcome)
                                    <tr>
                                        <td style="border-width: 0; padding: 0; padding-right: 8px; white-space: nowrap;" valign="top">{{$key + 1}}.</td>
                                        <td style="border-width: 0; padding: 0; padding-right: 8px;" valign="top">{{ $outcome->text }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif
                    @endif
                </td>
            </tr>

            <tr>
                <td colspan="10" align="center">
                    <strong>{{  Str::upper( trans('course_descriptions.core_concepts') ) }}</strong><br/>
                    @if (App::getLocale() === 'sq')
                        {{ $course->syllabusAlb?->basic_concepts }}
                    @else
                        {{ $course->syllabusEn?->basic_concepts }}
                    @endif
                </td>
            </tr>

            <!-- Outline -->
            <tr>
                <th colspan="10" align="center">{{  Str::upper( trans('course_descriptions.course_outline') ) }}</th>
            </tr>
            <tr>
                <th colspan="1">{{  Str::ucfirst( trans('course_descriptions.week') ) }}</th>
                <th colspan="9">{{  Str::ucfirst( trans('course_descriptions.topic') ) }}</th>
            </tr>

            @if (App::getLocale() === 'sq')
                @if ($course->syllabusAlb)
                    @foreach ($course->syllabusAlb?->outlines->sortBy('order') ?: [] as $key => $outline)
                        <tr>
                            <th colspan="2">{{ $loop->iteration }}</th>
                            <td colspan="8">{{ $outline->text }}</td>
                        </tr>
                    @endforeach
                @endif
            @else
                @if ($course->syllabusEn)
                    @foreach ($course->syllabusEn?->outlines->sortBy('order') ?: [] as $key => $outline)
                        <tr>
                            <th colspan="2">{{ $loop->iteration }}</th>
                            <td colspan="8">{{ $outline->text }}</td>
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
                <th colspan="4" align="left">{{  Str::ucfirst( trans('course_descriptions.prerequisites') ) }}</th>
                <td colspan="6">
                   
                </td>
            </tr>

            <!-- Textbook -->
            <tr>
                <th colspan="4" align="left">{{  Str::ucfirst( trans('course_descriptions.main_textbook') ) }}</th>
                <td colspan="6">
                    @if ($course->textbooks)
                    {{ $course->textbooks->first()->textbook }}
                    @endif
                </td>
            </tr>

            <tr>
                <th colspan="4" align="left">{{  Str::ucfirst( trans('course_descriptions.recommended_literature') ) }}</th>
                <td colspan="6">
                    @if ($course->textbooks->count() > 1)
                    <ul>
                        @foreach ($course->textbooks as $key => $textbook)
                            @if ($key === 0)
                                @continue
                            @else
                                <li>{{ $textbook->textbook }}</li>
                            @endif
                        @endforeach
                    </ul>
                    @endif

                     @if ($course->references)
                    <ul>
                        @foreach ($course->references as $reference)
                            <li>{{ $reference->reference }}</li>
                        @endforeach
                    </ul>
                    @endif
                </td>
            </tr>
            
            <tr>
                <th colspan="4" align="left">{{  Str::ucfirst( trans('course_descriptions.laboratory_work') ) }}</th>
                <td colspan="6">
                   
                </td>
            </tr>

            <tr>
                <th colspan="4" align="left">{{  Str::ucfirst( trans('course_descriptions.attendance') ) }}</th>
                <td colspan="6">{{ Str::ucfirst(trans('course_descriptions.attendance_text_' . Str::snake($studyProgram->qualification_level))) }}</td>
            </tr>

            <tr>
                <th colspan="4" align="left">{{  Str::ucfirst( trans('course_descriptions.code_of_ethics') ) }}</th>
                <td colspan="6">{{ Str::ucfirst(trans('course_descriptions.code_of_ethics_text')) }}</td>
            </tr>

        </tbody>
    </table>

    <table>
        <tr>
            <th colspan="10" align="center">{{  Str::upper( trans('course_descriptions.course_evaluation') ) }}</th>
        </tr>
        <tbody>
            <!-- Course Evaluation Methods -->
            
            @php

                $components = [
                    'class_participation' => [
                        'count' => $course->attendance_count,
                        'percent' => $course->attendance_count * $course->attendance_percent
                    ],
                    'assignments' => [
                        'count' => $course->assignment_count,
                        'percent' => $course->assignment_count * $course->assignment_percent
                    ],
                    'practical_assignment' => [
                        'count' => $course->practical_assignment_count,
                        'percent' => $course->practical_assignment_count * $course->practical_assignment_percent
                    ],
                    'projects' => [
                        'count' => $course->project_count,
                        'percent' => $course->project_count * $course->project_percent
                    ],
                    'lab_work' => [
                        'count' => $course->lab_count,
                        'percent' => $course->lab_count * $course->lab_percent
                    ],
                    'presentation' => [
                        'count' => $course->presentation_count,
                        'percent' => $course->presentation_count * $course->presentation_percent
                    ],
                    'seminars' => [
                        'count' => $course->seminars_count,
                        'percent' => $course->seminars_count * $course->seminars_percent
                    ],
                    'quizzes' => [
                        'count' => $course->quiz_count,
                        'percent' => $course->quiz_count * $course->quiz_percent
                    ],
                    'midterms' => [
                        'count' => $course->midterm_count,
                        'percent' => $course->midterm_count * $course->midterm_percent
                    ],
                    'final_exam' => [
                        'count' => $course->final_count,
                        'percent' => $course->final_count * $course->final_percent
                    ],
                    'other' => [
                        'count' => $course->other_count,
                        'percent' => $course->other_count * $course->other_percent
                    ],
                    'assessment1' => [
                        'count' => $course->assessment1_count,
                        'percent' => $course->assessment1_count * $course->assessment1_percent
                    ],
                    'assessment2' => [
                        'count' => $course->assessment2_count,
                        'percent' => $course->assessment2_count * $course->assessment2_percent
                    ],
                    'assessment3' => [
                        'count' => $course->assessment3_count,
                        'percent' => $course->assessment3_count * $course->assessment3_percent
                    ],
                    'assessment4' => [
                        'count' => $course->assessment4_count,
                        'percent' => $course->assessment4_count * $course->assessment4_percent
                    ],
                    'assessment5' => [
                        'count' => $course->assessment5_count,
                        'percent' => $course->assessment5_count * $course->assessment5_percent
                    ],
                    'assessment6' => [
                        'count' => $course->assessment6_count,
                        'percent' => $course->assessment6_count * $course->assessment6_percent
                    ]
 
                ];
            @endphp
            
            <tr>
                <th colspan="7">{{  Str::ucfirst( trans('course_descriptions.type_of_evaluation') ) }}</th>
                <th>{{  Str::ucfirst( trans('course_descriptions.quantity') ) }}</th>
                <th colspan="2">{{  Str::ucfirst( trans('course_descriptions.percentage') ) }}</th>
            </tr>

            @php $totalPercent = 0; @endphp

            @foreach($components as $componentName => $component)
                @if($component['count'] == 0) 
                    @continue
                @endif
                <tr>
                    <td colspan="7">{{  Str::ucfirst( trans('course_descriptions.' . $componentName) ) }} </td>
                    <td align="center">{{ $component['count'] }}</td>
                    <td colspan="2" align="center">{{ $component['percent'] }}</td>
                </tr>
                @php $totalPercent += $component['percent']; @endphp
            @endforeach

            <tr>
                <th colspan="7">Total</th>
                <th colspan="1"></th>
                <th colspan="2">{{ $totalPercent }}</th>
            </tr>



        </tbody>
    </table>
    @endforeach
</div>

</body>
    