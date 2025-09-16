<div class="rightmain">

    <!-- @include('print.transcripts.detailed.header') -->

    @foreach ($page->semesters as $key => $semester)

        @if(count($semester['grades']) > 0)
            @include('print.transcripts.detailed.semester')
        @endif
    @endforeach

    @if($loop->last && false)
        @include('print.transcripts.detailed.transcript_totals')
    @endif

    @include('print.transcripts.detailed.footer')
</div>