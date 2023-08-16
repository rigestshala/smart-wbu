@php
    // ['semester' => $lastSemester] = $lastSemesterData;
    // $lastSemester = $lastSemesterData['semester'];
    // $transferSemester = $lastSemesterData['transferSemester'];

    $lastSemesterTotals = $lastSemester['totals']; 
    $transferSemesterTotals = $transferSemester['totals'];

    $overall_ects = number_format($lastSemesterTotals['cummulative']['attempted_ects'], 2);
    $overall_ects_comp = number_format($lastSemesterTotals['cummulative']['completed_ects'], 2);
    $overall_credit = number_format($lastSemesterTotals['cummulative']['completed_credit'], 2);
    $overall_credit_comp = number_format($lastSemesterTotals['cummulative']['attempted_credit'], 2);
    $overall_overten_average = number_format($lastSemesterTotals['cummulative']['average_completed_overten'], 2);
    $overall_overfour_average = number_format($lastSemesterTotals['cummulative']['average_completed_overfour'], 2);

    $transfer_ects   = number_format($transferSemesterTotals['cummulative']['attempted_ects'], 2);
    $transfer_ects_comp   = number_format($transferSemesterTotals['cummulative']['completed_ects'], 2);
    $transfer_credit = number_format($transferSemesterTotals['cummulative']['attempted_credit'], 2);
    $transfer_credit_comp = number_format($transferSemesterTotals['cummulative']['completed_credit'], 2);
    $transfer_overten_average = number_format(0, 2);
    $transfer_overfour_average = number_format(0, 2);

    $total_ects   = $overall_ects - $transfer_ects;
    $total_ects_comp   = $overall_ects_comp - $transfer_ects_comp;
    $total_credit = $overall_credit - $transfer_credit;
    $total_credit_comp = $overall_credit_comp - $transfer_credit_comp;
    $total_overten_average = $overall_overten_average;
    $total_overfour_average = $overall_overfour_average;
    

@endphp

<table style="width:120mm;margin-left:auto;margin-right:auto;font-size:8pt;margin-top:10mm;" cellspacing="0" cellpadding="0" class="semtot">
    <tr>
        <th align="left" style="width:30mm" class="tborderb">Transcript Totals</th>

        <th style="width:15mm" class="tborderb">ECTS Att.</th>
        <th style="width:15mm" class="tborderb">ECTS Comp.</th>
        <th style="width:15mm" class="tborderb">Crd. Att.</th>
        <th style="width:15mm" class="tborderb">Crd. Comp.</th>
        <th style="width:15mm" class="tborderb">Al. CGPA</th>
        <th style="width:15mm" class="tborderb">CGPA</th>
    </tr>

    <tr>
        <td align="left" style="width:30mm">Total Institution</td>

        <td align="center" style="width:15mm">{{ $total_ects }}</td>
        <td align="center" style="width:15mm">{{ $total_ects_comp }}</td>
        <td align="center" style="width:15mm">{{ $total_credit }}</td>
        <td align="center" style="width:15mm">{{ $total_credit_comp }}</td>
        <td align="center" style="width:15mm">{{ $total_overten_average }}</td>
        <td align="center" style="width:15mm">{{ $total_overfour_average }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm">Total Transfer</td>

        <td align="center" style="widtd:15mm">{{ $transfer_ects }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_ects_comp }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_credit }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_credit_comp }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_overten_average }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_overfour_average }}</td>
    </tr>

    <tr>
        <td align="left" style="width:30mm" class="tbordera">Overall</td>

        <td align="center" style="width:15mm" class="tbordera">{{ $overall_ects }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_ects_comp }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_credit }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_credit_comp }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_overten_average }}</td>
        <td align="center" style="width:15mm" class="tbordera">{{ $overall_overfour_average }}</td>
    </tr>
</table>
