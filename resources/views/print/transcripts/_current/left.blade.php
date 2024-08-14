
<div class="info">
  <table border="0" cellspacing="0" cellpadding="0" width="100%" style="padding-top: 1mm; font-size:8.5pt;color:#231f20;" >
      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.full_name') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student->fullName }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.student_id') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student->number }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.matriculation_no') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['matricullation_no'] }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.birthdate') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ date('d.m.Y', strtotime($student['birthdate'])) }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.registration_date') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ date('d.m.Y', strtotime($student['registration_date'])) }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.study_level') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">
              @if(app()->getLocale() == 'sq')
                  {{ $student['program_type_id']==1?'Cikli i Parë':'Cikli i Dytë' }}
              @else
                  {{ $student['program_type_id']==1?'First Cycle':'Second Cycle' }}
              @endif
          </td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.program') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ app()->getLocale() == 'sq' ? $student->studyProgram->name : $student->studyProgram->name_en }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.department') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ app()->getLocale() == 'sq' ? $student->studyProgram->department->department_name : $student->studyProgram->department->department_name_en }}</td>
      </tr>

      
      @if ($student->studyProgram->type === 'bachelor'):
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
     

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.status') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">
              @if(app()->getLocale() == 'sq')
                  @if($student['status'] == 1)
                      Në vijim
                  @elseif($student['status'] == 2)
                      Çregjistruar
                  @elseif($student['status'] == 4)
                      Diplomuar
                  @endif
              @else
                  @if($student['status'] == 1)
                      Ongoing
                  @elseif($student['status'] == 2)
                      Terminated
                  @elseif($student['status'] == 4)
                      Graduated
                  @endif
              @endif
          </td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:25mm;font-weight:bold;">{{ trans('transcript.generalities.graduation_date') }}</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student->graduation ? $student->graduation->graduation_date->format('d.m.Y') : '-' }}</td>
      </tr>
  </table>
</div>
<div class="qr">
    {!! $qr !!}
</div>
<div class="qrkey">{{ $key }}</div>
<div class="signature">Bismiljana Demaj {{-- $user_fullname --}}</div>
<div class="signature2">{{ trans('transcript.other.head_of_office') }}</div>
