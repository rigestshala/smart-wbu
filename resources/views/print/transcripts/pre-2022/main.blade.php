<html>
@include('student_affairs.transcript.pre-2022.styles')
<title>Transcript_{{$key}}</title>
<body>

  @foreach($pages as $page)

    <div class="leftmain">
        @include('student_affairs.transcript.pre-2022.left')
    </div>

    <div class="rightmain">

        @include('student_affairs.transcript.pre-2022.header', [
            'control_number' => $control_number,
            'date_issued' => $date_issued,
        ])

        @include('student_affairs.transcript.pre-2022.semesters', [
          'semesters' => $page->getSemesters(),
        ])

        @if($loop->last)
            @include('student_affairs.transcript.pre-2022.transcript_totals', [
                'transferSemester' => $page->getSemesters()->get('transfers'),
                'lastSemester' => $page->getSemesters()->last()
            ])
        @endif

        @include('student_affairs.transcript.pre-2022.footer')
    </div>

    <pagebreak>

    {{-- <pdf file="{{config('transcript.student_transcript_back_page_template_bachelor_sh')}}" /> --}}
    
    @if(!$loop->last)
        <pagebreak>
    @endif

  @endforeach

</body>
</html>
