@php
    $height = $semester['height'];
    // dd($semester);
    $semesterName = $semester['semester'];
    $semesterId = $semester['semesterId'];
    $grades = $semester['grades'];
    $totals = $semester['total'];
@endphp
@if(collect($grades)->count() > 0)
    <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:5mm;">
        <tr>
            <td class="sname" align="left">{{ $semesterName }}</td>
        </tr>
        <tr>
            <td style="border:0.1mm solid #999;padding:0mm 2.0mm;">
            <table style="width:126mm;font-size:8pt;" cellspacing="0" cellpadding="0" >
                <tr>
                <th align="left" style="width:15.12mm" class="tborder">{{ trans('transcripts/current.sections.course_code') }}</th>
                <th align="left" style="width:77.64mm" class="tborder">{{ trans('transcripts/current.sections.course_name') }}</th>
                <th style="width:8.82mm" class="tborder">{{ trans('transcripts/current.sections.ects') }}</th>
                <th style="width:8.82mm" class="tborder">{{ trans('transcripts/current.sections.credit') }}</th>
                <th align="center" style="width:11.82mm" class="tborder">{{ trans('transcripts/current.sections.grade') }}</th>
                <th style="width:11.82mm" class="tborder">{{ trans('transcripts/current.sections.letter_grade') }}</th>
                <th style="width:3.78mm" class="tborder">&nbsp;</th>
                </tr>

                @foreach($grades->sortBy('exam_session_id') as $d)
                {{-- @foreach($e as $d) --}}

                {{-- @dd(get_class($d) == \App\Models\StudentTransferCourse::class) --}}
                {{-- @dd($d->code) --}}
                {{-- @php
                    $d['course'] = (object) $d['course'];
                    $d = (object) $d;
                @endphp --}}

                @if($d->course === null)
                    @dd($grades)
                @endif

                <tr>
                    <td>{{ $d->course->code }}</td>
                    <td>{{ app()->getLocale() == 'sq' ? $d->course->name : $d->course->name_en }}</td>
                    <td align="center">{{ number_format($d->course->ects, 2) }}</td>
                    <td align="center">{{ number_format($d->course->credit, 2) }}</td>
                    <td align="center">{!! $d->evaluation['overten'] ?? '&ndash;' !!}</td>
                    <td align="left" style="padding-left:3.3mm; font-family: hcondensed;">
                        {{-- {!! str_pad($d->evaluation['letter'] ,3, ' ') !!} --}}
                        {!!  $d->evaluation['letter'] !!}

                        {{-- @if (get_class($d) == \App\Models\StudentTransferCourse::class || get_class($d) === 'stdClass')
                            (T)
                        @else
                            &nbsp;
                        @endif --}}
                    </td>
                    <td align="center">
                        {{-- @if($d->repeat==1 && stripos($d->evaluation['letter'], 'NI')===false)
                            (R)
                        @else
                            &nbsp;
                        @endif --}}
                    </td>
                </tr>
                {{-- @endforeach --}}
                @endforeach

                @if($semester['semesterId'] != 'conditional' or true)
                <tr>
                <td colspan="7" class="taborder" style="width:126mm;">
                    {{-- @dd($totals) --}}
                    <table width="100%" cellspacing="0" cellpadding="0" class="semtab">
                    {{-- <tr>
                        <td rowspan="2" style="width:15.12mm" class="sta" nowrap="nowrap">Overall:</td>
                        <td style="width:77.64mm" class="sta" nowrap="nowrap"></td>
                        <td class="sta" style="width:8.82mm" nowrap="nowrap">ECTS</td>
                        <td class="sta" style="width:8.82mm" nowrap="nowrap">Credits</td>
                        <td class="sta" style="width:11.82mm" nowrap="nowrap">MES Pr.</td>
                        <td class="sta" style="width:15.60mm" colspan="2" nowrap="nowrap">GPA</td>
                    </tr> --}}
                    {{-- <tr>
                        <td style="width:15.12mm" class="stb" nowrap="nowrap">{{ trans('transcripts/current.sections.overall') }}:</td>
                        <td style="width:77.64mm" class="sta" nowrap="nowrap"></td>
                        <td class="stb" style="width:8.82mm" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['completed_ects'],2) }}</td>
                        <td class="stb" style="width:8.82mm" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['completed_credit'],2) }}</td>
                        <td class="stb" align="center" style="width:11.82mm" nowrap="nowrap">{{ number_format($totals['single']['average_completed_overten'],2) }}</td>
                        <td class="stb"  style="width:15.60mm" colspan="2" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['average_completed_overfour'],2) }} (GPA)</td>
                    </tr> --}}
                    <tr>
                        <td style="width:15.12mm" class="stb" nowrap="nowrap">{{ trans('transcripts/current.sections.overall') }}:</td>
                        <td style="width:77.64mm" class="sta" nowrap="nowrap"></td>
                        <td class="stb" style="width:8.82mm" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['completed_ects'],2) }}</td>
                        <td class="stb" style="width:8.82mm" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['completed_credit'],2) }}</td>
                        <td class="stb" align="center" style="width:11.82mm" nowrap="nowrap">{{ number_format($totals['single']['average_attempted_overten'],2) }}</td>
                        <td class="stb"  style="width:15.60mm" colspan="2" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['average_attempted_overfour'],2) }} (GPA)</td>
                    </tr>
                    </table>
                </td>
                </tr>
                @endif
            </table>
            </td>
        </tr>
    </table>

    <!--semester record end -->
@endif
