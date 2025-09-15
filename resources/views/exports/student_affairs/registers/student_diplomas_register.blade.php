<table>
    <thead>
        <tr>
            <td colspan="6">2. Emërtimi i IAL: Universiteti WESTERN BALKANS<td>
        </tr>
        <tr>
            <td colspan="6">3. Emërtimi i Njësisë Kryesore: {{ $program->department->faculty->name }}</td>
        </tr>
        <tr>
            <td colspan="6">4. Emërtimi i Programit të Studimit: {{ $program->name }}</td>
        </tr>
        <tr>
            <td colspan="6">5. Cikli i studimeve: {{ $program->type === 'bachelor' ? 'Cikli I' : 'Cikli II' }}</td>
        </tr>
        <tr>
            <td colspan="6">6. Lloji i Programit të Studimit: {{ $program->type }}</td>
        </tr>
        <tr>
            <td colspan="6">7. Forma e Studimit: Kohë e Plotë</td>
        </tr>
        <tr>
            <td colspan="6">8. Nr. i regjistrit themeltar: no info</td>
        </tr>
        <tr>
            @foreach($rows[0] as $column)
                <td>{{ $column['index'] }} {{ $column['label'] }}</td>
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

