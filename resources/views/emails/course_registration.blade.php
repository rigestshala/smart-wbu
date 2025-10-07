<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Course Registration Approval</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.5;">
    <p>Dear {{ $student->first_name }} {{ $student->last_name }},</p>

    <p>We are pleased to inform you that your course registration has been approved by your advisor.</p>

    <p>Below is a summary of your course registration details:</p>

    <h1 style="text-align: center; font-size: 20px; font-weight: bold;">Course Selection Form</h1>

    <table style="width: 100%; border-collapse: collapse;" border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th colspan="4" style="text-align: center; font-size: 20px; font-weight: bold; border: 1px solid black;">I. STUDENT INFORMATION</th>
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
                <td style="border: 1px solid black; padding: 5px;">Faculty:</td>
                <td style="border: 1px solid black; padding: 5px;">{{ $student->studyProgram->department->faculty->name }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; padding: 5px;">Phone:</td>
                <td style="border: 1px solid black; padding: 5px;">{{ $student->phone }}</td>
                <td style="border: 1px solid black; padding: 5px;">Email:</td>
                <td style="border: 1px solid black; padding: 5px;">{{ $student->email }}</td>
            </tr>
        </tbody>
    </table>

    <table style="margin-top: 20px; width: 100%; border-collapse: collapse;" border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th colspan="5" style="text-align: center; font-weight: bold; font-size: 20px; border: 1px solid black;">II. SEMESTRAL COURSES</th>
            </tr>
            <tr>
                <th style="width: 2%; border: 1px solid black; padding: 5px;">No.</th>
                <th style="width: 15%; border: 1px solid black; padding: 5px;">Course Code</th>
                <th style="width: 55%; border: 1px solid black; padding: 5px;">Course Name</th>
                <th style="width: 15%; border: 1px solid black; padding: 5px;">Compulsory/Elective</th>
                <th style="width: 13%; border: 1px solid black; padding: 5px;">ECTS</th>
            </tr>
        </thead>
        <tbody>
            @php
                $electiveCdvid = $student->curriculumCourses->groupBy('pivot.semester')->first()
                ->filter(fn($c) => $c->pivot->elective)->pluck('pivot.course_definition_version_id');

                $studentCourses = $student->courses()->with('lecturer')->where('courses.semester_id', app('latestSemester')->id)->where('grades_finalized', false)->get();
            @endphp
            @foreach ($studentCourses as $course)
                <tr>
                    <td style="border: 1px solid black; padding: 5px; text-align: center;">{{ $loop->iteration }}</td>
                    <td style="border: 1px solid black; padding: 5px;">{{ $course->code }} - ver {{ $course->version_id }}</td>
                    <td style="border: 1px solid black; padding: 5px;">
                        {{ $course->name_en }}
                        @php
                            $studentCourseInstance = \DB::table('student_courses')
                                ->where('student_id', $student->id)
                                ->where('course_id', $course->id)
                                ->first();
                        @endphp
                        @if($studentCourseInstance)
                            <span style="margin-left: 10px; font-style: italic; color: #555;">
                                @if($studentCourseInstance->repeat_type == 'repeat')
                                    (R)
                                @elseif($studentCourseInstance->repeat_type == 'repeat-exempt')
                                    (R-ex)
                                @endif
                            </span>
                        @endif
                    </td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center;">{{ $electiveCdvid->contains($course->version_id) ? 'Elective' : 'Compulsory' }}</td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center;">{{ $course->ects }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="5" style="border: 1px solid black; padding: 5px; text-align: right; font-weight: bold;">Total ECTS: {{ $studentCourses->sum('ects') }}</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 20px;">
        If you have any questions or require further assistance, please do not hesitate to contact your academic advisor.
    </p>

    <p>Best regards,<br/>
    Smart WBU</p>
</body>
</html>
