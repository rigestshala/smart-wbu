@foreach($semesters as $semesterData)
  @php
    // ['semester' => $semester] = $semesterData;
    // dd($semesterData);
    $height = $semesterData['height']; 
    $semester = $semesterData['semester']; 
    $semesterId = $semesterData['semesterId']; 
    $grades = $semesterData['grades']; 
    $totals = $semesterData['totals']; 
  @endphp

  <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:5mm;">
    <tr>
      <td class="sname" align="left">{{ $semester->name }}</td>
    </tr>
    <tr>
      <td style="border:0.1mm solid #999;padding:0mm 2.0mm;">
        <table style="width:126mm;font-size:8pt;" cellspacing="0" cellpadding="0" >
          <tr>
            <th align="left" style="width:15.12mm" class="tborder">@lang('transcript.course')</th>
            <th align="left" style="width:77.64mm" class="tborder">Title</th>
            <th style="width:8.82mm" class="tborder">ECTS</th>
            <th style="width:8.82mm" class="tborder">Credit</th>
            <th style="width:11.82mm" class="tborder">Grade</th>
            <th style="width:3.78mm" class="tborder">&nbsp;</th>
          </tr>

          @foreach($grades as $d)
          {{-- @if (count($e)) --}}
          {{-- @foreach($e as $d) --}}

          <tr>
            <td>{{ $d->course->course_code }}</td>
            <td>{{ $d->course->course_name }}</td>
            <td align="center">{{ number_format($d->course->ects,2) }}</td>
            <td align="center">{{ $d->course->credit }}</td>
            <td align="left" style="padding-left:3.3mm">{{ str_pad($d->evaluation['letter'] ,3, ' ') }}</td>
            <td align="center">
              @if($d->repeat==1 && stripos($d->evaluation['letter'], 'NI')===false)
              (R)
              @else
              &nbsp;
              @endif
            </td>
          </tr>
          {{-- @endforeach
          @endif --}}
          @endforeach

          <tr>
            <td colspan="6" class="taborder" style="width:126mm;">
              <table width="100%" cellspacing="0" cellpadding="0" class="semtab">
                <tr>
                  <td class="sta" nowrap="nowrap" style="width:10mm;">Sem:</td>
                  <td class="sta" nowrap="nowrap" style="width:8mm;">ECTS Att.:</td>
                  <td class="stb" nowrap="nowrap" style="width:10mm;">&nbsp;{{ number_format($totals['single']['attempted_ects'],2) }}</td>
                  <td class="sta" nowrap="nowrap" style="width:8mm;">ECTS Comp.:</td>
                  <td class="stb" nowrap="nowrap" style="width:12mm;">&nbsp;{{ number_format($totals['single']['completed_ects'],2) }}</td>
                  <td class="sta" nowrap="nowrap" style="width:8mm;">Crd.Att.:</td>
                  <td class="stb" nowrap="nowrap" style="width:10mm;">&nbsp;{{ number_format($totals['single']['attempted_credit'],2) }}</td>
                  <td class="sta" nowrap="nowrap" style="width:8mm;">Crd.Comp.:</td>
                  <td class="stb" nowrap="nowrap" style="width:10mm;">&nbsp;{{ number_format($totals['single']['completed_credit'],2) }}</td>
                  {{-- <td class="sta" nowrap="nowrap" style="width:8mm;">Al. GPA:</td> --}}
                  <td class="sta" nowrap="nowrap" style="width:8mm;">MES Pr.:</td>
                  <td class="stb" nowrap="nowrap" style="width:10mm;">&nbsp;{{ number_format($totals['single']['average_completed_overten'],2) }}</td>
                  <td class="sta" nowrap="nowrap" style="width:8mm;">GPA:</td>
                  <td class="stb" nowrap="nowrap" style="width:8mm;">&nbsp;{{ number_format($totals['single']['average_completed_overfour'],2) }}</td>
                </tr>

                <tr>
                  <td class="sta" nowrap="nowrap" style="width:10mm;">Cum.:</td>

                  <td class="sta" nowrap="nowrap">ECTS Att.:</td>
                  <td class="stb" nowrap="nowrap">&nbsp;{{ number_format($totals['cummulative']['attempted_ects'],2) }}</td>
                  <td class="sta" nowrap="nowrap">ECTS Comp.:</td>
                  <td class="stb" nowrap="nowrap">&nbsp;{{ number_format($totals['cummulative']['completed_ects'],2) }}</td>
                  <td class="sta" nowrap="nowrap">Crd.Att.:</td>
                  <td class="stb" nowrap="nowrap">&nbsp;{{ number_format($totals['cummulative']['attempted_credit'],2) }}</td>
                  <td class="sta" nowrap="nowrap">Crd.Comp.:</td>
                  <td class="stb" nowrap="nowrap">&nbsp;{{ number_format($totals['cummulative']['completed_credit'],2) }}</td>
                  {{-- <td class="sta" nowrap="nowrap">Al. CGPA:</td> --}}
                  <td class="sta" nowrap="nowrap">MES Pr.:</td>
                  <td class="stb" nowrap="nowrap">&nbsp;{{ number_format($totals['cummulative']['average_completed_overten'],2) }}</td>
                  <td class="sta" nowrap="nowrap">CGPA:</td>
                  <td class="stb" nowrap="nowrap">&nbsp;{{ number_format($totals['cummulative']['average_completed_overfour'],2) }}</td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <!--semester record end -->

@endforeach
