<div class="rightmain">

    <!-- @include('print.transcripts.detailed.header') -->

    <div style="padding-left: 10.5mm; padding-right: 10.5mm;">
        @foreach ($page->semesters as $key => $semester)
            @if(count($semester['grades']) > 0)
                @include('print.transcripts.detailed.semester')
            @endif
        @endforeach

        @if($loop->last)
            @include('print.transcripts.detailed.transcript_totals')
        @endif
    </div>
</div>