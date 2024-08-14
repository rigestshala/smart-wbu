{{-- @php
    // ['semester' => $lastSemester] = $lastSemesterData;
    // $lastSemester = $lastSemesterData['semester'];
    // $transferSemester = $lastSemesterData['transferSemester'];

    extract( \App\Services\Beder\AverageCalculator::getTotals( $lastSemester, $transferSemester) );

@endphp --}}

{{-- @dd($page->semesters); --}}

@php
    $total_ects             = $page->semesters['normal']['general_total']['single']["attempted_ects"];
    $total_ects_comp        = $page->semesters['normal']['general_total']['single']["completed_ects"];
    $total_credit           = $page->semesters['normal']['general_total']['single']["attempted_credit"];
    $total_credit_comp      = $page->semesters['normal']['general_total']['single']["completed_credit"];
    $total_overten_average  = $page->semesters['normal']['general_total']['single']["average_completed_overten"];
    $total_overfour_average = $page->semesters['normal']['general_total']['single']["average_completed_overfour"];

    $transfer_ects              = $page->semesters['transfers']['total']['cummulative']["attempted_ects"];
    $transfer_ects_comp         = $page->semesters['transfers']['total']['cummulative']["completed_ects"];
    $transfer_credit            = $page->semesters['transfers']['total']['cummulative']["attempted_credit"];
    $transfer_credit_comp       = $page->semesters['transfers']['total']['cummulative']["completed_credit"];
    $transfer_overten_average   = $page->semesters['transfers']['total']['cummulative']["average_completed_overten"];
    $transfer_overfour_average  = $page->semesters['transfers']['total']['cummulative']["average_completed_overfour"];

    $overall_ects               = $page->semesters['normal']['general_total']['cummulative']["attempted_ects"];
    $overall_ects_comp          = $page->semesters['normal']['general_total']['cummulative']["completed_ects"];
    $overall_credit             = $page->semesters['normal']['general_total']['cummulative']["attempted_credit"];
    $overall_credit_comp        = $page->semesters['normal']['general_total']['cummulative']["completed_credit"];
    $overall_overten_average    = $page->semesters['normal']['general_total']['cummulative']["average_completed_overten"];
    $overall_overfour_average   = $page->semesters['normal']['general_total']['cummulative']["average_completed_overfour"];
@endphp

<table style="width:120mm;margin-left:auto;margin-right:auto;font-size:8pt;margin-top:10mm;" cellspacing="0" cellpadding="0" class="semtot">
    <tr>
        <th align="left" style="width:30mm" class="tborderb">{{ trans('transcripts/current.totals.transcript_totals') }}</th>

        {{-- <th style="width:15mm" class="tborderb">ECTS Att.</th> --}}
        <th style="width:15mm" class="tborderb">{{ trans('transcripts/current.totals.ects') }}</th>
        {{-- <th style="width:15mm" class="tborderb">Crd. Att.</th> --}}
        <th style="width:15mm" class="tborderb">{{ trans('transcripts/current.totals.credits') }}</th>
        <th style="width:15mm" class="tborderb">{{ trans('transcripts/current.totals.cgpa') }}</th>
        <th style="width:15mm" class="tborderb">{{ trans('transcripts/current.totals.grade') }}</th>
    </tr>

    <tr>
        <td align="left" style="width:30mm">{{ trans('transcripts/current.totals.institution') }}</td>

        {{-- <td align="center" style="width:15mm">{{ $total_ects }}</td> --}}
        <td align="center" style="width:15mm">{{ number_format($total_ects_comp, 2) }}</td>
        {{-- <td align="center" style="width:15mm">{{ $total_credit }}</td> --}}
        <td align="center" style="width:15mm">{{ number_format($total_credit_comp, 2) }}</td>
        <td align="center" style="width:15mm">{{ number_format($total_overfour_average, 2) }}</td>
        <td align="center" style="width:15mm">{{ number_format($total_overten_average, 2) }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm">{{ trans('transcripts/current.totals.transfer') }}</td>

        {{-- <td align="center" style="widtd:15mm">{{ $transfer_ects }}</td> --}}
        <td align="center" style="widtd:15mm">{{ number_format($transfer_ects_comp, 2) }}</td>
        {{-- <td align="center" style="widtd:15mm">{{ $transfer_credit }}</td> --}}
        <td align="center" style="widtd:15mm">{{ number_format($transfer_credit_comp, 2) }}</td>
        <td align="center" style="widtd:15mm">{{ number_format($transfer_overfour_average, 2) }}</td>
        <td align="center" style="widtd:15mm">{{ number_format($transfer_overten_average, 2) }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm" class="tbordera">{{ trans('transcripts/current.totals.overall') }}</td>

        {{-- <td align="center" style="width:15mm" class="tbordera">{{ $overall_ects }}</td> --}}
        <td align="center" style="width:15mm" class="tbordera">{{ number_format($overall_ects_comp, 2) }}</td>
        {{-- <td align="center" style="width:15mm" class="tbordera">{{ number_format($overall_credit, 2) }}</td> --}}
        <td align="center" style="width:15mm" class="tbordera">{{ number_format($overall_credit_comp, 2) }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ number_format($overall_overfour_average, 2) }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ number_format($overall_overten_average, 2) }}</td>
    </tr>
</table>
