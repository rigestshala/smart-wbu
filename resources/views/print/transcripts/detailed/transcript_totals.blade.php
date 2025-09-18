@php
        extract($transcriptTotals);    
@endphp

<table style="width: 100%; font-size: 10pt; border-top: 0.4mm solid black; padding: 3mm; border-collapse: separate;" cellspacing="0" cellpadding="0">
    <tr>
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.transcript_totals') }}</th>
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.ects_attempted') }}</th> 
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.ects_completed') }}</th>
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.credit_attempted') }}</th> 
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.credit_completed') }}</th>
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.grade') }}</th>
        <th align="left" style="" class="">{{ __('transcripts/detailed.totals.cgpa') }}</th>
    </tr>

    <tr>
        <td align="left" style="">{{ __('transcripts/detailed.totals.institution') }}</td>

        <td align="left" style="">{{ $total_ects }}</td> 
        <td align="left" style="">{{ number_format($total_ects_comp, 2) }}</td>
        <td align="left" style="">{{ $total_credit }}</td> 
        <td align="left" style="">{{ number_format($total_credit_comp, 2) }}</td>
        <td align="left" style="">{{ number_format($total_overten_average, 2) }}</td>
        <td align="left" style="">{{ number_format($total_overfour_average, 2) }}</td>
    </tr>

    <tr>
        <td align="left" style="">{{ __('transcripts/detailed.totals.transfer') }}</td>

        <td align="left" style="">{{ $transfer_ects }}</td> 
        <td align="left" style="">{{ number_format($transfer_ects_comp, 2) }}</td>
        <td align="left" style="">{{ $transfer_credit }}</td> 
        <td align="left" style="">{{ number_format($transfer_credit_comp, 2) }}</td>
        <td align="left" style="">{{ number_format($transfer_overten_average, 2) }}</td>
        <td align="left" style="">{{ number_format($transfer_overfour_average, 2) }}</td>
    </tr>

    <tr>
        <td align="left" style="" class="">{{ __('transcripts/detailed.totals.overall') }}</td>

        <td align="left" style="" class="">{{ $overall_ects }}</td> 
        <td align="left" style="" class="">{{ number_format($overall_ects_comp, 2) }}</td>
        <td align="left" style="" class="">{{ number_format($overall_credit, 2) }}</td> 
        <td align="left" style="" class="">{{ number_format($overall_credit_comp, 2) }}</td>
        <td align="left" style="" class="">{{ number_format($overall_overten_average, 2) }}</td>
        <td align="left" style="" class="">{{ number_format($overall_overfour_average, 2) }}</td>
    </tr>
</table>
