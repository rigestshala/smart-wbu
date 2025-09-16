@php            
    if($loop->last){
        $footerText = trans('transcripts/current.other.grades_list_end');
    }
    else{
        $footerText = "End of Page $loop->iteration of $loop->count";
        $footerText = trans('transcripts/current.other.grades_list_continue_end', [
            'page' => $loop->iteration,
            'total' => $loop->count
        ]);
    }
@endphp
<table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:8pt;font-family:hcondensed;margin-top:6mm;">
    <tr><!--End o Record-->
        <td align="center" width="100%">*** {{ $footerText }} ***</td>
    </tr>
</table>
