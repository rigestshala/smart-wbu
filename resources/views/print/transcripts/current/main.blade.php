<html>
@include('print.transcripts.current.styles')
<body>
    @foreach($pages as $page)
        @include('print.transcripts.current.left')
        @include('print.transcripts.current.right')
        
        <pagebreak />
        <pdf file="{{ $backpage }}" />

        @if(!$loop->last)
            <pagebreak />
        @endif
    @endforeach
</body>
</html>
