<x-mail::message>
# Courses Without Students

This is to inform you that there are no students enrolled in the following courses for the current semester (**{{ app('currentSemester')->name_en }}**):

@foreach($courses as $course)
- **{{ $course->code }} - {{ $course->section_order }}** {{ $course->name }} **Lecturer:** {{ $course->lecturer?->fullname }}
@endforeach

Please take necessary actions for these courses.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> 

