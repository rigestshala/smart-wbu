<html>
@include('print.transcripts.current.styles')
<title>Transcript_{{$key}}</title>
<body>

  @foreach($pages as $page)

    <div class="leftmain">
        @include('print.transcripts.current.left')
    </div>

    <div class="rightmain">

        <?php
            $monthMap = [
                'Jan' => 'Jan',
                'Feb' => 'Shk',
                'Mar' => 'Mar',
                'Apr' => 'Pri',
                'May' => 'Maj',
                'Jun' => 'Qer',
                'Jul' => 'Korr',
                'Aug' => 'Gush',
                'Sep' => 'Sht',
                'Oct' => 'Tet',
                'Nov' => 'Nën',
                'Dec' => 'Dhj',
            ];

            $dateIssued = $date_issued->format('d-M-Y');
            if(app()->getLocale() == 'sq')
            {
                foreach($monthMap as $k => $sq){
                    $dateIssued = str_replace($k, $sq, $dateIssued);
                }
            }
        ?>
        @include('print.transcripts.current.header', [
            'control_number' => $control_number,
            'date_issued' => $dateIssued,
        ])

        <div style="height: 5mm;"></div>
        @include('print.transcripts.current.semesters', [
          'semesters' => $page->getSemesters(),
        ])

        @if($loop->last)
            @include('print.transcripts.current.transcript_totals', [
                'transferSemester' => $page->getSemesters()->get('transfers'),
                'lastSemester' => $page->getSemesters()->last()
            ])
        @endif

        @include('print.transcripts.current.footer')
    </div>

    @php
        $progType = $student->programType;
    @endphp

    <div class="backpage">
        @if(app()->getLocale() == 'sq')
            {{-- @include('print.transcripts.backpages.backpage_new') --}}
        @else
            {{-- @include('print.transcripts.backpages.backpage_en_new') --}}
        @endif
    </div>
  @endforeach

</body>
</html>
