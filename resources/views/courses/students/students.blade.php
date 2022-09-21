<x-layout title="Students">
    <ul>
        @foreach ($course->students as $student)
            <li>{{ $student->student_id }}</li>
        @endforeach
    </ul>
</x-layout>