<x-layout>
<div>
  <div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
      <h1 class="text-xl font-semibold text-gray-900">Not Registered Students ({{ $notRegisteredStudents->count() }})</h1>
      <p class="mt-1 text-sm text-gray-700">
        For the <span class="font-bold">{{ app('currentSemester')->name_en }}</span> semester
        @if($programLevel)
            and program level <span class="font-bold">{{ ucfirst($programLevel) }}</span> 
        @endif
      </p>
    </div>
    <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
      <a href="{{ route('course_registration.not_registered.export', $programLevel) }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Export</a>
    </div>
  </div>
  <div class="-mx-4 mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
    <table class="min-w-full divide-y divide-gray-300">
      <thead class="bg-gray-50">
        <tr>
          <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Student</th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Advisor</th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Program</th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Year</th>
          {{-- <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th> --}}
          <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
            <span class="sr-only">Edit</span>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
        @forelse($notRegisteredStudents as $student)
          <tr>
            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
              {{ $student->full_name }}
              <dl class="font-normal lg:hidden">
                <dt class="sr-only">Title</dt>
                <dd class="mt-1 truncate text-gray-700">{{ $student->advisor->personnel->full_name_with_title ?? 'No Advisor' }}</dd>
                <dt class="sr-only sm:hidden">Email</dt>
                <dd class="mt-1 truncate text-gray-500 sm:hidden">{{ $student->studyProgram->truncated_name }}</dd>
              </dl>
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $student->advisor->personnel->full_name_with_title ?? 'No Advisor' }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $student->studyProgram->truncated_name }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $student->reg_date->year }}</td>
            {{-- <td class="px-3 py-4 text-sm text-gray-500">
              @if (!$student->can_register) 
                  <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">{{ ucfirst($student->registrationBlocks[0]['status']) }}</span>
              @else
                  <span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-blue-400 border border-blue-400">Can register</span>
              @endif
            </td> --}}
            <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
              @if (!$student->can_register) 
                @php
                  $statuses = array_map('ucfirst', array_column($student->registrationBlocks, 'status'));
                  $cleanedStatuses = array_map(function($status) {
                      return str_replace('problem', '', $status);
                  }, $statuses);

                  $combinedStatus = implode('/', array_map('trim', $cleanedStatuses));
                @endphp

                <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400 whitespace-nowrap">
                    {{ $combinedStatus }}
                </span>
              @else
                <span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-blue-400 border border-blue-400 whitespace-nowrap">Can Register</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
              <td colspan="7" class="py-4 pl-4 pr-3 text-sm text-gray-700 text-center">
                  No students found who are not registered yet.
              </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
</x-layout>
