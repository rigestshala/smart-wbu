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
</style>
<h3 style="text-align:center; padding-top:-100; margin-top:0;">Universiteti WESTERN BALKANS<br>
    {{ mb_strtoupper($facultyName, 'UTF-8') }}<br>
    {{ mb_strtoupper($departmentName, 'UTF-8') }}<br>
    {{ mb_strtoupper($academicYear, 'UTF-8') }} / {{ mb_strtoupper($semesterName, 'UTF-8') }} <br>
    @if ($docType == 'seminar') (seminare) @endif
    @if ($docType == 'lab') (laboratore) @endif
</h3>
<br>

<table border="0" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td width="75%"><h4>Lënda: <span style="font-weight:normal">{{ mb_strtoupper($course->code, 'UTF-8') }} / {{ $course->name }}</span></h4></td>
        <td width="25%" align="left"><h4>Data : ____ / ____ / {{\Carbon\Carbon::now()->format('Y')}}</h4></td>
    </tr>
</table>
<br>
<table class="sample" cellpadding="5" cellspacing="0" width="100%">
    <tr>
        <th width="4%" align="center">Nr</th>
        <th width="20%" align="left">EMËR MBIEMËR</th>
        @php
            $retVal = ($hourCount > 4) ? 2 : 1;
            $count = 0;
        @endphp

        @for ($i = 0; $i < $hourCount; $i = $i + $retVal )
            <th>Ora
                @if ($retVal == 1)
                    {{ $count+1 }}    
                @else
                    {{ $count * 2 + 1 }} - {{ $count*2+2 }}  
                @endif
            </th>
            @php $count++; @endphp
        @endfor
    </tr>
    @foreach ( $course->approved_students->sortBy('first_name') as $student )
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $student->fullname }}</td>
            @php
                $retVal = ($hourCount > 4) ? 2 : 1;
            @endphp
            @for ($i = 0; $i < $hourCount; $i = $i + $retVal)
                <td>&nbsp;</td>
            @endfor
        </tr>
    @endforeach
</table>
<br>
<h4>Pedagogu i lëndës : <span style="font-weight:normal">{{ $course->lecturer->title }} {{ $course->lecturer->fullname }}</span></h4>
