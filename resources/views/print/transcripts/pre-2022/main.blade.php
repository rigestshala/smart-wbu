<html>
@include('print.transcripts.pre-2022.styles')
<body>
    @foreach($pages as $page)
        @include('print.transcripts.pre-2022.left')
        @include('print.transcripts.pre-2022.right')
        
        <pagebreak />
        <pdf file="{{ $backpage }}" />

        @if(!$loop->last)
            <pagebreak />
        @endif
    @endforeach
</body>
</html>
