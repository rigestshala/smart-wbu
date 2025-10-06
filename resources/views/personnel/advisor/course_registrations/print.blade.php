<img src="{{ resource_path('icons/logo-h.png') }}" alt="Logo" style="width: 100px;">

<h1 style="text-align: center; font-size: 20px; font-weight: bold;">Course Selection Form</h1>

<table style="width: 100%; border-collapse: collapse;" border="1">
    <thead>
        <tr>
            <th colspan="4" style="text-align: center; font-size: 20px; font-weight: bold; border: 1px solid black; padding: 5px;">I. STUDENT INFORMATION</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid black; padding: 5px;">Name:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->first_name }}</td>
            <td style="border: 1px solid black; padding: 5px;">Student ID:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->number }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid black; padding: 5px;">Surname:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->last_name }}</td>
            <td style="border: 1px solid black; padding: 5px;">Study Program:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->studyProgram->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid black; padding: 5px;">Academic Year:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ app('currentSemester')->academicYear->name }}</td>
            <td style="border: 1px solid black; padding: 5px;">Semester:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ app('currentSemester')->name }}</td>
        </tr>   
        <tr>
            <td style="border: 1px solid black; padding: 5px;">Department:</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->studyProgram->department->name }}</td>
            <td style="border: 1px solid black; padding: 5px;">Faculty</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->studyProgram->department->faculty->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid black; padding: 5px;">Phone</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->phone }}</td>
            <td style="border: 1px solid black; padding: 5px;">Email</td>
            <td style="border: 1px solid black; padding: 5px;">{{ $student->email }}</td>
        </tr>
    </tbody>
</table>
<table style="margin-top: 20px; width: 100%; border-collapse: collapse;" border="1">
    <thead>
        <tr>
            <th colspan="5" style="text-align: center; font-weight: bold; border: 1px solid black; padding: 5px; font-size: 20px;">II. SEMESTRAL COURSES</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th style="width: 1cm; border: 1px solid black; padding: 5px;">No.</th>
            <th style="width: 2cm; border: 1px solid black; padding: 5px;">Course Code</th>
            <th style="width: 10cm; border: 1px solid black; padding: 5px;">Course Name</th>
            <th style="width: 1cm; border: 1px solid black; padding: 5px;">Compulsory/Elective</th>
            <th style="width: 1cm; border: 1px solid black; padding: 5px;">ECTS</th>
        </tr>

        @php
            $electiveCdvid = $student->curriculumCourses->groupBy('pivot.semester')->first()
                ->filter(fn($c) => $c->pivot->elective)->pluck('pivot.course_definition_version_id');

            $studentCourses = $student->courses()->with('lecturer')->where('courses.semester_id', app('latestSemester')->id)->where('grades_finalized', false)->get();
        @endphp

        @foreach ($studentCourses as $course)
            <tr>
                <td style="width: 1cm; border: 1px solid black; padding: 5px;">{{ $loop->iteration }}</td>
                <td style="width: 2cm; border: 1px solid black; padding: 5px;">
                    {{ $course->code }} 
                </td>
                <td style="width: 10cm; border: 1px solid black; padding: 5px;">
                    {{ $course->name_en }}
                    @php
                        $studentCourseInstance = \DB::table('student_courses')->where('student_id', $student->id)->where('course_id', $course->id)->first();
                    @endphp
                    
                    @if($studentCourseInstance)
                        <span style="margin-left: 1cm; font-style: italic">
                            &nbsp;&nbsp;
                            @if($studentCourseInstance->repeat_type == 'repeat')
                                ({{ 'R' }})
                            @elseif($studentCourseInstance->repeat_type == 'repeat-exempt')
                                ({{ 'R-ex' }})
                            @endif
                        </span>
                    @endif
                </td>
                <td style="width: 1cm; border: 1px solid black; padding: 5px;">{{ $electiveCdvid->contains($course->version_id) ? 'Elective' : 'Compulsory' }}</td>
                <td style="width: 1cm; border: 1px solid black; padding: 5px;">{{ $course->ects }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="5" style="border: 1px solid black; padding: 5px; text-align: center; font-weight: bold;">Total ECTS: {{ $studentCourses->sum('ects') }}</td>
        </tr>
    </tbody>
</table>

<p style="margin-top: 20px;">In cases when student takes a course for second time, must be specified at status section with “R” as repeated student.</p>    

<table style="margin-top: 20px; width: 100%;">
    <tr>
        <td style="height: 2cm; width: 2cm;">Advisor:</td>
        <td style="height: 2cm; width: 2cm;"></td>
        <td style="height: 2cm; width: 2cm;">Student:</td>
        <td style="height: 2cm; width: 2cm;"></td>
    </tr>
    <tr>
        <td style="height: 2cm; width: 2cm;">Signature:</td>
        <td style="height: 2cm; width: 2cm;"></td>
        <td style="height: 2cm; width: 2cm;">Signature:</td>
        <td style="height: 2cm; width: 2cm;"></td>
    </tr>
    <tr>
        <td style="height: 2cm; width: 2cm;">Date:</td>
        <td style="height: 2cm; width: 2cm;"></td>
        <td style="height: 2cm; width: 2cm;">Date:</td>
        <td style="height: 2cm; width: 2cm;"></td>
    </tr>
</table>