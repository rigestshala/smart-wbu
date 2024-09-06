<table>
    <thead>
    <tr>
        <th style="font-weight: bold;">Nr</th>
        <th style="font-weight: bold;">Name</th>
        <th style="font-weight: bold;">Bedër Email</th>
        <th style="font-weight: bold;">Personal Email</th>
        <th style="font-weight: bold;">Phone</th>
        <th style="font-weight: bold;">Gender</th>
        <th style="font-weight: bold;">Status</th>
        <th style="font-weight: bold;">Birthdate</th>
        <th style="font-weight: bold;">Birth City</th>
        <th style="font-weight: bold;">Birth Place</th>
        <th style="font-weight: bold;">Citizenship</th>
        <th style="font-weight: bold;">Faculty</th>
        <th style="font-weight: bold;">Department</th>
        <th style="font-weight: bold;">Program</th>
        <th style="font-weight: bold;">Program Fee</th>
        <th style="font-weight: bold;">Shcolarship</th>
        <th style="font-weight: bold;">Shcolarship Percent</th>
        <th style="font-weight: bold;">Shcolarship Amount</th>
        <th style="font-weight: bold;">To Be Paid</th>
        <th style="font-weight: bold;">Reg. Date</th>
        <th style="font-weight: bold;">High School</th>
        <th style="font-weight: bold;">High School City</th>
        <th style="font-weight: bold;">High School Average</th>
        <th style="font-weight: bold;">Prev. University</th>
        <th style="font-weight: bold;">Prev. Uni. Program</th>
        <th style="font-weight: bold;">Prev. Uni. City</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($students as $student )
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->first_name }} {{ $student->father_name }} {{ $student->last_name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->personal_email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->gender ? 'Mashkull' : 'Femër' }}</td>
            <td>{{ $student->marital_status ? 'I/E Martuar' : 'Beqar/e' }}</td>
            <td>{{ $student->birthdate->format('d/m/Y') }}</td>
            <td>{{ $student->birthplace_city }}</td>
            <td>{{ $student->birthplaceCountry->name }}</td>
            <td>{{ $student->nationality->nationality_sh }}</td>
            <td>{{ $student->studyProgram->department->faculty->name }}</td>
            <td>{{ $student->studyProgram->department->name }}</td>
            <td>{{ $student->studyProgram->name }}</td>
            <td>{{ $student->program_fee }}</td>
            <td>{{ $student->scholarship?->name }}</td>
            <td>{{ $student->scholarship_percent }}%</td>
            <td>{{ $student->scholarship_amount }}</td>
            <td>{{ $student->calculated_fee }}</td>
            <td>{{ $student->reg_date->format('d/m/Y') }}</td>
            <td>{{ $student->highSchool->school_name }}</td>
            <td>{{ $student->highSchool->school_city }}</td>
            <td>{{ $student->highSchool->average }}</td>
            <td>{{ $student->previousUniversity?->name }}</td>
            <td>{{ $student->previousUniversity?->program }}</td>
            <td>{{ $student->previousUniversity?->city }}</td>
        </tr>
    @endforeach
    </tbody>
</table>