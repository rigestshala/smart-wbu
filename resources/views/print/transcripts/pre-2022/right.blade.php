<div class="rightmain">

    @include('print.transcripts.pre-2022.header')


    @foreach ($page->semesters as $key => $semester)
        @if(count($semester['grades']) > 0)
            @include('print.transcripts.pre-2022.semester')
        @endif


        {{-- Calculate Totals --}}
        {{-- @php

            $overall_credit         = number_format(($semester['general_total']['total_credit']), 2);
            $overall_credit_comp    = number_format($semester['general_total']['total_credit_completed'], 2);
            $overall_ects           = number_format(($semester['general_total']['total_ects']), 2);
            $overall_ects_comp      = number_format(($semester['general_total']['total_ects_completed']), 2);

            $total_credit           = number_format(($semester['general_total']['total_credit']-$semester['general_total']['transfer_credit']), 2);
            $total_ects             = number_format(($semester['general_total']['total_ects']-$semester['general_total']['transfer_ects']), 2);
            $total_credit_comp      = number_format(($semester['general_total']['total_credit_completed']-$semester['general_total']['transfer_credit']), 2);
            $total_ects_comp        = number_format(($semester['general_total']['total_ects_completed']-$semester['general_total']['transfer_ects']), 2);
            $total_points           = number_format($semester['general_total']['include_average']['point'], 2);
            $total_average          = number_format($semester['general_total']['total_average'], 2);
            $total_average_ten      = number_format($semester['general_total']['total_average_ten'], 2);

            $transfer_credit        = number_format(($semester['general_total']['transfer_credit']), 2);
            $transfer_ects          = number_format(($semester['general_total']['transfer_ects']), 2);
            $transfer_points        = number_format(0, 2);
            $transfer_average       = number_format(0, 2);
        @endphp --}}
    @endforeach

    @if(false)
    @if($loop->last)
    @include('print.transcripts.pre-2022.transcript_totals')
    @endif
    @endif

    @include('print.transcripts.pre-2022.footer')
</div>