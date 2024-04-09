<x-layout>
<div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Current semester summary</h1>
        <p class="mt-0 text-sm text-gray-700">A list of all courses including their attendance and grade.</p>
      </div>
    </div>
    <div class="-mx-4 mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Attendance</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Points</th>
            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($student->semester_courses as $course)
                @php
                    $attendancePercent = $student->getAttendancePercent($course);
                    $truncatedName = \Str::limit($course->translated_name, 30);
                @endphp
                <tr>
                    <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                    {{ $course->code }} - {{ $course->section_order }}
                    <dl class="font-normal lg:hidden">
                        <dt class="sr-only">Title</dt>
                        <dd class="mt-1 truncate text-gray-700">{{ $truncatedName }}</dd>
                        <dt class="sr-only sm:hidden">Email</dt>
                        <dd class="mt-1 truncate text-gray-500 sm:hidden">
                            <div class="w-full flex-none bg-gray-200 rounded">
                                @if ($attendancePercent >= config($configKey))
                                    <div class="bg-lime-400 text-xs font-medium text-green-700 text-center p-1 leading-none rounded" style="width: {{ $attendancePercent }}%"> {{ $attendancePercent }}%</div>
                                @else
                                    <div class="bg-[#f5c518] text-xs font-medium text-yellow-700 text-center p-1 leading-none rounded" style="width: {{ $attendancePercent }}%"> {{ $attendancePercent }}%</div>
                                @endif
                            </div>
                        </dd>
                    </dl>
                    </td>
                    <td class="hidden py-4 text-sm text-gray-500 lg:table-cell">{{ $truncatedName }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">
                        <div class="w-full flex-none bg-gray-200 rounded">
                            @if ($attendancePercent >= config($configKey))
                                <div class="bg-lime-400 text-xs font-medium text-green-700 text-center p-2.5 leading-none rounded" style="width: {{ $attendancePercent }}%"> {{ $attendancePercent }}%</div>
                            @else
                                <div class="bg-[#f5c518] text-xs font-medium text-yellow-700 text-center p-2.5 leading-none rounded" style="width: {{ $attendancePercent }}%"> {{ $attendancePercent }}%</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-3 py-4 text-sm text-gray-500">76/100</td>
                    <td class="py-4 pl-3 pr-4 text-right font-medium sm:pr-6">
                        <p class="text-gray-700">B+</p>
                    </td>
                </tr>
            @endforeach
        </tbody>
      </table>
    </div>
</div>
</x-layout>