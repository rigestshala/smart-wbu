<table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt;font-family:hcondensed;margin-top:6mm; height: 1cm;">
    <tr>
        <td align="center" width="100%">
            @if($loop->last)
            *** {{ __('transcripts/pre-reorganisation.other.grades_list_end', ['page' => $loop->iteration]) }} ***
            @else
            *** {{  __('transcripts/pre-reorganisation.other.grades_list_continue_end', ['page' => $loop->iteration, 'total' => $pages->count()]) }} ***
            @endif
        </td>
    </tr>
</table>