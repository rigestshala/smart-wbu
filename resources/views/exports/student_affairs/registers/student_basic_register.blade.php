{{-- @php
    $rows = [];

    $students = \App\Models\Student::limit(10)->get();

    foreach($students as $index=>$student){
        $rows[] = getStudent($index, $student);
    }
    

    function getStudent($index, $student){
        
    }

@endphp  --}}


<table>
    <thead>
        <tr>
            <td>Te dhenat e programit<td>
        </tr>
        <tr>
            @foreach($rows[0] as $column)
                <td>{{ $column['label'] }}</td>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $row)
            <tr>
                @foreach($row as $column)
                    <td>{{ $column['value'] }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

