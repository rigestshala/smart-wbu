<html>
<style type="text/css">
@page{
    /* header: page-header;
    footer: page-footer; */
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

    @php
        $studentsByStudyProgram = $course->approved_students->groupBy('study_program_id');
        $semester = app('currentSemester');
        $academicYear = $semester->academicYear;
    @endphp

    <body>
        @foreach($studentsByStudyProgram as $studyProgramId => $students)
            @php
                $studyProgram = \App\Models\StudyProgram::find($studyProgramId);
                $department = $studyProgram?->department;
                $faculty = $department?->faculty;
            @endphp

            <htmlpageheader name="study_program_{{ $studyProgramId }}"> 
                <table style="border-bottom: 1px solid black; padding-bottom: 2mm; width: 100%;">
                    <tr>
                        <td>
                            <div>
                                {{ $faculty->name_en }}<br/>
                                {{ $department->name_en }}<br/>
                                <strong>Study Program:</strong> {{ $studyProgram->name_en }}<br/>
                                <strong>Course Code / Name:</strong> {{ $course->code }} / {{ $course->name_en }}<br/>
                                <strong>Academic Year / Semester:</strong> {{ $academicYear->name }} / {{ $semester->name_en }} Semester
                            </div>
                        </td>
                        <td align="right">
                            <img src="{{ resource_path('icons/logo-h.png') }}" alt="Logo" width="100">
                        </td>
                    </tr>
                </table>
            </htmlpageheader>
        @endforeach

        @foreach($studentsByStudyProgram as $studyProgramId => $students)
        
                @if(!$loop->first)
                    <pagebreak/>
                @endif
        

                @php
                    $approvedStudentsChunks = $students->sortBy(['first_name', 'last_name'])->chunk(20);
                @endphp

                @foreach($approvedStudentsChunks as $studentsChunk)

                    <sethtmlpageheader name="study_program_{{ $studyProgramId }}" show-this-page="1" value="on"/>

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
                            @for($i = 0; $i < $hourCount; $i++)
                                <th width="2cm" style="padding: 2mm;" align="left">Signature</th>
                            @endfor
                        </tr>

                        @foreach($studentsChunk as $student)
                        @php
                        $status = $student->enrolledCourses()->firstWhere('course_id', $course->id)?->repeat_type;


                            
                        $statusText = '';

                                if($status === 'repeat') {
                        $statusText = 'R';
                        }
                                else if( $status == 'repeat-exempt') {
                            $statusText = 'R-ex';
                            }
                        @endphp
                            <tr>
                                <td style="padding: 2mm;" align="center">{{ 20 * ($loop->parent->iteration-1) + $loop->iteration }}</td>
                                <td style="padding: 2mm;">{{ $student->number }}</td>
                                <td style="padding: 2mm;" >{{ $statusText }}</td>
                                <td style="padding: 2mm;">{{ $student->first_name }}</td>
                                <td style="padding: 2mm;">{{ $student->last_name }}</td>
                                @for($i = 0; $i < $hourCount; $i++)
                                    <td style="padding: 2mm;">&nbsp;</td>
                                @endfor
                            </tr>
                        @endforeach
                        @if(false)
                        @for($i = 0; $i < 20 - $studentsChunk->count(); $i++)
                        <tr>
                            <td style="padding: 2mm;" align="center">&nbsp;</td>
                            <td style="padding: 2mm;">&nbsp;</td>
                            <td style="padding: 2mm;">&nbsp;</td>
                            <td style="padding: 2mm;">&nbsp;</td>
                            <td style="padding: 2mm;">&nbsp;</td>
                                @for($j = 0; $j < $hourCount; $j++)
                                    <td style="padding: 2mm;">&nbsp;</td>
                                @endfor
                            </tr>
                        @endfor
                        @endif
                    </table>

                        @for($i = 0; $i < 20 - $studentsChunk->count(); $i++)
                        <div style="padding-top: 2mm;">&nbsp;</div>
                        @endfor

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

                    @if(!$loop->last)
                        <pagebreak/>
                    @endif

                @endforeach

        @endforeach
    </body>
</html>
