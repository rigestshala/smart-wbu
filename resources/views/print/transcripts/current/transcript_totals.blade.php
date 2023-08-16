@php
    // ['semester' => $lastSemester] = $lastSemesterData;
    // $lastSemester = $lastSemesterData['semester'];
    // $transferSemester = $lastSemesterData['transferSemester'];

    extract( \App\Services\Beder\AverageCalculator::getTotals( $lastSemester, $transferSemester) );

@endphp

<table style="width:120mm;margin-left:auto;margin-right:auto;font-size:8pt;margin-top:10mm;" cellspacing="0" cellpadding="0" class="semtot">
    <tr>
        <th align="left" style="width:30mm" class="tborderb">{{ trans('transcript.totals.transcript_totals') }}</th>

        {{-- <th style="width:15mm" class="tborderb">ECTS Att.</th> --}}
        <th style="width:15mm" class="tborderb">{{ trans('transcript.totals.ects') }}</th>
        {{-- <th style="width:15mm" class="tborderb">Crd. Att.</th> --}}
        <th style="width:15mm" class="tborderb">{{ trans('transcript.totals.credits') }}</th>
        <th style="width:15mm" class="tborderb">{{ trans('transcript.totals.cgpa') }}</th>
        <th style="width:15mm" class="tborderb">{{ trans('transcript.totals.grade') }}</th>
    </tr>

    <tr>
        <td align="left" style="width:30mm">{{ trans('transcript.totals.institution') }}</td>

        {{-- <td align="center" style="width:15mm">{{ $total_ects }}</td> --}}
        <td align="center" style="width:15mm">{{ $total_ects_comp }}</td>
        {{-- <td align="center" style="width:15mm">{{ $total_credit }}</td> --}}
        <td align="center" style="width:15mm">{{ $total_credit_comp }}</td>
        <td align="center" style="width:15mm">{{ $total_overfour_average }}</td>
        <td align="center" style="width:15mm">{{ $total_overten_average }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm">{{ trans('transcript.totals.transfer') }}</td>

        {{-- <td align="center" style="widtd:15mm">{{ $transfer_ects }}</td> --}}
        <td align="center" style="widtd:15mm">{{ $transfer_ects_comp }}</td>
        {{-- <td align="center" style="widtd:15mm">{{ $transfer_credit }}</td> --}}
        <td align="center" style="widtd:15mm">{{ $transfer_credit_comp }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_overfour_average }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_overten_average }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm" class="tbordera">{{ trans('transcript.totals.overall') }}</td>

        {{-- <td align="center" style="width:15mm" class="tbordera">{{ $overall_ects }}</td> --}}
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_ects_comp }}</td>
        {{-- <td align="center" style="width:15mm" class="tbordera">{{ $overall_credit }}</td> --}}
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_credit_comp }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_overfour_average }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_overten_average }}</td>
    </tr>
</table>
