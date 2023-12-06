<x-layout>
<div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Courses</h1>
        <p class="text-sm text-gray-700">A list of all courses in your department including their code, name, lecturer and status.</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <a href="{{ route('dep_head.grades.statistics') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Grade Statistics</a>
      </div>
    </div>
    <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 text-left text-sm font-semibold text-gray-900 sm:pl-4">No</th>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Name</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Lecturer</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Students</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Syllabus</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Evaluation</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Grades</th>
            <th scope="col" class="hidden relative py-3.5 pl-3 pr-4 sm:pr-6 sm:table-cell">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($semesterCourses as $course)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 text-sm text-gray-800 sm:pl-4">{{ $loop->iteration }}</td>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $course->code }} - {{ $course->section_order }}</td>
                <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->name }}</td>
                <td class="whitespace-nowrap px-3 text-sm text-gray-500">
                    <div class="font-medium text-gray-900">{{ $course->lecturer->fullname }}</div>
                    <div class="text-gray-500">Assistant: <span class="text-gray-700">{{ $course->assistant ? $course->assistant->fullname : "----- -----"   }}</span></div>
                </td>
              <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $course->students->count() }}</td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->syllabusEn?->is_locked && $course->syllabusAlb?->is_locked)
                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                        <svg class="h-1.5 w-1.5 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                        <circle cx="3" cy="3" r="3" />
                        </svg>
                        Finalized
                    </span>
                @else
                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                        <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                            <circle cx="3" cy="3" r="3" />
                        </svg>
                        Not Finalized
                    </span>
                @endif
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->grades_finalized)
                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                        <svg class="h-1.5 w-1.5 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                        <circle cx="3" cy="3" r="3" />
                        </svg>
                        Finalized
                    </span>
                @else
                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                        <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                            <circle cx="3" cy="3" r="3" />
                        </svg>
                        Not Finalized
                    </span>
                @endif
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->grades_finalized)
                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                        <svg class="h-1.5 w-1.5 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                        <circle cx="3" cy="3" r="3" />
                        </svg>
                        Finalized
                    </span>
                @else
                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                        <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                            <circle cx="3" cy="3" r="3" />
                        </svg>
                        Not Finalized
                    </span>
                @endif
              </td>
              <td class="hidden whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 sm:table-cell">
                <a href="#" class="text-indigo-600 hover:text-indigo-900">Details<span class="sr-only">, Lindsay Walton</span></a>
              </td>
            </tr>
            @endforeach
        </tbody>
      </table>
    </div>
</div>
</x-layout>