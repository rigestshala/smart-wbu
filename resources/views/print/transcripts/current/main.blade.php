<html>
@include('print.transcripts.current.styles')
<body>
    @foreach($pages as $page)
        @include('print.transcripts.current.left')
        @include('print.transcripts.current.right')
        
        {{-- <div class="backpage">
            {!! $backpage !!}
        </div> --}}

        <div class="backpage">
            @if (app()->getLocale() === 'sq')
                @if ($student->study_program_id != 45)  {{--Not Psiko-Pedagogical --}}
                    @include('print.transcripts.backpages.backpage_new')
                @else
                    @include('print.transcripts.backpages.backpage_psiko_pedagogical')
                @endif
            @else
                @if ($student->study_program_id != 45)  {{--Not Psiko-Pedagogical --}}
                    @include('print.transcripts.backpages.backpage_en_new')
                @else
                    @include('print.transcripts.backpages.backpage_psiko_pedagogical_en')
                @endif
            @endif
        </div>

        @if(!$loop->last)
            <pagebreak />
        @endif
    @endforeach
</body>
</html>
