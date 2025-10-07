<html>
<style type="text/css">
@page{
    header: page-header;
    footer: page-footer;
    margin-header: 0.5cm;
    margin-footer: 5mm;
    /* margin-top: 5cm; Add this to push body down below header */
}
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

<htmlpageheader name="page-header"> 

    @php
        $curriculaDefinitionVersionCourses = \DB::table('curricula_definition_version_courses')
            ->where('course_definition_version_id', $course->version_id)
            ->pluck('curricula_definition_version_id');
        
        $studyPrograms = \DB::table('curricula_definition_versions')
            ->whereIn('id', $curriculaDefinitionVersionCourses)
            ->pluck('study_program_id')
            ->sort();

        $studyProgram = \App\Models\StudyProgram::find($studyPrograms->first());
        $department = $studyProgram->department;
        $faculty = $department->faculty;
        $semester = app('currentSemester');
        $academicYear = $semester->academicYear;
    @endphp

    <table style="border-bottom: 1px solid black; padding-bottom: 2mm; width: 100%;">
        <tr>
            <td>
                <div>
                    <strong>Faculty:</strong> {{ $faculty->name_en }}<br/>
                    <strong>Department:</strong> {{ $department->name_en }}<br/>
                    <strong>Study Program:</strong> {{ $studyProgram->name_en }}<br/>
                    <strong>Course Code / Name:</strong> {{ $course->code }} / {{ $course->name_en }}<br/>
                    <strong>Academic Year/Semester:</strong> {{ $academicYear->name }} / {{ $semester->name_en }} Semester
                </div>
            </td>
            <td align="right">
                <img src="{{ resource_path('icons/logo-h.png') }}" alt="Logo" width="100">
            </td>
        </tr>
    </table>
</htmlpageheader>

<br>

<div style="margin-top: 1cm; width: 100%;">
    <p style="text-align: right;"><strong>Date:</strong> __ / __ / {{\Carbon\Carbon::now()->format('Y')}}</p>
</div>


<div style="margin-top: 2mm; width: 100%;">
    <h2 style="text-align: center;">Attendance List</h2>
</div>

<table class="sample" cellpadding="5" cellspacing="0" width="100%" style="margin-top: 5mm; font-size: 12pt;">
    <tr>
        <th width="5mm" style="padding: 2mm;" align="center">No.</th>
        <th width="5cm" style="padding: 2mm;" align="left">Student ID</th>
        <th width="1cm" style="padding: 2mm;" align="left">Status</th>
        <th width="5cm" style="padding: 2mm;" align="left">Name</th>
        <th width="5cm" style="padding: 2mm;" align="left">Surname</th>
        <th width="2cm" style="padding: 2mm;" align="left">Signature</th>
        <th width="2cm" style="padding: 2mm;" align="left">Signature</th>
    </tr>

    @if($course->approved_students->count() == 0 || true)
        @for($i = 0; $i < 20; $i++)
            <tr>
                <td style="padding: 2mm;" align="center">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
            </tr>
        @endfor
    @else
        @foreach($course->approved_students as $student)
            <tr>
                <td style="padding: 2mm;" align="center">{{ $loop->iteration }}</td>
                <td style="padding: 2mm;">{{ $student->student_id }}</td>
                <td style="padding: 2mm;">{{ $student->status }}</td>
                <td style="padding: 2mm;">{{ $student->first_name }}</td>
                <td style="padding: 2mm;">{{ $student->last_name }}</td>
                <td style="padding: 2mm;">&nbsp;</td>
                <td style="padding: 2mm;">&nbsp;</td>
            </tr>
        @endforeach
    @endif
</table>

<table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin-top: 2cm;">
    <tr>
        <td align="right" width="100%" style="padding: 5mm;">
            <h4>Lecturer / Assistant Lecturer: ______________________________</h4>
        </td>
    </tr>
    <tr>
        <td align="right" width="100%" style="padding: 5mm;">
            <h4>Signature: ______________________________</h4>
        </td>
    </tr>
</table>

@if(false)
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
        <th width="20%" align="left">EMËR MBIEMËRs</th>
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
            <td></td>
                <td>&nbsp;</td>
        </tr>
    @endforeach

    {{-- 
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
    --}}
</table>
<br>
@endif



</html>