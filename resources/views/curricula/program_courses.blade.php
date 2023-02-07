<x-layout :title="'Course List for ' . $studyProgram->name">
<div class="">
    {{-- <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900"> </h1>
        <p class="mt-2 text-sm text-gray-700">A table of placeholder stock market data that does not make any sense.</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Export</button>
      </div>
    </div> --}}
    {{-- @foreach($semesters as $semester) --}}
    <div class="mt-8 flex flex-col">
        {{-- <div>@if($semester == 0 ) Elective Semester @else Semester {{ $semester }} @endif</div> --}}
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                  @foreach($semesters as $semesterId)
                    <thead class="bg-gray-200">
                    <tr>
                        <th scope="col" class="w-8 whitespace-nowrap pl-2 py-3.5 text-left text-sm font-semibold text-gray-900">@if($semesterId == 0 ) Elective Sem @else Semester {{ $semesterId }} @endif</th>
                        <th scope="col" class="whitespace-nowrap pl-2 py-3.5 text-left text-sm font-semibold text-gray-900 sm:pl-6 text-center">Code</th>
                        {{-- <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Year</th> --}}
                        <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Group</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Credit</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">ECTS</th>
                    </tr>
                    </thead>
                    @php
                        $courses = $semesterCourses->get($semesterId);
                        $count = 1;
                    @endphp
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($courses as $index => $course)
                            <tr>
                                <td class="w-8 whitespace-nowrap pl-2 py-2 text-sm text-gray-900">{{ $count++ }}</td>
                                <td class="whitespace-nowrap pl-2 py-2 text-sm text-gray-900 sm:pl-6 text-center">
                                    <a 
                                        href="{{ route('course.versions', ['studyProgram' => $studyProgram->id, 'id' => $course->id]) }}"
                                        class="text-blue-700 font-medium hover:underline">{{ $course->code }}</a> 
                                </td>
                                {{-- <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">Chase &amp; Co.</td> --}}
                                <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->pivot->type }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->credit }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->ects }}</td>
                            </tr>   
                            {{-- @endif --}}
                        @endforeach
                        @php
                            $courses = $electiveCourses->get($semesterId) ?: [];
                        @endphp
                        @foreach ($courses as $index => $course)
                            <tr>
                                <td class="w-8 whitespace-nowrap pl-2 py-2 text-sm text-gray-900">{{ $count++ }}</td>
                                <td class="whitespace-nowrap pl-2 py-2 text-sm text-gray-900 sm:pl-6 text-center">
                                    <a href="#" class="text-blue-700 font-medium hover:underline ">-</a> 
                                </td>
                                {{-- <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">Chase &amp; Co.</td> --}}
                                <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">Elective Course</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->type }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">-</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">-</td>
                            </tr>   
                            {{-- @endif --}}
                        @endforeach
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