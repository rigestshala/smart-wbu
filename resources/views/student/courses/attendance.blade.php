<x-layout>
<div>
  @php
    $attendancePercent = $student->getAttendancePercent($course);

    $attendanceRequiredPercent = 0;
    if($student->studyProgram->qualificationLevel === 'Integrated Second Cycle' || $student->studyProgram->type === 'master') {
        $attendanceRequiredPercent = 80;
    } else {
        $attendanceRequiredPercent = 75;
    }

    //$configKey = 'app.attendance_required_percent_' . $student->studyProgram->type;
  @endphp
  <div class="grid grid-cols-1 sm:gap-6 sm:grid-cols-2 xl:grid-cols-3">
    <div class="xl:col-span-2">
      <h1 class="text-xl font-semibold text-gray-900">Attendance</h1>
      <p class="text-sm text-gray-700">Attendance details for <i> <strong>{{ $course->translated_name }}</strong></i>.</p>
    </div>
    <div class="pt-2 sm:pt-3">
      <div class="w-full flex-none bg-gray-200 rounded">
        @if ($attendancePercent >= $attendanceRequiredPercent)
            <div class="bg-lime-400 text-xs font-medium text-green-700 text-center p-2.5 leading-none rounded" style="width: {{ $attendancePercent }}%"> {{ $attendancePercent }}%</div>
        @else
            <div class="bg-[#f5c518] text-xs font-medium text-yellow-700 text-center p-2.5 leading-none rounded" style="width: {{ $attendancePercent }}%"> {{ $attendancePercent }}%</div>
        @endif
      </div>
    </div>
  </div>
  <div class="mt-3 flex flex-col">
    <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
      <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
          <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
              <tr class="divide-x divide-gray-200">
                <th scope="col" class="py-2.5 text-left text-sm font-semibold text-gray-900 sm:pl-6"></th>
                <!-- <th scope="col" class="py-2.5 pl-4 pr-4 text-left text-sm font-semibold text-gray-900 sm:pl-6"></th> -->
                @if ($course->lecture_hour_per_week > 0)
                  <th scope="col" colspan="{{ $course->lecture_hour_per_week }}" class="px-4 py-2.5 text-center text-sm font-semibold border-b text-gray-900">Lecture</th>
                @endif
                @if ($course->seminar_hour_per_week > 0)
                  <th scope="col" colspan="{{ $course->seminar_hour_per_week }}" class="px-4 py-2.5 text-center text-sm font-semibold border-b text-gray-900">Seminar</th>
                @endif
                @if ($course->lab_hour_per_week > 0)
                  <th scope="col" colspan="{{ $course->lab_hour_per_week }}" class="px-4 py-2.5 text-center text-sm font-semibold border-b text-gray-900">Lab</th>
                @endif
                @if ($course->practice_hour_per_week > 0)
                  <th scope="col" colspan="{{ $course->practice_hour_per_week }}" class="px-4 py-2.5 text-center text-sm font-semibold border-b text-gray-900">Practice</th>
                @endif
              </tr>
              <tr class="divide-x divide-gray-200">
                <th scope="col" class="py-2.5 text-left text-sm font-semibold text-gray-900 sm:pl-6">Week</th>
                <!-- <th scope="col" class="py-2.5 pl-4 pr-4 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th> -->
                @if ($course->lecture_hour_per_week > 0)
                  @for ($index = 0; $index < $course->lecture_hour_per_week; $index++)
                    <th scope="col" class="px-4 py-2.5 text-center text-sm font-semibold text-gray-900">{{ $index+1 }} hour</th>
                  @endfor
                @endif
                @if ($course->seminar_hour_per_week > 0)
                  @for ($index = 0; $index < $course->seminar_hour_per_week; $index++)
                    <th scope="col" class="px-4 py-2.5 text-center text-sm font-semibold text-gray-900">{{ $index+1 }} hour</th>
                  @endfor
                @endif
                @if ($course->lab_hour_per_week > 0)
                  @for ($index = 0; $index < $course->lab_hour_per_week; $index++)
                    <th scope="col" class="px-4 py-2.5 text-center text-sm font-semibold text-gray-900">{{ $index+1 }} hour</th>
                  @endfor
                @endif
                @if ($course->practice_hour_per_week > 0)
                  @for ($index = 0; $index < $course->practice_hour_per_week; $index++)
                    <th scope="col" class="px-4 py-2.5 text-center text-sm font-semibold text-gray-900">{{ $index+1 }} hour</th>
                  @endfor
                @endif
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
              @foreach ($weekWithAttendances->sortBy('start_date') as $week) 
                @if (false && $loop->first)
                  @continue
                @endif
                <tr class="divide-x divide-gray-200">
                  <td class="py-2.5 text-sm font-medium text-gray-900 sm:pl-6">
                    {{ $loop->iteration }}
                  </td>
                  {{--
                  <td class="whitespace-nowrap py-2.5 text-sm font-normal text-gray-900 sm:pl-6">
                    {{ $week->start_date->format('d M Y') }} - {{ $week->end_date->format('d M Y') }}
                  </td>
                  --}}
                  @for ($index = 0; $index < $course->lecture_hour_per_week; $index++)
                    <td class="whitespace-nowrap py-2.5 px-4 text-sm text-gray-500" style="text-align: -webkit-center;">
                      @php
                        $attendanceDetail = $week->attendances->pluck('details')->flatten()->first(function ($detail) use ($index) {
                            return $detail->hour_type == 1 && $detail->hour_order == $index + 1;
                        });
                      @endphp
                      @if($week->attendances->isEmpty())
                        (no attendances recorded by lecturer)
                      @elseif ($attendanceDetail)
                          @svg('icons/check', 'w-6 h-6 text-green-500')
                      @else
                          @svg('icons/cross', 'w-6 h-6 text-red-500')
                      @endif
                    </td>
                  @endfor
                  @for ($index = 0; $index < $course->seminar_hour_per_week; $index++)
                    <td class="whitespace-nowrap py-2.5 px-4 text-sm text-gray-500" style="text-align: -webkit-center;">
                      @php
                        $attendanceDetail = $week->attendances->pluck('details')->flatten()->first(function ($detail) use ($index) {
                            return $detail->hour_type == 2 && $detail->hour_order == $index + 1;
                        });
                      @endphp
                      
                      @if($week->attendances->isEmpty())
                        (no attendances recorded by lecturer)
                      @elseif ($attendanceDetail)
                          @svg('icons/check', 'w-6 h-6 text-green-500')
                      @else
                          @svg('icons/cross', 'w-6 h-6 text-red-500')
                      @endif
                    </td>
                  @endfor
                  @for ($index = 0; $index < $course->lab_hour_per_week; $index++)
                    <td class="whitespace-nowrap py-2.5 px-4 text-sm text-gray-500" style="text-align: -webkit-center;">
                      @php
                        $attendanceDetail = $week->attendances->pluck('details')->flatten()->first(function ($detail) use ($index) {
                            return $detail->hour_type == 3 && $detail->hour_order == $index + 1;
                        });
                      @endphp
                      @if($week->attendances->isEmpty())
                        (no attendances recorded by lecturer)
                      @elseif ($attendanceDetail)
                          @svg('icons/check', 'w-6 h-6 text-green-500')
                      @else
                          @svg('icons/cross', 'w-6 h-6 text-red-500')
                      @endif
                    </td>
                  @endfor
                  @for ($index = 0; $index < $course->practice_hour_per_week; $index++)
                    <td class="whitespace-nowrap py-2.5 px-4 text-sm text-gray-500" style="text-align: -webkit-center;">
                      @php
                        $attendanceDetail = $week->attendances->pluck('details')->flatten()->first(function ($detail) use ($index) {
                            return $detail->hour_type == 4 && $detail->hour_order == $index + 1;
                        });
                      @endphp
                      @if($week->attendances->isEmpty())
                        (no attendances recorded by lecturer)
                      @elseif ($attendanceDetail)
                          @svg('icons/check', 'w-6 h-6 text-green-500')
                      @else
                          @svg('icons/cross', 'w-6 h-6 text-red-500')
                      @endif
                    </td>
                  @endfor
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