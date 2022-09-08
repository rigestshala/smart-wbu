<x-layout title="Admissions">
    <ul>
    @foreach ($courses as $course)
        <li><a href="{{ route('evaluation.show', $course->id) }}" class="hover:text-blue-500">{{ $course->code }}</a></li>
    @endforeach
</ul>
    
</x-layout>