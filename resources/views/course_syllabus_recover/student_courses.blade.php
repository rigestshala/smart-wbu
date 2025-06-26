<x-layout>
<div class="">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto flex justify-between">
            <h1 class="text-xl font-semibold text-gray-900">{{ $student->full_name }} courses ({{ $courses->count() }})</h1>
            {{-- <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p> --}}
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <div class="flex items-center gap-2">
                <div x-data="{ isOpen: false }" class="text-right">
                    <div class="relative inline-block">
                        <div>
                            <button @click="isOpen = !isOpen" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                Course Desc
                                <svg x-show="!isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                                <svg x-show="isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M12.707 8.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>

                        <!-- Dropdown menu -->
                        <div x-show="isOpen" @click.away="isOpen = false" class="absolute right-0 z-10 mt-2 w-28 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                            <div class="py-1" role="none">
                                <a href="{{ route('print.courseDesc', ['lang' => 'sq', 'student' => $student->id]) }}" 
                                    target="_blank" 
                                    class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" 
                                    role="menuitem" 
                                    tabindex="-1" 
                                    id="menu-item-0">
                                    Shqip
                                </a>
                                <a href="{{ route('print.courseDesc', ['lang' => 'en', 'student' => $student->id]) }}" 
                                    target="_blank" 
                                    class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" 
                                    role="menuitem" 
                                    tabindex="-1" 
                                    id="menu-item-1">
                                    English
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="-mx-4 mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
        <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
            <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Lecturer</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Semester</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Syllabus</th>
            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                <span class="sr-only">View all</span>
            </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($courses as $course)
            <tr>
                <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                    {{-- {{ $course->code }} - {{ $course->section_order }} --}}
                    <a href="{{ route('course_syllabus_recover.course.edit', $course->id) }}" target="blank" class="text-indigo-600 hover:text-indigo-900 hover:underline">{{ $course->code }} - {{ $course->section_order }}</a>
                    <dl class="font-normal lg:hidden">
                    <dt class="sr-only">Title</dt>
                    <dd class="mt-1 truncate text-gray-700">{{ $course->truncated_name }}</dd>
                    <dt class="sr-only sm:hidden">Email</dt>
                    <dd class="mt-1 truncate text-gray-500 sm:hidden">{{ $course->lecturer->fullName }}</dd>
                    </dl>
                </td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $course->truncated_name }}</td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->lecturer->fullName }}</td>
                <td class="px-3 py-4 text-sm text-gray-500">
                    {{ $course->semester->name }} ({{ $course->semester->academicYear->name }})
                </td>
                <td class="px-3 py-4 text-sm text-gray-500">
                    @foreach ($course->syllabus_status as $status)
                        @if ($status !== 'ok')
                            <div class="text-red-600">{{ $status }}</div>
                        @else
                            <div class="text-green-600">Syllabus is complete ✅</div>
                        @endif
                    @endforeach
                </td>
                <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                    {{-- <a href="{{ route('course_syllabus_recover.course.edit', $course->id) }}" class="text-indigo-600 hover:text-indigo-900">View all<span class="sr-only">, Lindsay Walton</span></a> --}}
                    <a href="{{ route('course_syllabus_recover.coursesByVersion', $course->version_id) }}" target="blank" class="text-indigo-600 hover:text-indigo-900">View all<span class="sr-only">, Lindsay Walton</span></a>
                </td>
            </tr>
            @endforeach
        </tbody>
        </table>
    </div>
</div>
</x-layout>