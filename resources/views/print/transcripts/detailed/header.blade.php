{{-- 
    
    <table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:9pt;font-family:hcondensed;padding:0;">
    <tr>
        <td align="left"><strong>{{ __('transcripts/detailed.top.control_no') }}:</strong> {{ $control_number }}</td>
        <td align="right"><strong>{{ __('transcripts/detailed.top.date_issued') }}:</strong> {{ Str::ucfirst(\Carbon\Carbon::parse($date_issued)->locale(app()->getLocale())->isoFormat('MMM DD, Y')) }}</td>
    </tr>
    <tr>
        <td align="center" colspan="3" width="100%" style="font-size:8pt;font-family:hcondensed;">
            @if($loop->first)
                *** {{ __('transcripts/detailed.other.grades_list_start') }} ***
            @else
                *** {{  __('transcripts/detailed.other.grades_list_continue', ['page' => $loop->index]) }} ***
            @endif
        </td>
    </tr>
</table>

--}}

<htmlpageheader name="page-header">
    @if(false || true)
    <div style="width: 100%; @if(false)background-color: #0eb1ad;@else background-color: #fff;@endif height: 5.5mm;"></div>
    <div style="padding-top: 3.4mm; padding-left: 10.5mm; padding-right: 10.5mm;">
        <table style="font-size: 8pt;">
            <tr>
                <td colspan="2" style="width: 120mm; padding-left: 1.5mm;">
                    @if(false)
                        <img src="{{ resource_path('icons/logo-h.png') }}" alt="WBU Logo" style="width: 4cm;">
                    @else
                        <span></span>
                    @endif
                </td>
                <td style="text-align: right; width: 70mm; height: 18mm;">
                    @if(false)
                    <span style="font-weight: bold;">{{ __('transcripts/detailed.top.registrar_office') }}</span><br>
                    info@wbu.edu.al<br>
                    wbu.edu.al<br>
                    {!! __('transcripts/detailed.top.contact_info') !!}
                    @endif
                </td>
            </tr>
            <tr>
                <td style="width: 70mm;"></td>
                <td style="width: 65mm; text-align: center; vertical-align: top; padding-top: 4mm;">
                    <h1 style="font-size:16pt; font-weight: bold; margin:auto;">{{ __('transcripts/detailed.top.title') }}</h1>
                </td>
                <td style="vertical-align: top; text-align: right; _padding-top: 2mm;">
                        <div class="qr">{{ $qr }}</div>
                </td>
            </tr>
        </table>
    </div>
    @endif
    @if(false)
    <div style="width: 100%; background-color: #0eb1ad; height: 45mm;"></div>
    @endif
</htmlpageheader>
