<html>
@include('print.transcripts.detailed.styles')
<body>
    @foreach($pages as $page)
        <div style="position: absolute; top: 0; width: 100%; background-color: #0eb1ad; height: 5.5mm;"></div>
        <div style="padding-top: 9.4mm; padding-left: 10.5mm; padding-right: 10.5mm;">
            <table style="font-size: 8pt;">
                <tr>
                    <td colspan="2" style="width: 150mm; padding-left: 1.5mm;">
                            <img src="{{ resource_path('icons/logo-h.png') }}" alt="WBU Logo" style="width: 4cm;">
                    </td>
                    <td style="text-align: right; width: 40mm;">
                        <span style="font-weight: bold;">The Registrar’s Office</span><br>
                        info@wbu.edu.al<br>
                        wbu.edu.al<br>
                        Highway Tiranë-Durrës, KM 7,<br>
                        Kashar, Tirana | Albania
                    </td>
                </tr>
                <tr>
                    <td style="width: 40mm;"></td>
                    <td style="width: 110mm; text-align: center; vertical-align: top; padding-top: 4mm;">
                        <h1 style="font-size:16pt; font-weight: bold; margin:auto;">OFFICIAL TRANSCRIPT</h1>
                    </td>
                    <td style="vertical-align: top; text-align: right; _padding-top: 2mm;">
                        <div class="qr">{{ $qr }}</div>
                        <!-- <div class="qrkey">{{ $key }}</div> -->
                    </td>
                </tr>
            </table>

            @if($loop->first)
                @include('print.transcripts.detailed.student-data')
            @endif

            @include('print.transcripts.detailed.right')

        </div>

        @if(!$loop->last)
            <pagebreak />
        @endif

    @endforeach
</body>
</html>
