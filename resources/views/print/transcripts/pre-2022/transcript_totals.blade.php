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
        <td align="center" style="widtd:15mm">{{ $transfer_ects }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_credit }}</td>
        <td align="center" style="widtd:15mm">{{ $transfer_credit }}</td>
        <td align="center" style="widtd:15mm">0.00</td>
        <td align="center" style="widtd:15mm">0.00</td>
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