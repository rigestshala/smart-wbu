@foreach($semesters as $semesterData)
  @php
    // ['semester' => $semester] = $semesterData;
    $height = $semesterData['height'];
    $semester = $semesterData['semester'];
    $semesterId = $semesterData['semesterId'];
    $grades = $semesterData['grades'];
    $totals = $semesterData['totals'];
  @endphp

  @if(count($grades) == 0)
    @continue
  @endif

  <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:5mm;">
    <tr>
      <td class="sname" align="left">{{ $semester->semester_name }}</td>
    </tr>
    <tr>
      <td style="border:0.1mm solid #999;padding:0mm 2.0mm;">
        <table style="width:126mm;font-size:8pt;" cellspacing="0" cellpadding="0" >
          <tr>
            <th align="left" style="width:15.12mm" class="tborder">{{ trans('transcript.sections.course_code') }}</th>
            <th align="left" style="width:77.64mm" class="tborder">{{ trans('transcript.sections.course_name') }}</th>
            <th style="width:8.82mm" class="tborder">{{ trans('transcript.sections.ects') }}</th>
            <th style="width:8.82mm" class="tborder">{{ trans('transcript.sections.credit') }}</th>
            <th align="center" style="width:11.82mm" class="tborder">{{ trans('transcript.sections.grade') }}</th>
            <th style="width:11.82mm" class="tborder">{{ trans('transcript.sections.letter_grade') }}</th>
            <th style="width:3.78mm" class="tborder">&nbsp;</th>
          </tr>

          @foreach($grades as $d)
          @if (true) {{-- count($d)) --}}
          {{-- @foreach($e as $d) --}}

          <tr>
            <td>{{ $d->course->code }}</td>
            <td>{{ app()->getLocale() == 'sq' ? $d->course->name : $d->course->name_en }}</td>
            <td align="center">{{ number_format($d->course->ects,2) }}</td>
            <td align="center">{{ $d->course->credit }}</td>
            <td align="center">{{ $d->evaluation['overten'] }}</td>
            <td align="left" style="padding-left:3.3mm">{{ str_pad($d->evaluation['letter'] ,3, ' ') }}</td>
            <td align="center">
              @if($d->repeat==1 && stripos($d->evaluation['letter'], 'NI')===false)
              (R)
              @else
              &nbsp;
              @endif
            </td>
          </tr>
          {{-- @endforeach --}}
          @endif
          @endforeach

          @if($semester->key != 'conditional' or true)
          <tr>
            <td colspan="7" class="taborder" style="width:126mm;">

              <table width="100%" cellspacing="0" cellpadding="0" class="semtab">
                {{-- <tr>
                  <td rowspan="2" style="width:15.12mm" class="sta" nowrap="nowrap">Overall:</td>
                  <td style="width:77.64mm" class="sta" nowrap="nowrap"></td>
                  <td class="sta" style="width:8.82mm" nowrap="nowrap">ECTS</td>
                  <td class="sta" style="width:8.82mm" nowrap="nowrap">Credits</td>
                  <td class="sta" style="width:11.82mm" nowrap="nowrap">MES Pr.</td>
                  <td class="sta" style="width:15.60mm" colspan="2" nowrap="nowrap">GPA</td>
                </tr> --}}
                <tr>
                  <td style="width:15.12mm" class="stb" nowrap="nowrap">{{ trans('transcript.sections.overall') }}:</td>
                  <td style="width:77.64mm" class="sta" nowrap="nowrap"></td>
                  <td class="stb" style="width:8.82mm" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['completed_ects'],2) }}</td>
                  <td class="stb" style="width:8.82mm" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['completed_credit'],2) }}</td>
                  <td class="stb" align="center" style="width:11.82mm" nowrap="nowrap">{{ number_format($totals['single']['average_completed_overten'],2) }}</td>
                  <td class="stb"  style="width:15.60mm" colspan="2" nowrap="nowrap">&nbsp;{{ number_format($totals['single']['average_completed_overfour'],2) }} (GPA)</td>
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

@endforeach
