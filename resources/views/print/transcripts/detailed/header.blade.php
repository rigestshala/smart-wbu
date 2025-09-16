<table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt;font-family:hcondensed;padding:0;">
    <tr>
        <td align="left"><strong>{{ __('transcripts/pre-reorganisation.top.control_no') }}:</strong> {{ $control_number }}</td>
        <td align="right"><strong>{{ __('transcripts/pre-reorganisation.top.date_issued') }}:</strong> {{ Str::ucfirst(\Carbon\Carbon::parse($date_issued)->locale(app()->getLocale())->isoFormat('MMM DD, Y')) }}</td>
    </tr>
    <tr>
        <td align="center" colspan="3" width="100%" style="font-size:8pt;font-family:hcondensed;">
            @if($loop->first)
                *** {{ __('transcripts/pre-reorganisation.other.grades_list_start') }} ***
            @else
                *** {{  __('transcripts/pre-reorganisation.other.grades_list_continue', ['page' => $loop->index]) }} ***
            @endif
        </td>
    </tr>
</table>