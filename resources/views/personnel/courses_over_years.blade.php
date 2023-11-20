<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
</head>
<body>
    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Personnel Name</th>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Semester</th>
            <th>Role</th>
            <th>Year</th>
        </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $course->personnel->firstWhere('id', $personnel->id)->fullname }}</td>
                <td>{{ $course->code }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->semester->name }}</td>
                <td @if ( $course->personnel_role != 'lecturer' ) style="background-color:yellow;" @endif>{{ $course->personnel_role }}</td>
                <td>{{ $course->semester->academicYear->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>