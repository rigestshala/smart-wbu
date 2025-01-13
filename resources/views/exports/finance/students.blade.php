<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Nr</th>
            <th style="font-weight: bold;">Student ID</th>
            <th style="font-weight: bold;">Name</th>
            <th style="font-weight: bold;">Father Name</th>
            <th style="font-weight: bold;">Surname</th>
            <th style="font-weight: bold;">Email</th>
            <th style="font-weight: bold;">Birthdate</th>
            <th style="font-weight: bold;">Gender</th>
            <th style="font-weight: bold;">Marital Status</th>
            <th style="font-weight: bold;">Program</th>
            <th style="font-weight: bold;">Department</th>
            <th style="font-weight: bold;">Faculty Name</th>
            <th style="font-weight: bold;">Current Year of Study</th>
            <th style="font-weight: bold;">Birth Place District</th>
            <th style="font-weight: bold;">Birth Place Municipality</th>
            <th style="font-weight: bold;">Birth Place City</th>
            <th style="font-weight: bold;">Birth Place Country</th>
            <th style="font-weight: bold;">Citizenship</th>
            <th style="font-weight: bold;">Current Address</th>
            <th style="font-weight: bold;">Personal E-mail</th>
            <th style="font-weight: bold;">High School</th>
            <th style="font-weight: bold;">High School - City</th>
            <th style="font-weight: bold;">High School - Country</th>
            <th style="font-weight: bold;">High School - Avg</th>
            <th style="font-weight: bold;">High School - Avg (VKM)</th>
            <th style="font-weight: bold;">Prev. University</th>
            <th style="font-weight: bold;">Prev. University - City</th>
            <th style="font-weight: bold;">Prev. University - Country</th>
            <th style="font-weight: bold;">Prev. University - Average</th>
            <th style="font-weight: bold;">Registration Date</th>
            <th style="font-weight: bold;">Reg Year</th>
            <th style="font-weight: bold;">Status</th>
            <th style="font-weight: bold;">CGPA</th>
            <th style="font-weight: bold;">Program Fee</th>
            <th style="font-weight: bold;">Scholarship Type</th>
            <th style="font-weight: bold;">Scholarship Percent</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student['id_number'] }}</td>
            <td>{{ $student['name'] }}</td>
            <td>{{ $student['father_name'] }}</td>
            <td>{{ $student['surname'] }}</td>
            <td>{{ $student['email'] }}</td>
            <td>{{ $student['birthdate'] }}</td>
            <td>{{ $student['gender'] }}</td>
            <td>{{ $student['maritial_status'] }}</td>
            <td>{{ $student['program_name'] }}</td>
            <td>{{ $student['department_name'] }}</td>
            <td>{{ $student['faculty_name'] }}</td>
            <td>{{ $student['year_of_study'] }}</td>
            <td>{{ $student['birth_place_district'] }}</td>
            <td>{{ $student['birth_place_municipality'] }}</td>
            <td>{{ $student['birth_place_city'] }}</td>
            <td>{{ $student['birth_place_country'] }}</td>
            <td>{{ $student['citizenship'] }}</td>
            <td>{{ $student['current_address'] }}</td>
            <td>{{ $student['personal_email'] }}</td>
            <td>{{ $student['high_school'] }}</td>
            <td>{{ $student['high_school_city'] }}</td>
            <td>{{ $student['high_school_country'] }}</td>
            <td>{{ $student['high_school_average'] }}</td>
            <td>{{ $student['high_school_average_vkm'] }}</td>
            <td>{{ $student['prev_university_bachelor'] }}</td>
            <td>{{ $student['prev_university_city'] }}</td>
            <td>{{ $student['prev_university_country'] }}</td>
            <td>{{ $student['prev_university_average'] }}</td>
            <td>{{ $student['registration_date'] }}</td>
            <td>{{ $student['registration_year'] }}</td>
            <td>{{ $student['status'] }}</td>
            <td>{{ $student['average'] }}</td>
            <td>{{ $student['program_fee'] }}</td>
            <td>{{ $student['scholarship_type'] }}</td>
            <td>{{ $student['scholarship_percent'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
