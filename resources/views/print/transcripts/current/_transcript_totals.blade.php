@php
    $total_ects         = $page->semesters['normal']['total']['cummulative']["attempted_ects"];
    $total_ects_comp    = $page->semesters['normal']['total']['cummulative']["completed_ects"];
    $total_credit       = $page->semesters['normal']['total']['cummulative']["attempted_credit"];
    $total_credit_comp  = $page->semesters['normal']['total']['cummulative']["completed_credit"];
    $total_average_ten  = $page->semesters['normal']['total']['cummulative']["average_completed_overten"];
    $total_average      = $page->semesters['normal']['total']['cummulative']["average_completed_overfour"];

    $transfer_ects         = $page->semesters['transfers']['total']['cummulative']["attempted_ects"];
    $transfer_ects_comp    = $page->semesters['transfers']['total']['cummulative']["completed_ects"];
    $transfer_credit       = $page->semesters['transfers']['total']['cummulative']["attempted_credit"];
    $transfer_credit_comp  = $page->semesters['transfers']['total']['cummulative']["completed_credit"];
    $transfer_average_ten  = $page->semesters['transfers']['total']['cummulative']["average_completed_overten"];
    $transfer_average      = $page->semesters['transfers']['total']['cummulative']["average_completed_overfour"];

    $overall_ects         = $page->semesters['normal']['general_total']['cummulative']["attempted_ects"];
    $overall_ects_comp    = $page->semesters['normal']['general_total']['cummulative']["completed_ects"];
    $overall_credit       = $page->semesters['normal']['general_total']['cummulative']["attempted_credit"];
    $overall_credit_comp  = $page->semesters['normal']['general_total']['cummulative']["completed_credit"];
    $overall_average_ten  = $page->semesters['normal']['general_total']['cummulative']["average_completed_overten"];
    $overall_average      = $page->semesters['normal']['general_total']['cummulative']["average_completed_overfour"];
@endphp

<table style="width:120mm;margin-left:auto;margin-right:auto;font-size:8pt;margin-top:10mm;" cellspacing="0" cellpadding="0" class="semtot">
    <tr>
        <th align="left" style="width:30mm" class="tborderb">{{ __('transcripts/pre-reorganisation.totals.transcript_totals') }}</th>

        <th style="width:15mm" class="tborderb">ECTS Att.</th>
        <th style="width:15mm" class="tborderb">ECTS Comp.</th>
        <th style="width:15mm" class="tborderb">Crd. Att.</th>
        <th style="width:15mm" class="tborderb">Crd. Comp.</th>
        <th style="width:15mm" class="tborderb">MES Pr.</th>
        <th style="width:15mm" class="tborderb">CGPA</th>
    </tr>

    <tr>
        <td align="left" style="width:30mm">{{ __('transcripts/pre-reorganisation.totals.institution') }}</td>

        <td align="center" style="widtd:15mm">{{ $total_ects}}</td>
        <td align="center" style="widtd:15mm">{{ $total_ects_comp}}</td>
        <td align="center" style="widtd:15mm">{{ $total_credit }}</td>
        <td align="center" style="widtd:15mm">{{ $total_credit_comp }}</td>
        <td align="center" style="widtd:15mm">{{ $total_average_ten}}</td>
        <td align="center" style="widtd:15mm">{{ $total_average}}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm">{{ __('transcripts/pre-reorganisation.totals.transfer') }}</td>

        <td align="center" style="widtd:15mm">{{ $transfer_ects }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_ects_comp }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_credit }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_credit_comp }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_average_ten }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_average }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm" class="tbordera">{{ __('transcripts/pre-reorganisation.totals.overall') }}</td>

        <td align="center" style="widtd:15mm" class="tbordera">{{ $overall_ects }}</td>
        <td align="center" style="widtd:15mm" class="tbordera">{{ $overall_ects_comp }}</td>
        <td align="center" style="widtd:15mm" class="tbordera">{{ $overall_credit }}</td>
        <td align="center" style="widtd:15mm" class="tbordera">{{ $overall_credit_comp }}</td>
        <td align="center" style="widtd:15mm" class="tbordera">{{ $total_average_ten }}</td>
        <td align="center" style="widtd:15mm" class="tbordera">{{ $total_average }}</td>
    </tr>
</table>