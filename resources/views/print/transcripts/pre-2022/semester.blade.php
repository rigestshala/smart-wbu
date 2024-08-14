<table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:5mm;">
  <tr>
      <td class="sname" align="left">{{ $semester['semester'] }}</td>
  </tr>
  <tr>
      <td style="border:0.1mm solid #999;padding:0mm 2.0mm;">
          <table style="width:126mm;font-size:8pt;" cellspacing="0" cellpadding="0" >
              <tr>
                  <th align="left" style="width:15.12mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.course_code') }}</th>
                  <th align="left" style="width:77.64mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.course_name') }}</th>
                  <th style="width:8.82mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.ects') }}</th>
                  <th style="width:8.82mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.credit') }}</th>
                  @if($has_overten)
                      <th style="width:8.82mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.grade') }}</th>
                      <th style="width:11.82mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.letter_grade') }}</th>
                  @else
                      <th style="width:11.82mm" class="tborder">{{ __('transcripts/pre-reorganisation.sections.grade') }}</th>
                  @endif
                  <th style="width:3.78mm" class="tborder">&nbsp;</th>
              </tr>

              @foreach($semester['grades'] as $d)
                  @if (count($d))
                  {{-- @dd($e) --}}
                      {{-- @foreach($e as $d) --}}
                          <tr>
                              <td>{{ $d['code'] }}</td>
                              <td>{{ $d['name'] }}</td>
                              <td align="center">{{ number_format($d['ects'], 2) }}</td>
                              @if($has_overten)
                                  <td align="center">{{ number_format($d['credit'], 2) }}</td>
                                  <td align="center">
                                      @if($d['grade_over_ten'] == 0)
                                          -
                                      @elseif($d['grade_over_ten'] < 4 && $d['grade_over_ten'] > 0)
                                          4
                                      @else
                                          {{ number_format($d['grade_over_ten'], 0) }}
                                      @endif
                                  </td>
                                  <td align="left" style="padding-left: 3mm">{{ $d['grade_letter'], 2 }}</td>
                                  <td align="right">
                              @else
                                  <td align="center">{{ $d['credit'] }}</td>
                                  <td align="left" style="padding-left: 3.3mm">{{ $d['grade_letter'], 2 }}</td>
                                  <td align="center">
                              @endif

                              @if ($d['repeat'] == 1 && stripos($d['grade_letter'], 'NI') === false)
                                  (R)
                              @else
                                  &nbsp;
                              @endif
                              </td>
                          </tr>
                      {{-- @endforeach --}}
                  @endif
              @endforeach

              <tr>
                  <td colspan="{{ ($has_overten) ? '7' : '6' }}" class="taborder" style="width:126mm;">
                      <table width="100%" cellspacing="0" cellpadding="0" class="semtab">
                          <tr>
                              {{-- @dd($semester) --}}
                              <td class="sta" nowrap="nowrap" style="width:10mm;">Sem:</td>
                              <td class="sta" nowrap="nowrap" style="width:8mm;">ECTS Att.:</td>
                              <td class="stb" nowrap="nowrap" style="width:10mm;">{{ number_format($semester['total']['total_ects'], 2) }}</td>
                              <td class="sta" nowrap="nowrap" style="width:8mm;">ECTS Comp.:</td>
                              <td class="stb" nowrap="nowrap" style="width:12mm;">{{ number_format($semester['total']['total_ects_completed'], 2) }}</td>
                              <td class="sta" nowrap="nowrap" style="width:8mm;">Crd.Att.:</td>
                              <td class="stb" nowrap="nowrap" style="width:10mm;">{{ number_format($semester['total']['total_credit'], 2) }}</td>
                              <td class="sta" nowrap="nowrap" style="width:8mm;">Crd.Comp.:</td>
                              <td class="stb" nowrap="nowrap" style="width:10mm;">{{ number_format($semester['total']['total_credit_completed'], 2) }}</td>
                              <td class="sta" nowrap="nowrap" style="width:8mm;">MES:</td>
                              <td class="stb" nowrap="nowrap" style="width:10mm;">{{ number_format($semester['total']['total_average_ten'], 2) }}</td>
                              <td class="sta" nowrap="nowrap" style="width:8mm;">GPA:</td>
                              <td class="stb" nowrap="nowrap" style="width:8mm;">{{ number_format($semester['total']['total_average'], 2) }}</td>
                          </tr>
                          <tr>
                              <td class="sta" nowrap="nowrap" style="width:10mm;">Cum.:</td>
                              <td class="sta" nowrap="nowrap">ECTS Att.:&nbsp;</td>
                              <td class="stb" nowrap="nowrap">{{ number_format($semester['general_total']['total_ects'], 2) }}</td>
                              <td class="sta" nowrap="nowrap">ECTS Comp.:&nbsp;</td>
                              <td class="stb" nowrap="nowrap">{{ number_format($semester['general_total']['total_ects_completed'], 2) }}</td>
                              <td class="sta" nowrap="nowrap">Crd.Att.:&nbsp;</td>
                              <td class="stb" nowrap="nowrap">{{ number_format($semester['general_total']['total_credit'], 2) }}</td>
                              <td class="sta" nowrap="nowrap">Crd.Comp.:&nbsp;</td>
                              <td class="stb" nowrap="nowrap">{{ number_format($semester['general_total']['total_credit_completed'], 2) }}</td>
                              <td class="sta" nowrap="nowrap">MES Pr.:&nbsp;</td>
                              <td class="stb" nowrap="nowrap">{{ number_format($semester['general_total']['total_average_ten'], 2) }}</td>
                              <td class="sta" nowrap="nowrap">CGPA:&nbsp;</td>
                              <td class="stb" nowrap="nowrap">{{ number_format($semester['general_total']['total_average'], 2) }}</td>
                          </tr>
                      </table>
                  </td>
              </tr>
          </table>
      </td>
  </tr>
</table>