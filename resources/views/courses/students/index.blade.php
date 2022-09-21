<x-layout title="Students">
    <ul>
        @foreach ($courses as $course)
            <li><a href="{{ route('course.students', $course->id) }}" class="hover:text-blue-500">{{ $course->code }}</a></li>
        @endforeach
    </ul>
</x-layout>