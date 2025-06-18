<table>
    <thead>
        <tr>
            <th>Semester</th>
            <th>Code</th>
            <th>Name</th>
            <th>Year</th>
            <th>Language</th>
            <th>Type</th>
            <th>Lect. Hours</th>
            <th>Sem. Hours</th>
            <th>Lab. Hours</th>
            <th>Credit</th>
            <th>ECTS</th>
        </tr>
    </thead>
    <tbody>
        @foreach($semesters as $semesterId)
            @php
                $courses = $semesterCourses->get($semesterId);
                $totalLectureHours = 0;
                $totalSeminarHours = 0;
                $totalLabHours = 0;
                $totalCredits = 0;
                $totalEcts = 0;
            @endphp

            @if ($courses)
                @foreach($courses as $course)
                    @php
                        $totalLectureHours += 15 * $course->lecture_hour_per_week;
                        $totalSeminarHours += 15 * $course->seminar_hour_per_week;
                        $totalLabHours += 15 * $course->lab_hour_per_week;
                        $totalCredits += $course->credit;
                        $totalEcts += $course->ects;
                    @endphp
                    <tr>
                        <td>{{ $semesterId == 0 ? 'Me zgjedhje' : 'Semester ' . $semesterId }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->start_year }}</td>
                        <td>{{ $program->languages->first()->name_sh }}</td>
                        <td>{{ $course->pivot->type }}</td>
                        <td>{{ 15 * $course->lecture_hour_per_week }}</td>
                        <td>{{ 15 * $course->seminar_hour_per_week }}</td>
                        <td>{{ 15 * $course->lab_hour_per_week }}</td>
                        <td>{{ $course->credit }}</td>
                        <td>{{ $course->ects }}</td>
                    </tr>
                @endforeach
                @foreach(($electives[$semesterId] ?? []) as $elective)
                    <tr>
                        <td>{{ $loop->index + count($courses) + 1 }}</td>
                        <td>{{ $locale == 'sq' ? 'Lëndë me zgjedhje' : 'Elective Course' }}</td>
                        <td>&mdash;</td>
                        <td>&mdash;</td>
                        <td>Shqip</td>
                        <td>{{ $elective->type }}</td>
                        <td>&mdash;</td>
                        <td>&mdash;</td>
                        <td>&mdash;</td>
                        <td>&mdash;</td>
                        <td>{{ number_format((30 - $totalEcts) / count($electives[$semesterId]), 2) }}</td>
                    </tr>
                @endforeach

                @if ($semesterId != 0)
                    <tr>
                        <th colspan="6" style="text-align: right;">Total:</th>
                        <td>{{ $totalLectureHours }}</td>
                        <td>{{ $totalSeminarHours }}</td>
                        <td>{{ $totalLabHours }}</td>
                        <td>{{ $totalCredits }}</td>
                        <td>{{ count($electives) > 0 ? 30 : $totalEcts }}</td>
                    </tr>
                @endif
            @endif

            <tr><td colspan="11"></td></tr>
            <tr><td colspan="11"></td></tr>
        @endforeach
    </tbody>
</table>
