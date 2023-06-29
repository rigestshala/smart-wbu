@php
    $externalUse = Request::segment(2) == 'curriculums';
    $guestUser = auth()->guest();
@endphp

<x-layout :hideMenu="$externalUse && $guestUser">
<div class="">
    <div class="mt-4 flex flex-col @if($externalUse && $guestUser) w-2/3 justify-center mx-auto @endif">
        <h1 class="text-base font-semibold leading-7 text-gray-900 sm:text-2xl sm:truncate mb-2">{{  $studyProgram->name  }}</h1>
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                  @foreach($semesters as $semesterId)
                    <thead class="bg-gray-200">
                    <tr>
                        <th scope="col" class="w-8 whitespace-nowrap pl-2 py-3.5 text-left text-sm font-semibold text-gray-900">@if($semesterId == 0 ) {{ ucfirst(__('course.electiveSemester')) }} @else {{ ucfirst(__('course.semester')) }} {{ $semesterId }} @endif</th>
                        <th scope="col" class="whitespace-nowrap pl-2 py-3.5 text-left text-sm font-semibold text-gray-900 sm:pl-6 text-center">{{ ucfirst(__('course.code')) }}</th>
                        <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">{{ ucfirst(__('course.name')) }}</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">{{ ucfirst(__('course.type')) }}</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">{{ ucfirst(__('course.credit')) }}</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">ECTS</th>
                    </tr>
                    </thead>
                    @php
                        $courses = $semesterCourses->get($semesterId);
                        $count = 1;
                    @endphp
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @if (!is_null($courses))
                            @foreach($courses as $index => $course)
                                <tr>
                                    <td class="w-8 whitespace-nowrap pl-2 py-2 text-sm text-gray-900">{{ $count++ }}</td>
                                    <td class="whitespace-nowrap pl-2 py-2 text-sm text-gray-900 sm:pl-6 text-center">
                                        <a
                                            href="{{ route('course.versions', ['lang' => app()->getLocale(), 'studyProgram' => $studyProgram->id, 'courseVersion' => $course]) }}"
                                            class="text-blue-700 font-medium hover:underline">{{ $course->code }}</a>
                                    </td>
                                    <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $course->name }}</td>
                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->pivot->type }}</td>
                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->credit }}</td>
                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->ects }}</td>
                                </tr>
                            @endforeach
                        @endif
                        {{-- @php
                            $courses = $electiveCourses->get($semesterId) ?: [];
                        @endphp
                        @if (!is_null($courses))
                            @foreach ($courses as $index => $course)
                                <tr>
                                    <td class="w-8 whitespace-nowrap pl-2 py-2 text-sm text-gray-900">{{ $count++ }}</td>
                                    <td class="whitespace-nowrap pl-2 py-2 text-sm text-gray-900 sm:pl-6 text-center">
                                        <a href="#" class="text-blue-700 font-medium hover:underline ">-</a>
                                    </td>
                                    <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">Elective Course</td>
                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->type }}</td>
                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">-</td>
                                    <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">-</td>
                                </tr>
                            @endforeach
                        @endif --}}
                    </tbody class="mb-6">
                    @endforeach
                </table>
                </div>
            </div>
        </div>
    </div>
    {{-- @endforeach --}}
</div>
</x-layout>
