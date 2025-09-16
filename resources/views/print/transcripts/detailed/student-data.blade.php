<div style="padding-top: 3.7mm; padding-left: 1mm; height: 37mm;">
    <div class="info">
        <table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt; color:#231f20;" >
            <tr>
                <td style="width:40%;">
                    <table>
                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ trans('transcripts/pre-reorganisation.generalities.first_name') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->first_name }}</td>
                        </tr>

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ trans('transcripts/pre-reorganisation.generalities.last_name') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->last_name }}</td>
                        </tr>

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.birthdate') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->birthdate->format('d.m.Y') }}</td>
                        </tr>


                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.registration_date') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->reg_date->format('d.m.Y') }}</td>
                        </tr>

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{  trans('transcripts/pre-reorganisation.generalities.student_id') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->number }}</td>
                        </tr>

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.matriculation_no') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->matriculation_number }}</td>
                        </tr>

                    </table>
                </td>

                <td style="width:60%;">
                    <table>
                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.cycle_of_study') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">
                                @if (app()->getLocale() == 'sq')
                                    {{ $student->studyProgram->type === 'bachelor' ? 'Cikli i Parë' : 'Cikli i Dytë' }}
                                @else
                                    {{ $student->studyProgram->type === 'bachelor' ? 'First Cycle' : 'Second Cycle' }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.faculty') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->studyProgram->department->faculty->name }}</td>
                        </tr>


                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.department') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->studyProgram->department->translated_name }}</td>
                        </tr>

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.program') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->studyProgram->name }}</td>
                        </tr>

{{-- 
                        @if ($student->studyProgram->type === 'bachelor')
                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">Minor</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">-</td>
                        </tr>
                        @else
                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">
                                {{ app()->getLocale() == 'sq' ? 'Drejtimi' : 'Concentration' }}
                            </td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">-</td>
                        </tr>
                        @endif
--}}

                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.graduation_date') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ $student->graduation?->graduation_date->format('d.m.Y') ?? '-'}}</td>
                        </tr>
                        <tr>
                            <td align="left" valign="top" style="width:30mm;font-weight:bold;">{{ __('transcripts/pre-reorganisation.generalities.status') }}</td>
                            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
                            <td style="padding-left:0.9mm;">{{ ucFirst($student->translated_status) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
    <!-- <div class="qr">{{ $qr }}</div>
    <div class="qrkey">{{ $key }}</div>
    <div class="signature">Bismiljana Demaj</div>
    <div class="signature2">Përgjegjësi i Zyrës së Sekretarisë Mësimore</div> -->
</div>