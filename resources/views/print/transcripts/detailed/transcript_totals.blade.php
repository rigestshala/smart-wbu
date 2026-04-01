@php
        extract($transcriptTotals);    
@endphp

<table style="width: 100%; font-size: 10pt; border-top: 0.4mm solid black; padding: 3mm; border-collapse: separate;" cellspacing="0" cellpadding="0">
    <tr>
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.transcript_totals') }}</th>
        <th align="center" style="" class="">{{ __('transcripts/detailed.totals.ects_attempted') }}</th> 
        <th align="center" style="" class="">{{ __('transcripts/detailed.totals.ects_completed') }}</th>
        <th align="center" style="" class="">{{ __('transcripts/detailed.totals.credit_attempted') }}</th> 
        <th align="center" style="" class="">{{ __('transcripts/detailed.totals.credit_completed') }}</th>
        <th align="center" style="" class="">{{ __('transcripts/detailed.totals.grade') }}</th>
        <th align="center" style="" class="">{{ __('transcripts/detailed.totals.cgpa') }}</th>
    </tr>

    <tr>
        <td align="left" style="">{{ __('transcripts/detailed.totals.institution') }}</td>

        <td align="center" style="width: 23mm;">{{ $total_ects + 0}}</td> 
        <td align="center" style="width: 23mm;">{{ $total_ects_comp + 0 }}</td>
        <td align="center" style="width: 23mm;">{{ $total_credit + 0 }}</td> 
        <td align="center" style="width: 23mm;">{{ $total_credit_comp + 0 }}</td>
        <td align="center" style="width: 23mm;">{{ number_format($total_overten_average, 2) }}</td>
        <td align="center" style="width: 23mm;">{{ number_format($total_overfour_average, 2) }}</td>
    </tr>

    <tr>
        <td align="left" style="">{{ __('transcripts/detailed.totals.transfer') }}</td>

        <td align="center" style="width: 23mm;">{{ $transfer_ects + 0}}</td> 
        <td align="center" style="width: 23mm;">{{ $transfer_ects_comp + 0 }}</td>
        <td align="center" style="width: 23mm;">{{ $transfer_credit + 0 }}</td> 
        <td align="center" style="width: 23mm;">{{ $transfer_credit_comp + 0 }}</td>
        <td align="center" style="width: 23mm;">{{ number_format($transfer_overten_average, 2) }}</td>
        <td align="center" style="width: 23mm;">{{ number_format($transfer_overfour_average, 2) }}</td>
    </tr>

    <tr>
        <td align="left" style="" class="">{{ __('transcripts/detailed.totals.overall') }}</td>

        <td align="center" style="width: 23mm;" class="">{{ $overall_ects + 0}}</td> 
        <td align="center" style="width: 23mm;" class="">{{ $overall_ects_comp + 0 }}</td>
        <td align="center" style="width: 23mm;" class="">{{ $overall_credit + 0 }}</td> 
        <td align="center" style="width: 23mm;" class="">{{ $overall_credit_comp + 0 }}</td>
        <td align="center" style="width: 23mm;" class="">{{ number_format($overall_overten_average, 2) }}</td>
        <td align="center" style="width: 23mm;" class="">{{ number_format($overall_overfour_average, 2) }}</td>
    </tr>
</table>
