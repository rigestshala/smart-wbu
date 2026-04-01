<html>
@include('print.transcripts.detailed.styles')
<body>
    @include('print.transcripts.detailed.header')

    @foreach($pages as $page)
        
        <div style="height: 50mm;"></div>

        @if($loop->first || false)
            @include('print.transcripts.detailed.student-data')
        @endif
        <!-- <div style="width: 100%; background-color: #faf; height: 37mm;"></div> -->


        @include('print.transcripts.detailed.data')

        @if(!$loop->last)
            <pagebreak />
        @endif
        
    @endforeach
    

    <div style="padding-left: 10.5mm; padding-right: 10.5mm; height: {{ config('transcript.signature_height') }}mm; _background-color:blue;">
        <table style="width: 100%; font-size: 10pt;  margin-top: 2cm;">
            <tr>
                <td colspan="2" style="padding-bottom: 2cm;">{{ __('transcripts/detailed.other.signature') }}:</td>
            </tr>
            <tr>
                <td align="left">
                    <table>
                        <tr>
                            <td>{{ __('transcripts/detailed.other.head_of_office') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Axhire BULKU</strong></td>
                        </tr>
                    </table>
                </td>
                <td align="right" style="width: 60mm;">
                    <table style="width: 100%;">
                        <tr>
                            <td>{{ __('transcripts/detailed.other.issue_date') }}:</td>
                            <td align="right"><strong>{{ Str::ucfirst(\Carbon\Carbon::parse($date_issued)->locale(app()->getLocale())->isoFormat('MMM DD, Y')) }}</strong></td>
                        </tr>
                        <tr>
                            <td>{{ __('transcripts/detailed.other.control_number') }}:</td>
                            <td align="right"><strong>{{ $control_number }}</strong></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    @include('print.transcripts.detailed.footer')

</body>
</html>
