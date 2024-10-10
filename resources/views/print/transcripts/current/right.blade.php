<div class="rightmain">

    @include('print.transcripts.current.header')

    <div style="height: 5mm;"></div>
    @foreach ($page->semesters as $key => $semester)
        @include('print.transcripts.current.semesters')
    @endforeach

    @if($loop->last)
        {{-- @php $lastSemesterData = ['semester' => collect($page->semesters)->last()]; @endphp --}}
        @include('print.transcripts.current.transcript_totals')
    @endif
  
    @include('print.transcripts.current.footer')
</div>