<table>
    <thead>
    <tr>
        <th style="font-weight: bold;">Nr</th>
        <th style="font-weight: bold;">Number</th>
        <th style="font-weight: bold;">Name</th>
        <th style="font-weight: bold;">Email</th>
        <th style="font-weight: bold;">Personal No</th>
        <th style="font-weight: bold;">Birthdate</th>
        <th style="font-weight: bold;">Birthplace</th>
        <th style="font-weight: bold;">Residence</th>
        <th style="font-weight: bold;">Program</th>
        <th style="font-weight: bold;">Reg. Year</th>
        <th style="font-weight: bold;">Phone</th>
        <th style="font-weight: bold;">City</th>
        <th style="font-weight: bold;">Municipality</th>
        <th style="font-weight: bold;">Street</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($cardApplications as $key => $application )
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $application->student->number }}</td>
            <td>{{ $application->student->first_name }} {{ $application->student->father_name }} {{ $application->student->last_name }}</td>
            <td>{{ $application->student->email }}</td>
            <td>{{ $application->student->id_personal_number }}</td>
            <td>{{ $application->student->birthdate->format('d/m/Y') }}</td>
            <td>{{ $application->student->birthplace_city }}</td>
            <td>{{ $application->student->birthplaceCountry->name }}</td>
            <td>{{ $application->student->studyProgram->name }}</td>
            <td>{{ $application->student->reg_date->format('d/m/Y') }}</td>
            <td>{{ $application->student->phone }}</td>
            <td>{{ $application->city }}</td>
            <td>{{ $application->municipality_unit }}</td>
            <td>{{ $application->street }}</td>
        </tr>
    @endforeach
    </tbody>
</table>