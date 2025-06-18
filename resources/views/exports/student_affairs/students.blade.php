<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Nr</th>
            <th style="font-weight: bold;">Student ID Number</th>
            <th style="font-weight: bold;">Faculty Name</th>
            <th style="font-weight: bold;">Program Name</th>
            <th style="font-weight: bold;">Current Year of Study</th>
            <th style="font-weight: bold;">Matricullation No</th>
            <th style="font-weight: bold;">Matricullation Register No</th>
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
            <th style="font-weight: bold;">Current Address</th>
            <th style="font-weight: bold;">Mobile Phone</th>
            <th style="font-weight: bold;">Personal E-mail</th>
            {{-- <th style="font-weight: bold;">Languages</th> --}}
            <th style="font-weight: bold;">Prev. High School</th>
            <th style="font-weight: bold;">Prev. High School - Matriculation No</th>
            <th style="font-weight: bold;">Prev. High School - Diploma No</th>
            <th style="font-weight: bold;">Prev. High School - Graduation date</th>
            <th style="font-weight: bold;">Prev. High School - City</th>
            <th style="font-weight: bold;">Prev. High School - Country</th>
            <th style="font-weight: bold;">Prev. High School - Average</th>
            <th style="font-weight: bold;">Prev. High School - Average (VKM)</th>
            <th style="font-weight: bold;">Prev. University</th>
            <th style="font-weight: bold;">Prev. University - Matriculation No</th>
            <th style="font-weight: bold;">Prev. University - Diploma No</th>
            <th style="font-weight: bold;">Prev. University - Graduation Date</th>
            <th style="font-weight: bold;">Prev. University - City</th>
            <th style="font-weight: bold;">Prev. University - Country</th>
            <th style="font-weight: bold;">Prev. University - Average</th>
            <th style="font-weight: bold;">ID Document Type</th>
            <th style="font-weight: bold;">ID Document No</th>
            <th style="font-weight: bold;">Registration Date</th>
            <th style="font-weight: bold;">Transfer Type</th>
            <th style="font-weight: bold;">Transfer Old Matricullation No</th>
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
            <th style="font-weight: bold;">Graduation - Diploma Register No</th>
            <th style="font-weight: bold;">Diploma Withdrawal</th>
            <th style="font-weight: bold;">ECTS Completed</th>
            <th style="font-weight: bold;">CGPA</th>
            <th style="font-weight: bold;">Program Fee</th>
            <th style="font-weight: bold;">Scholarship Percent</th>
            <th style="font-weight: bold;">Scholarship Type</th>
            <th style="font-weight: bold;">To Be Paid</th>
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
            <td>{{ $student['matriculation_register_no'] }}</td>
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
            <td>{{ $student['current_address'] }}</td>
            <td>{{ $student['mobile_phone'] }}</td>
            <td>{{ $student['personal_email'] }}</td>
            {{-- <td>{{ $student['languages'] }}</td> --}}
            <td>{{ $student['high_school'] }}</td>
            <td>{{ $student['high_school_matriculation_no'] }}</td>
            <td>{{ $student['high_school_diploma_no'] }}</td>
            <td>{{ $student['high_school_graduation_date'] }}</td>
            <td>{{ $student['high_school_city'] }}</td>
            <td>{{ $student['high_school_country'] }}</td>
            <td>{{ $student['high_school_average'] }}</td>
            <td>{{ $student['high_school_average_vkm'] }}</td>
            <td>{{ $student['prev_university_bachelor'] }}</td>
            <td>{{ $student['prev_university_matriculation_no'] }}</td>
            <td>{{ $student['prev_university_diploma_no'] }}</td>
            <td>{{ $student['prev_university_graduation_date'] }}</td>
            <td>{{ $student['prev_university_city'] }}</td>
            <td>{{ $student['prev_university_country'] }}</td>
            <td>{{ $student['prev_university_average'] }}</td>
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
            <td>{{ $student['graduation_diploma_register_no'] }}</td>
            <td>{{ $student['diploma_withdrawal'] }}</td>
            <td>{{ $student['ects_completed'] }}</td>
            <td>{{ $student['average'] }}</td>
            <td>{{ $student['program_fee'] }}</td>
            <td>{{ $student['scholarship_percent'] }}</td>
            <td>{{ $student['scholarship_type'] }}</td>
            <td>{{ $student['to_be_paid'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
