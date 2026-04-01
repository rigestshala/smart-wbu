<html>
<style type="text/css">
@page {
    margin-header: 0.5cm;
    margin-footer: 5mm;
    margin-left: 5mm;
    margin-right: 5mm;
}

body {
    font-family: arial;
    font-size: 9pt;
}

table.grades {
    border-width: 1px;
    border-spacing: 0px;
    border-style: solid;
    border-color: black;
    border-collapse: collapse;
}

table.grades th, table.grades td {
    font-size: 7pt;
}

table.grades th {
    border-width: 1px;
    padding: 5px;
    border-style: solid;
    border-color: black;
}

table.grades td {
    border-width: 1px;
    padding: 5px;
    border-style: solid;
    border-color: black;
}

table.grades td.sp {
    font-weight: bold;
}

table.grades td.empty {
    background-color: #fec5c6;
    font-weight: bold;
}

table.grades td.warn {
    color: #c00;
}
</style>

    @php

        $students = \App\Models\Student::whereIn('id', collect($allStudentsWithGrades)->pluck('id'))->get();
        $studentsByStudyProgram = $students->groupBy('study_program_id');
        $semester = $course->semester;
        $academicYear = $semester->academicYear;
        $gradesByNumber = collect($allStudentsWithGrades)->keyBy('number');

        $examTypeTranslations = [
            'midterm' => 'Mid Term',
            'quiz' => 'Quiz',
            'project' => 'Project',
            'term' => 'Term Paper',
            'lab' => 'Labs',
            'final' => 'Final Exam',
            'attendance' => 'Attendance',
            'practical_assignment' => 'Practical Assignment',
        ];


        $examOrder = [
            'attendance' => 1,
            'assignment' => 2,
            'seminars' => 3,
            'project' => 4,
            'lab' => 5,
            'practical' => 6,
            'presentation' => 7,
            'quiz' => 8,
            'other' => 9,
            'midterm' => 10,
            'final' => 11,

        ];

        $exams = $course->exams->sortBy(function ($exam) use ($examOrder) {
            return [
                $examOrder[$exam->type] ?? PHP_INT_MAX,  // primary sort: type order
                $exam->order,                            // secondary sort: order column
            ];
        });
    @endphp

    <body>
        @foreach($studentsByStudyProgram as $studyProgramId => $students)
        
            @php
                $studyProgram = \App\Models\StudyProgram::find($studyProgramId);
                $department = $studyProgram?->department;
                //dd($department->academicSchoolUnit);
                $faculty = $department?->faculty;
            @endphp

            <htmlpageheader name="study_program_{{ $studyProgramId }}">
                <img src="{{ resource_path('icons/logo-h.png') }}" alt="Logo" width="100">

                <!-- <table style="border-bottom: 1px solid black; padding-bottom: 2mm; width: 100%;">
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
                        </td>
                    </tr>
                </table> -->
            </htmlpageheader>
            <htmlpagefooter name="study_program_{{ $studyProgramId }}">
                <div style="text-align: right; color: #666;">WBU-FRM-028-001-EN, 29.01.2026</div>
            </htmlpagefooter>
        @endforeach

        {{-- Main content per study program --}}
        @foreach($studentsByStudyProgram as $studyProgramId => $students)
            @if(!$loop->first)
                <pagebreak/>
            @endif

            @php
                $chunkSize = 20;
                if($course->exams()->count() > 6) {
                    $chunkSize = 10;
                }

                $studyProgram = \App\Models\StudyProgram::find($studyProgramId);
                $department = $studyProgram?->department;
                $faculty = $department?->faculty;
                $sortedStudents = $students->sortBy(['number']);
                $studentChunks = $sortedStudents->chunk($chunkSize);

                /*
                
                
                // If multiple chunks and the last one has > 7 students,
                // split it so the final page has room for signatures

                if ($studentChunks->count() > 1 && $studentChunks->last()->count() > 7) {
                    $lastChunk = $studentChunks->pop();
                    $overflow = $lastChunk->splice(7);
                    $studentChunks->push($overflow);
                    $studentChunks->push($lastChunk);
                }

                */
            @endphp

            @foreach($studentChunks as $studentsChunk)

                <sethtmlpageheader name="study_program_{{ $studyProgramId }}" show-this-page="1" value="on"/>
                <sethtmlpagefooter name="study_program_{{ $studyProgramId }}" value="on"/>

                <div style="margin-top: 1cm; width: 100%;">
                    <h2 style="text-align: center;">Table of Final Evaluation</h2>
                </div>

                {{-- Info section: two columns --}}
                <table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin-bottom: 5mm; font-size: 9pt;">
                    <tr>
                        <td width="50%" valign="top">
                            <strong>Faculty:</strong> {{ $faculty->name_en }}<br/>
                            <strong>Department:</strong> {{ $department->name_en }}<br/>
                            <strong>Study Program:</strong> {{ $studyProgram->name_en }}<br/>
                            <strong>Academic Year:</strong> {{ $academicYear->name }}<br/>
                            <strong>Semester:</strong> {{ $semester->name_en }} Semester<br/>
                        </td>
                        <td width="50%" valign="top">
                            <strong>Course Code:</strong> {{ $course->code }}<br/>
                            <strong>Course Name:</strong> {{ $course->name_en }}<br/>
                            <strong>Lecturer:</strong> {{ $course->lecturer->title }} {{ $course->lecturer->fullname }}<br/>
                            <strong>Assistents:</strong> 
                                @if($course->assistants->count() === 0) &ndash; @endif
                                {{ collect($course->assistants->map(fn($a) => $a->title . ' ' . $a->fullname))->implode(', ') }}
                            </td>
                    </tr>
                </table>

                {{-- Grades table --}}
                <table class="grades" cellpadding="5" cellspacing="0" width="100%" style="margin-top: 3mm; font-size: 9pt;">
                    <thead>
                        <tr>
                            <th colspan="4">Evaluation Type:</th>
                            @foreach($exams as $exam)
                                <th>{{ $exam->name ?? ($examTypeTranslations[$exam->type] ?? ucfirst($exam->type)) }}</th>
                            @endforeach
                            <th colspan="3" rowspan="2">Final Evaluation</th>
                        </tr>
                        <tr>
                            <th colspan="4" align="center">Evaluation %:</th>
                            @foreach($exams as $exam)
                                <th>{{ number_format($exam->percent, 0) }}%</th>
                            @endforeach
                            <!-- <th colspan="3">&nbsp;</th> -->
                        </tr>
                        <tr>
                            <th width="3%">No.</th>
                            <th width="12%">Student ID</th>
                            <th width="5%">Status</th> 
                            <th style="min-width: 17%;">Name Surname</th>
                            @foreach($exams as $exam)
                                <th>Points</th>
                            @endforeach
                            <th>Points</th>
                            <th width="25mm">Letter Grade</th>
                            <th width="25mm">Albanian Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentsChunk as $student)
                            @php
                                $studentGrades = $gradesByNumber[$student->number] ?? null;
                            @endphp
                            <tr>
                                <td style="text-align: center;">{{ $chunkSize * ($loop->parent->iteration - 1) + $loop->iteration }}</td>
                                <td style="text-align: center;">{{ $student->number }}</td>
                                <td style="text-align: center;">

                                    @switch($student->coursesWithPivot->where('id', $course->id)->first()?->pivot->repeat_type)
                                        @case('repeat-exempt') R-ex @break
                                        @case('repeat') R @break
                                    @endswitch
                                </td>
                                <td style="text-align: center;">{{ $student->first_name }} {{ $student->last_name }}</td>
 
                                @if($studentGrades)

                                    @php
                                        $studentExamGrades = collect($studentGrades['exams'])->sortBy(function ($exam) use ($examOrder) {
                                            return [
                                                $examOrder[$exam['type']] ?? PHP_INT_MAX,  // primary sort: type order
                                                $exam['order'],                            // secondary sort: order column
                                            ];
                                        });
                                    @endphp
                                

                                    @foreach($studentExamGrades as $exam)
                                        @php
                                            $grade = '';
                                            $class = '';
                                            $examGrade = $exam['grades'][0] ?? null;
                                            if ($studentGrades['is_exempt'] && ($examGrade === null || ($examGrade['grade_point'] ?? null) === null)) {
                                                $grade = '-';
                                                $class = 'ok';
                                            }
                                            elseif ($studentGrades['is_exempt'] && !in_array($exam['type'], ['final', 'midterm'])) {
                                                $grade = '-';
                                                $class = 'ok';
                                            }
                                            else if ($examGrade === null || ($examGrade['grade_point'] ?? null) === null) {
                                                $grade = '?';
                                                $class = 'empty';
                                            } elseif (($examGrade['grade_type'] ?? null) === false) {
                                                $grade = ($examGrade['grade_letter'] ?? '') === 'NA' ? 'NA' : $examGrade['grade_point'];
                                                $class = 'warn';
                                            } else {
                                                $grade = $examGrade['grade_point'];
                                                $class = 'ok';
                                            }
                                        @endphp
                                        <td class="{{ $class }}" style="text-align: center;">{{ $grade }}</td>
                                    @endforeach
                                    <td class="sp" style="text-align: center;">
                                        @if(($studentGrades['overall']['grade_type'] ?? null) === true)
                                            {{ number_format($studentGrades['overall']['points'], 0) }}
                                        @elseif(($studentGrades['overall']['grade_type'] ?? null) === false)
                                            @if(($studentGrades['overall']['grade_letter'] ?? null) !== null)
                                                -
                                            @else
                                                ?
                                            @endif
                                        @endif
                                    </td>
                                    <td class="sp" style="text-align: center;">
                                        @if(($studentGrades['overall']['grade_type'] ?? null) === true)
                                            @if(($studentGrades['overall']['points'] ?? null) !== null)
                                                {{ $studentGrades['overall']['grade_letter'] }}
                                            @else
                                                ?
                                            @endif
                                        @elseif(($studentGrades['overall']['grade_type'] ?? null) === false)
                                            @if(($studentGrades['overall']['grade_letter'] ?? null) !== null)
                                                {{ $studentGrades['overall']['grade_letter'] }}
                                            @else
                                                -
                                            @endif
                                        @endif
                                    </td>
                                    <td class="sp" style="text-align: center;">
                                        @if($studentGrades['overall']['grade_letter'] == 'NA')
                                            NA
                                        @else
                                        {{ $studentGrades['overall']['grade_over_ten'] ?? '' }}
                                        @endif
                                    </td>
                                @else
                                    @foreach($exams as $exam)
                                        <td class="empty" style="text-align: center;">?</td>
                                    @endforeach
                                    <td class="empty" style="text-align: center;">?</td>
                                    <td class="empty" style="text-align: center;">?</td>
                                    <td class="empty" style="text-align: center;">?</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Total students and signatures only on the last chunk --}}
                @if($loop->last)
                    {{-- Total students --}}
                    <div style="font-size: 9pt; margin-top: 1mm;">
                        <strong>TOTAL NUMBER OF STUDENTS: {{ $sortedStudents->count() }}</strong>
                    </div>

                    {{-- Signature section --}}
                    <table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin-top: 10mm; font-size: 9pt;">
                        <tr>
                            <td width="33%" valign="top" style="text-align: center; font-weight: bold;">
                                <p>Lecturer:</p>
                                <p><strong>{{ $course->lecturer->title }} {{ $course->lecturer->fullname }}</strong></p>
                                <br/><br/>
                                <p>______________________________</p>

                                <br/><br/><br/><br/>

                                Data: {{ \Carbon\Carbon::now()->format('d/m/Y') }} 
                                <!-- 01/01/2026 -->
                            </td>
                            @if($course->assistants->count() > 0)
                                <td width="34%" valign="top" style="text-align: center; font-weight: bold;">
                                    <p>Assistant{{ $course->assistants->count() > 1 ? 's' : '' }}:</p>
                                    @foreach($course->assistants as $assistant)
                                        <p><strong>{{ $assistant->title }} {{ $assistant->fullname }}</strong></p>
                                    @endforeach
                                    <br/><br/>
                                    <p>______________________________</p>
                                </td>
                            @endif
                            <td width="{{ $course->assistants->count() > 0 ? '33' : '50' }}%" valign="top" style="text-align: center; font-weight: bold;">
                                <p>Head of Department</p>
                                <p><strong>{{ $department->head->title }} {{ $department->head->fullname }}</strong></p>
                                <br/><br/>
                                <p>______________________________</p>
                            </td>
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