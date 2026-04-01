<div style="padding-bottom:5mm; background: {{ ['white', 'yellow', 'green', 'red'][0 ?? random_int(0, 2)] }}; font-family:hcondensed;">
    
    <!-- <div style="height: 6.52778mm; background-color: #afa;"></div> -->

    <table width="100%" cellspacing="0" cellpadding="0">
        @if(true)
    <tr>
        <td align="left" style="padding: 2mm 0; font-weight:bold; font-size:10pt" class="tborder">
            <!-- Fall 2021-2022 -->
            {{ $semester['semester'] }}
        </td>
    </tr>
    @endif
    <tr>
        <td style="font-size:12pt">
            <table style="font-size:10pt; width:100%;" cellspacing="0" cellpadding="0" >
                <tr>
                    <th align="center" style="height: 15mm; _background-color: brown; width:19.4mm; padding: 1mm 1mm; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.course_code') }}</th>
                    <th align="left" style="height: 15mm; _background-color: brown; width:77.64mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.course_name') }}</th>
                    <th align="center" style="height: 15mm; _background-color: brown; width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.status') }}</th>
                    <th align="center" style="height: 15mm; _background-color: brown; width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.credit') }}</th>
                    <th align="center" style="height: 15mm; _background-color: brown; width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.ects') }}</th>
                    <th align="center" style="height: 15mm; _background-color: brown; width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.grade') }} @if(App::isLocale('sq'))<br/> <span style="font-size: 6pt;">(sipas sistemit shqiptar)</span>@endif</th>
                    <th align="center" style="height: 15mm; _background-color: brown; width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/detailed.sections.letter_grade') }}</th>
                </tr>

                @foreach($semester['grades'] as $grade)
                        <tr>
                            <td @if($loop->last) class="tborder" @endif style="line-height: 10pt; padding-left: 3mm; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->course?->code }}</td>
                            <td @if($loop->last) class="tborder" @endif style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ \App::getLocale() === 'sq' ? $grade->course?->name : $grade->course?->name_en }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->repeat == 1 ? 'R' : '' }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->course->credit + 0 }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->course->ects + 0 }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">
                                @if($grade->evaluation['overten'] == 0)
                                    -
                                @else
                                    {!! $grade->evaluation['overten'] ?? '&ndash;' !!}
                                @endif
                            </td>
                            <td @if($loop->last) class="tborder" @endif style="padding-left: 7mm; padding-right: 3mm; @if($loop->last) padding-bottom: 1mm; @endif">
                                {{ $grade->evaluation['letter'] }}
                            </td>
                        </tr>
                @endforeach

                <tr>
                    <td colspan="7" class="tborder" style="padding: 0mm 1mm; height: 12mm;">
                        <table width="100%" cellspacing="0" cellpadding="0" style="font-size: 9pt;">
                            <tr>
                                <td nowrap="nowrap" style="width:12mm; font-weight: bold;">{{ __('transcripts/detailed.semester.single.label') }}:</td>
                                <td nowrap="nowrap" style="text-align: left; width:10mm;">{{ __('transcripts/detailed.semester.single.attempted_credit') }}:</td>
                                <td nowrap="nowrap" style="font-weight: bold; width:12mm;">{{ $semester['total']['single']['attempted_credit'] + 0 }}</td>
                                <td nowrap="nowrap" style="text-align: left; width:10mm;">{{ __('transcripts/detailed.semester.single.completed_credit') }}:</td>
                                <td nowrap="nowrap" style="font-weight: bold; width:12mm;">{{ $semester['total']['single']['completed_credit'] + 0 }}</td>
                                <td nowrap="nowrap" style="text-align: left; width:10mm;">{{ __('transcripts/detailed.semester.single.attempted_ects') }}:</td>
                                <td nowrap="nowrap" style="font-weight: bold; width:12mm;">{{ $semester['total']['single']['attempted_ects'] + 0 }}</td>
                                <td nowrap="nowrap" style="text-align: left; width:10mm;">{{ __('transcripts/detailed.semester.single.completed_ects') }}:</td>
                                <td nowrap="nowrap" style="font-weight: bold; width:12mm;">{{ $semester['total']['single']['completed_ects'] + 0 }}</td>
                                <td nowrap="nowrap" style="text-align: left; width:10mm;">{{ __('transcripts/detailed.semester.single.average_completed_overten') }}:</td>
                                <td nowrap="nowrap" style="font-weight: bold; width:12mm;">{{ number_format($semester['total']['single']['average_completed_overten'], 2) }}</td>
                                <td nowrap="nowrap" style="text-align: left; width:10mm;">{{ __('transcripts/detailed.semester.single.average_completed_overfour') }}:</td>
                                <td nowrap="nowrap" style="font-weight: bold; width: 12mm; text-align: left; width:10mm;">{{ number_format($semester['total']['single']['average_completed_overfour'], 2) }}</td>
                            </tr>
                            <tr>
                                <td nowrap="nowrap" style="width:12mm; font-weight: bold;">{{ __('transcripts/detailed.semester.cummulative.label') }}:</td>
                                <td nowrap="nowrap">{{ __('transcripts/detailed.semester.cummulative.attempted_credit') }}:&nbsp;</td>
                                <td nowrap="nowrap" style="font-weight: bold;">{{ $semester['total']['cummulative']['attempted_credit'] + 0 }} </td>
                                <td nowrap="nowrap">{{ __('transcripts/detailed.semester.cummulative.completed_credit') }}:&nbsp;</td>
                                <td nowrap="nowrap" style="font-weight: bold;">{{ $semester['total']['cummulative']['completed_credit'] + 0 }} </td>
                                <td nowrap="nowrap">{{ __('transcripts/detailed.semester.cummulative.attempted_ects') }}:&nbsp;</td>
                                <td nowrap="nowrap" style="font-weight: bold;">{{ $semester['total']['cummulative']['attempted_ects'] + 0 }} </td>
                                <td nowrap="nowrap">{{ __('transcripts/detailed.semester.cummulative.completed_ects') }}:&nbsp;</td>
                                <td nowrap="nowrap" style="font-weight: bold;">{{ $semester['total']['cummulative']['completed_ects'] + 0 }} </td>
                                <td nowrap="nowrap">{{ __('transcripts/detailed.semester.cummulative.average_completed_overten') }}:&nbsp;</td>
                                <td nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['average_completed_overten'], 2) }} </td>
                                <td nowrap="nowrap">{{ __('transcripts/detailed.semester.cummulative.average_completed_overfour') }}:&nbsp;</td>
                                <td nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['average_completed_overfour'], 2) }} </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    </table>

</div>