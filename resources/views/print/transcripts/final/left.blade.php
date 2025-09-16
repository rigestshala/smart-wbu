
<div class="leftmain">
    <div class="info">
    <table border="0" cellspacing="0" cellpadding="0" width="100%" style="padding-top: 1mm; font-size:8.5pt;color:#231f20;" >
        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.full_name') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ $student->full_name }}</td>
        </tr>

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.student_id') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ $student->number }}</td>
        </tr>

        @if ($student->study_program_id != 45) {{-- Not Psiko Pedagogical Formation --}}
        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.matriculation_no') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ $student->matriculation_number }}</td>
        </tr>
        @endif

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.birthdate') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ $student->birthdate->format('d.m.Y') }}</td>
        </tr>

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.registration_date') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ $student->reg_date->format('d.m.Y') }}</td>
        </tr>

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.study_level') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">
                @if (app()->getLocale() == 'sq')
                    @if ($student->study_program_id != 45) {{-- Not Psiko Pedagogical Formation --}}
                        {{ $student->studyProgram->type === 'bachelor' ? 'Cikli i Parë' : 'Cikli i Dytë' }}
                    @else
                        {{ 'Formim i vazhduar' }}
                    @endif
                @else
                    @if ($student->study_program_id != 45) {{-- Not Psiko Pedagogical Formation --}}
                        {{ $student->studyProgram->type === 'bachelor' ? 'First Cycle' : 'Second Cycle' }}
                    @else
                        {{ 'Continuing formation' }}
                    @endif
                @endif
            </td>
        </tr>

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.program') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ app()->getLocale() == 'sq' ? $student->studyProgram->name : $student->studyProgram->name_en }}</td>
        </tr>

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.department') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ app()->getLocale() == 'sq' ? $student->studyProgram->department->name : $student->studyProgram->department->name_en }}</td>
        </tr>

        {{--
        @if ($student['program_type_id']==1):
        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">Minor</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">-</td>
        </tr>

        @else

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">Concentration</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">-</td>
        </tr>

        @endif
        --}}

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.status') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ ucFirst($student->translated_status) }}</td>
        </tr>

        <tr>
            <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcripts/current.generalities.graduation_date') }}</td>
            <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
            <td style="padding-left:0.9mm;">{{ $student->graduation ? $student->graduation->graduation_date->format('d.m.Y') : '-' }}</td>
        </tr>
    </table>
    </div>
   
    
    @if ($control_number === 'unofficial')
        <div class="qr">
            UNOFFICIAL
        </div>
        {{-- <div class="qrkey">{{ $key }}</div> --}}
        <div class="signature">UNOFFICIAL</div>
    @else
        <div class="qr">
            {!! $qr !!}
        </div>
        <div class="qrkey">{{ $key }}</div>

        <div class="signature">Bismiljana Demaj {{-- $user_fullname --}}</div>
        <div class="signature2">{{ trans('transcripts/current.other.head_of_office') }}</div>
    @endif
</div>
