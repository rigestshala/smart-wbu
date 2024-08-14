<table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt;font-family:hcondensed;padding:0;">
    <tr>
        <td align="left"><strong>{{ trans('transcript.top.control_no') }}:</strong> {{ $control_number }}</td>
        <td align="right" colspan="2"><strong>{{ trans('transcript.top.date_issued') }}:</strong> {{ $date_issued }}</td>
    </tr>
    <tr>
        @php
        if($loop->first){
                $headerText = trans('transcript.other.grades_list_start');
            }
            else{
                $headerText = trans('transcript.other.grades_list_continue', ['page' => $loop->index]);
            }
        @endphp
        <td align="center" colspan="3" width="100%" style="font-size:8pt;font-family:hcondensed; padding-top: 5mm;">*** {{ $headerText }} ***</td>
    </tr>
</table>
