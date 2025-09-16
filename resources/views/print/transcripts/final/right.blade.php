<div class="rightmain">

    @include('print.transcripts.final.header')

    <div style="height: 5mm;"></div>
    @foreach ($page->semesters as $key => $semester)
        @include('print.transcripts.final.semesters')
    @endforeach

    @if($loop->last)
        {{-- @php $lastSemesterData = ['semester' => collect($page->semesters)->last()]; @endphp --}}
        @include('print.transcripts.final.transcript_totals')
    @endif
  
    @include('print.transcripts.final.footer')
</div>