<div style="padding-bottom:5mm; background: {{ ['white', 'yellow', 'green', 'red'][0 ?? random_int(0, 2)] }};">
    
    <table width="100%" cellspacing="0" cellpadding="0">
    <tr>
        <td align="left" style="padding: 2mm 0; font-weight:bold; font-size:10pt" class="tborder">
            Fall 2021-2022
            {{-- $semester['semester'] --}}
        </td>
    </tr>
    <tr>
        <td style="font-size:12pt">
            <table style="font-size:10pt; width:100%;" cellspacing="0" cellpadding="0" >
                <tr>
                    <th align="center" style="width:19.4mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.course_code') }}</th>
                    <th align="left" style="width:77.64mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.course_name') }}</th>
                    <th align="center" style="width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.status') }}</th>
                    <th align="center" style="width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.credit') }}</th>
                    <th align="center" style="width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.ects') }}</th>
                    <th align="center" style="width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.grade') }}</th>
                    <th align="center" style="width:15mm; padding: 1mm 0; vertical-align: bottom; line-height: 10pt;" class="tborder">{{ __('transcripts/pre-reorganisation.sections.letter_grade') }}</th>
                </tr>

                @foreach($semester['grades'] as $grade)
                        <tr>
                            <td @if($loop->last) class="tborder" @endif style="line-height: 10pt; padding-left: 3mm; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->course?->code }}</td>
                            <td @if($loop->last) class="tborder" @endif style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->course?->name }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ $grade->repeat == 1 ? 'R' : '' }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ number_format($grade->course->ects, 2) }}</td>
                            <td @if($loop->last) class="tborder" @endif align="center" style="line-height: 10pt; @if($loop->last) padding-bottom: 1mm; @endif">{{ number_format($grade->course->credit, 2) }}</td>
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
                    <td colspan="7" class="taborder tborder" style="padding: 0mm 2mm; font-size: 9pt; height: 12mm;">
                        <table width="100%" cellspacing="0" cellpadding="0" class="semtab">
                            <tr>
                                <td class="sta" nowrap="nowrap" style="width:15mm; font-weight: bold;">Sem:</td>
                                <td class="sta" nowrap="nowrap" style="text-align: left; width:10mm;">Cr. Att.:</td>
                                <td class="stb" nowrap="nowrap" style="width:12mm;">{{ number_format($semester['total']['single']['attempted_credit'], 2) }}</td>
                                <td class="sta" nowrap="nowrap" style="text-align: left; width:10mm;">Cr. Comp.:</td>
                                <td class="stb" nowrap="nowrap" style="width:12mm;">{{ number_format($semester['total']['single']['completed_credit'], 2) }}</td>
                                <td class="sta" nowrap="nowrap" style="text-align: left; width:10mm;">ECTS Att.:</td>
                                <td class="stb" nowrap="nowrap" style="width:12mm;">{{ number_format($semester['total']['single']['attempted_ects'], 2) }}</td>
                                <td class="sta" nowrap="nowrap" style="text-align: left; width:10mm;">ECTS Comp.:</td>
                                <td class="stb" nowrap="nowrap" style="width:12mm;">{{ number_format($semester['total']['single']['completed_ects'], 2) }}</td>
                                <td class="sta" nowrap="nowrap" style="text-align: left; width:10mm;">MES:</td>
                                <td class="stb" nowrap="nowrap" style="width:12mm;">{{ number_format($semester['total']['single']['average_completed_overten'], 2) }}</td>
                                <td class="sta" nowrap="nowrap" style="text-align: left; width:10mm;">GPA:</td>
                                <td class="stb" nowrap="nowrap" style="width: 12mm; text-align: left; width:10mm;">{{ number_format($semester['total']['single']['average_completed_overfour'], 2) }}</td>
                            </tr>
                            <tr>
                                <td class="sta" nowrap="nowrap" style="width:15mm; font-weight: bold;">Cum.:</td>
                                <td class="sta" nowrap="nowrap">Cr. Att.:&nbsp;</td>
                                <td class="stb" nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['attempted_credit'], 2) }} </td>
                                <td class="sta" nowrap="nowrap">Cr. Comp.:&nbsp;</td>
                                <td class="stb" nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['completed_credit'], 2) }} </td>
                                <td class="sta" nowrap="nowrap">ECTS Att.:&nbsp;</td>
                                <td class="stb" nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['attempted_ects'], 2) }} </td>
                                <td class="sta" nowrap="nowrap">ECTS Comp.:&nbsp;</td>
                                <td class="stb" nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['completed_ects'], 2) }} </td>
                                <td class="sta" nowrap="nowrap">MES Pr.:&nbsp;</td>
                                <td class="stb" nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['average_completed_overten'], 2) }} </td>
                                <td class="sta" nowrap="nowrap">CGPA:&nbsp;</td>
                                <td class="stb" nowrap="nowrap" style="font-weight: bold;">{{ number_format($semester['total']['cummulative']['average_completed_overfour'], 2) }} </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    </table>

</div>