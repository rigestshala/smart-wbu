<table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt;font-family:hcondensed;padding:0;">
    <tr>
        <td align="left"><strong>Control No:</strong> {{ $control_number }}</td>
        <td align="right"><strong>Date Issued:</strong> {{ $date_issued }}</td>
    </tr>
    <tr>
        @php
        if($loop->first){
                $headerText = 'Beginning of Academic Record';
            }
            else{
                $headerText = "Continuing From Page $loop->index";
            }
        @endphp
        <td align="center" colspan="3" width="100%" style="font-size:8pt;font-family:hcondensed;">*** {{ $headerText }} ***</td>
    </tr>
</table>
