<table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt;font-family:hcondensed;padding:0;">
    <tr>
        <td align="left"><strong>{{ trans('transcripts/current.top.control_no') }}:</strong> {{ $control_number }}</td>
        <td align="right" colspan="2">
            <strong>{{ trans('transcripts/current.top.date_issued') }}:</strong> 
            {{ Str::ucfirst(\Carbon\Carbon::parse($date_issued)->locale(app()->getLocale())->isoFormat('DD-MMM-Y')) }}
        </td>
    </tr>
    <tr>
        @php
            if($loop->first){
                $headerText = trans('transcripts/current.other.grades_list_start');
            }
            else{
                $headerText = trans('transcripts/current.other.grades_list_continue', ['page' => $loop->index]);
            }
        @endphp
        <td align="center" colspan="3" width="100%" style="font-size:8pt;font-family:hcondensed; padding-top: 5mm;">*** {{ $headerText }} ***</td>
    </tr>
</table>
