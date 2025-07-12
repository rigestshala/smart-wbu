<x-layout>
<div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Semester Courses</h1>
        <p class="text-sm text-gray-700">All semester courses in your department.</p>
      </div>
      {{-- <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <a href="#" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Grade Statistics</a>
      </div> --}}
    </div>
    <div class="mt-2 overflow-hidden overflow-x-auto shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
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
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
            {{-- <th scope="col" class="hidden relative py-3.5 pl-3 pr-4 sm:pr-6 sm:table-cell">
              <span class="sr-only">Edit</span>
            </th> --}}
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($semesterCourses as $course)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 text-sm text-gray-800 sm:pl-4">{{ $loop->iteration }}</td>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium sm:pl-6">
                  <a href="{{ route('dep_head.course.show', $course) }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">{{ $course->code }} - {{ $course->section_order }}</a>
                </td>
                <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->truncated_name }}</td>
                <td class="whitespace-nowrap px-3 text-sm text-gray-500">
                    <div class="font-medium text-gray-900">{{ $course->lecturer?->fullname }}</div>
                    <div class="text-gray-500">Assistant: <span class="text-gray-700">{{ $course->assistant ? $course->assistant->fullname : "----- -----"   }}</span></div>
                </td>
              <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $course->students->count() }}</td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->syllabus_locked)
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Finalized</span>
                  @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">Not Finalized</span>
                @endif
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->is_locked)
                  <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Finalized</span>
                @else
                  <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">Not Finalized</span>
                @endif
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->is_sealed)
                  <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Finished</span>
                @else
                  <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">Not Finished</span>
                @endif
              </td>
              {{-- <td class="hidden whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 sm:table-cell">
                <a href="{{ route('dep_head.course.show', $course) }}" class="text-indigo-600 hover:text-indigo-900">Details<span class="sr-only">, Lindsay Walton</span></a>
              </td> --}}
            </tr>
            @endforeach
        </tbody>
      </table>
    </div>
</div>
</x-layout>