<html>
<style type="text/css">
@page{
    /* header: page-header;
    footer: page-footer; */
    margin-header: 0.5cm;
    margin-footer: 5mm;
    margin-top: 3.5cm;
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
        $allStudents = $course->all_approved_students->filter(function($s) use ($exam) {
            
            return $s->status == 'ongoing' && 
                   ($s->examGrades->where('exam_id', $exam->id)->where('course_id', $exam->course->id)->count()  > 0);
        });

        
        if(!in_array($exam->type, ['midterm', 'final'])) {
            $allStudents = $allStudents->filter(fn($s) => $s->pivot->repeat_type !== 'repeat-exempt');
        }

        $studentsByStudyProgram = $allStudents->groupBy('study_program_id');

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

                    <div style="width: 100%;">
                        <p style="text-align: right;"><strong>Date:</strong> __ / __ / {{\Carbon\Carbon::now()->format('Y')}}</p>
                    </div>


                    <div style="margin-top: 2mm; width: 100%;">
                        <h2 style="text-align: center;">{{ strtoupper($exam->name . ' Evaluation Points') }}</h2>
                    </div>

                    <table class="sample" cellpadding="5" cellspacing="0" width="26cm" style="margin-top: 5mm; font-size: 12pt;">
                        <tr>
                            <th width="5mm" style="padding: 2mm;" align="center">No.</th>
                            @if(!in_array($exam->type, ['final', 'midterm']) || Gate::allows('department_coordinator'))
                                <th width="5cm" style="padding: 2mm;" align="center">Student ID</th>
                            @endif
                                <th width="1cm" style="padding: 2mm;" align="center">Status</th>
                            @if(in_array($exam->type, ['final', 'midterm']) && !Gate::allows('department_coordinator'))
                                <th width="2cm" style="padding: 2mm;" align="center">Exam Code</th>
                            @else
                                <th width="5cm" style="padding: 2mm;" align="center">Name</th>
                                <th width="5cm" style="padding: 2mm;" align="center">Surname</th>
                            @endif
                            <th width="2cm" style="padding: 2mm;" align="center">Points</th>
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
                                
                                $statusText = '';
                            @endphp

                            @php 
                                $existingStudentExam = $student->examGrades->where('exam_id', $exam->id)->where('course_id', $course->id)->first();
                            @endphp
                                <tr>
                                    <td style="padding: 2mm;" align="center">{{ 20*($loop->parent->iteration - 1) + $loop->iteration }}</td>
                                    @if(!in_array($exam->type, ['final', 'midterm']) || Gate::allows('department_coordinator'))
                                        <td style="padding: 2mm;" align="center">{{ $student->number }}</td>
                                    @endif
                                    <td style="padding: 2mm;" align="center">{{ $statusText }}</td>
                                    @if(in_array($exam->type, ['final', 'midterm']) && !Gate::allows('department_coordinator'))
                                        <td style="padding: 2mm; font-family: monospace;" align="center">{{ $student->examCode->code }}</td>
                                    @else
                                        <td style="padding: 2mm;" align="center">{{ $student->first_name }}</td>
                                        <td style="padding: 2mm;" align="center">{{ $student->last_name }}</td>
                                    @endif
                                    <td style="padding: 2mm;" align="center">
                                        @if ( $existingStudentExam?->student_attended === false)
                                            NA
                                        @else
                                            {{ $existingStudentExam?->grade_point }}
                                        @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>

                    <table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin-top: 1cm;">
                        <tr>
                            <td align="left" width="100%" style="font-weight: medium;">
                                <h4>Lecturer:</h4>
                                <h4>{{$course->lecturer->title}} {{ $course->lecturer->first_name }} {{ $course->lecturer->last_name }}</h4>
                            </td>
                        </tr>
                        <tr>
                            <td align="left" width="100%" style="padding-top: 8mm;">
                                <h4>________________________________________</h4>
                            </td>
                        </tr>
                    </table>

                    @if($course->assistants->count() > 0)
                    <table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin-top: 1cm;">
                        
                        <tr>
                                @foreach($course->assistants as $assistant)
                                <td align="left" style="font-weight: medium;">
                                    <h4>Assistant:</h4>
                                    <h4>{{$assistant->title}} {{ $assistant->first_name }} {{ $assistant->last_name }}</h4>
                                </td>
                                @endforeach

                            </tr>
                            <tr>
                                @foreach($course->assistants as $assistant)

                                <td align="left" style="padding-top: 8mm;">
                                    <h4>________________________________________</h4>
                                </td>
                                @endforeach

                            </tr>
                        </table>
                    @endif
                    @if(!$loop->last)
                        <pagebreak/>
                    @endif

                @endforeach

        @endforeach
    </body>
</html>
