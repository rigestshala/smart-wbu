<x-layout title="Attendance">
    <div class="">
        <div class="flex flex-col">
          <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
              <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                  <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Week No.</th>
                      <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Dates</th>
                      @if ($course->lecture_hour_per_week > 0) 
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Lecture</th>
                      @endif
                      @if ($course->seminar_hour_per_week > 0) 
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Seminar</th>
                      @endif
                      @if ($course->lab_hour_per_week > 0) 
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Lab</th>
                      @endif
                      <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Edit</span>
                      </th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($weeks as $week)
                      <tr class="@if($currentDate > $week->start_date && $currentDate < $week->end_date ) bg-lime-100 @endif">
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $week->order }}</td>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                          <div class="font-medium text-gray-900">{{ $week->start_date->format('d.m.Y') }} - {{ $week->end_date->format('d.m.Y') }}</div>
                        </td>
                        @if ($course->lecture_hour_per_week > 0) 
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <div class="hover:cursor-pointer">
                              <a href="{{ route('print.courseAttendanceList', [$course->id, 'lecture']) }}" target="blank">
                                @svg('icons/pdf', 'h-6 w-6')
                              </a>
                            </div>
                          </td>
                        @endif
                        @if ($course->seminar_hour_per_week > 0) 
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <div class="hover:cursor-pointer">
                              <a href="{{ route('print.courseAttendanceList', [$course->id, 'seminar']) }}" target="blank">
                                @svg('icons/pdf', 'h-6 w-6')
                              </a>
                            </div>
                          </td>
                        @endif
                        @if ($course->lab_hour_per_week > 0) 
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <div class="hover:cursor-pointer">
                              <a href="{{ route('print.courseAttendanceList', [$course->id, 'lab']) }}" target="blank">
                                @svg('icons/pdf', 'h-6 w-6')
                              </a>
                            </div>
                          </td>
                        @endif
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <a href="{{ route('course.attendance.show', [$course->id, $week->id]) }}" class="text-indigo-600 hover:text-indigo-900">Enter Attendance</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
    </div>
</x-layout>