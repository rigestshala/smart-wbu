<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Nr</th>
            <th style="font-weight: bold;">Student ID Number</th>
            <th style="font-weight: bold;">Faculty Name</th>
            <th style="font-weight: bold;">Program Name</th>
            <th style="font-weight: bold;">Current Year of Study</th>
            <th style="font-weight: bold;">Matriculation No</th>
            <th style="font-weight: bold;">Student Name</th>
            <th style="font-weight: bold;">Father Name</th>
            <th style="font-weight: bold;">Student Surname</th>
            <th style="font-weight: bold;">Email</th>
            <th style="font-weight: bold;">Birthdate</th>
            <th style="font-weight: bold;">Gender</th>
            <th style="font-weight: bold;">Maritial Status</th>
            <th style="font-weight: bold;">Birth Place District</th>
            <th style="font-weight: bold;">Birth Place Municipality</th>
            <th style="font-weight: bold;">Birth Place City</th>
            <th style="font-weight: bold;">Birth Place Country</th>
            <th style="font-weight: bold;">Citizenship</th>
            <th style="font-weight: bold;">ID Document Type</th>
            <th style="font-weight: bold;">ID Document No</th>
            <th style="font-weight: bold;">Registration Date</th>
            <th style="font-weight: bold;">Transfer Type</th>
            <th style="font-weight: bold;">Transfer Old Matriculation No</th>
            <th style="font-weight: bold;">Transfer University</th>
            <th style="font-weight: bold;">Status</th>
            <th style="font-weight: bold;">Termination Reason</th>
            <th style="font-weight: bold;">Termination Date</th>
            <th style="font-weight: bold;">Graduation - Thesis Date</th>
            <th style="font-weight: bold;">Graduation - Graduation Date</th>
            <th style="font-weight: bold;">Graduation - Decision Date</th>
            <th style="font-weight: bold;">Graduation - Decision No</th>
            <th style="font-weight: bold;">Graduation - Diploma No</th>
            <th style="font-weight: bold;">Graduation - Diploma Date</th>
            <th style="font-weight: bold;">Diploma Withdrawal</th>
            @foreach ($semesters as $semester)
                <th style="font-weight: bold;">ECTS Comp. ({{ $semester->name }} / {{ $academicYear->name }})</th>
            @endforeach
            <th style="font-weight: bold;">ECTS Completed Overall</th>
            <th style="font-weight: bold;">CGPA</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student['id_number'] }}</td>
            <td>{{ $student['faculty_name'] }}</td>
            <td>{{ $student['program_name'] }}</td>
            <td>{{ $student['year_of_study'] }}</td>
            <td>{{ $student['matriculation_no'] }}</td>
            <td>{{ $student['name'] }}</td>
            <td>{{ $student['father_name'] }}</td>
            <td>{{ $student['surname'] }}</td>
            <td>{{ $student['email'] }}</td>
            <td>{{ $student['birthdate'] }}</td>
            <td>{{ $student['gender'] }}</td>
            <td>{{ $student['maritial_status'] }}</td>
            <td>{{ $student['birth_place_district'] }}</td>
            <td>{{ $student['birth_place_municipality'] }}</td>
            <td>{{ $student['birth_place_city'] }}</td>
            <td>{{ $student['birth_place_country'] }}</td>
            <td>{{ $student['citizenship'] }}</td>
            <td>{{ $student['id_document_type'] }}</td>
            <td>{{ $student['id_document_no'] }}</td>
            <td>{{ $student['registration_date'] }}</td>
            <td>{{ $student['transfer_type'] }}</td>
            <td>{{ $student['transfer_old_matriculation_no'] }}</td>
            <td>{{ $student['transfer_university'] }}</td>
            <td>{{ $student['status'] }}</td>
            <td>{{ $student['termination_reason'] }}</td>
            <td>{{ $student['termination_date'] }}</td>
            <td>{{ $student['graduation_thesis_date'] }}</td>
            <td>{{ $student['graduation_graduation_date'] }}</td>
            <td>{{ $student['graduation_decision_date'] }}</td>
            <td>{{ $student['graduation_decision_no'] }}</td>
            <td>{{ $student['graduation_diploma_no'] }}</td>
            <td>{{ $student['graduation_diploma_date'] }}</td>
            <td>{{ $student['diploma_withdrawal'] }}</td>
            @foreach ($student['semesters'] as $semesterRow)
                <td>test</td>
            @endforeach
            <td>{{ $student['ects_completed'] }}</td>
            <td>{{ $student['average'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
