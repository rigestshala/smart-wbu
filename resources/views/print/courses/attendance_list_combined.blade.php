<style type="text/css">
body {
    font-family:arial;
    font-size:9pt;
}
table.sample {
    border-width: 1px;
    border-spacing: 0px;
    border-style: none;
    border-color: #888;
    border-collapse: collapse;
}
table.sample th {
    border-width: 1px;
    padding: 5px;
    border-style: inset;
    border-color: #888;
}
table.sample td {
    border-width: 1px;
    padding: 5px;
    border-style: inset;
    border-color: #888;
}
@page :first {
    margin-top: 15rem;
    margin-bottom: 7rem;
}
</style>
<h3 style="text-align:center; padding-top:-100; margin-top:0;">Universiteti WESTERN BALKANS<br>
    {{ mb_strtoupper($facultyName, 'UTF-8') }}<br>
    {{ mb_strtoupper($departmentName, 'UTF-8') }}<br>
    {{ mb_strtoupper($academicYear, 'UTF-8') }} / {{ mb_strtoupper($semesterName, 'UTF-8') }} <br>
</h3>
<br>

<table border="0" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td width="75%"><h4>Lënda: <span style="font-weight:normal">{{ mb_strtoupper($course->code, 'UTF-8') }} / {{ $course->name }}</span></h4></td>
        <td width="25%" align="right"><h4>Data : ____ / ____ / {{\Carbon\Carbon::now()->format('Y')}}</h4></td>
    </tr>
</table>
<br>
<table class="sample" cellpadding="5" cellspacing="0" width="100%">
    <tr>
        <th colspan="2" width="4%" align="center"></th>
        {{-- <th width="16%" align="left" style="border-left: none"></th> --}}

        @foreach ($hourTypes as $hourType)
            <th colspan="{{ $hourType['hours'] }}">{{ ucfirst($hourType['name']) }}</th>
        @endforeach
    </tr>
    <tr>
        <th width="4%" align="center">Nr</th>
        <th width="20%" align="left">EMËR MBIEMËR</th>

        @foreach ($hourTypes as $hourType)
            @for ($hour = 1; $hour <= $hourType['hours']; $hour++)
                <th>Ora {{ $hour }}</th>
            @endfor
        @endforeach
    </tr>
    @foreach ( $course->approved_students->sortBy('first_name') as $student )
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $student->fullname }}</td>
            @for ($i = 0; $i < $hourCount; $i++)
                <td>&nbsp;</td>
            @endfor
        </tr>
    @endforeach
</table>
<br>
<h4>Pedagogu i lëndës : <span style="font-weight:normal">{{ $course->lecturer->fullNameWithTitle }}</span></h4>
