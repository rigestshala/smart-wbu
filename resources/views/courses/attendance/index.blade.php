<x-layout>
    <div>
      <div class="sm:flex items-center justify-between">
        <div>
          <h1 class="text-xl font-semibold text-gray-900">Attendance for {{ $course->code }} - {{ $course->section_order }}</h1>
          <p class="mb-2 text-sm text-gray-700">
            <span class="hidden sm:inline">Add or update student attendances for</span> 
            <strong>{{ $course->translated_name }}</strong>.
          </p>
        </div>

        
        <div x-data="{ isOpen: false }" class="mb-2 sm:mb-0">
          {{-- 
          <div class="relative inline-block">
            <div>
              <button @click="isOpen = !isOpen" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                  Quick links
                  <svg x-show="!isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                  </svg>
                  <svg x-show="isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M12.707 8.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4z" clip-rule="evenodd" />
                  </svg>
              </button>
            </div>
          
            <!-- Dropdown menu -->
              <div x-show="isOpen" @click.away="isOpen = false" class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div class="py-1" role="none">
                  <a href="{{ route('course.syllabus.show', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Syllabus</a>
                  <a href="{{ route('course.students', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Students</a>
                  <a href="{{ route('course.exam.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Exams</a>
                  <a href="{{ route('course.grade.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a>
                </div>
              </div>
          </div>
          --}}
        </div>
      </div>

      <div class="flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
              <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                  <tr>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Week No.</th>
                    {{--
                      <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Dates</th>
                    --}}
                      <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Status</th>
                    @foreach ($hourTypes as $hourType)
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ ucFirst($hourType) }}</th>
                    @endforeach
                    @if (count($hourTypes) > 1)
                        <th scope="col" class="px-3 py-3.5 text-center text-sm font-semibold text-gray-900">
                          {{ implode(' & ', array_map('ucfirst', $hourTypes)) }}
                        </th>

                        <th scope="col" class="px-3 py-3.5 text-center text-sm font-semibold text-gray-900">
                          Single hour
                        </th>
                    @endif
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                      <span class="sr-only"></span>
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                  @foreach($weeks as $week)
                    <tr class="@if($currentDate > $week->start_date && $currentDate < $week->end_date ) bg-yellow-100 @endif">
                      <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        {{ $week->order }} 
                        @if($currentDate > $week->start_date && $currentDate < $week->end_date ) 
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">current week</span>
                        @endif
                      </td>
                      <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                        {{-- 
                          <div class="font-base text-gray-900"> from <span class="font-medium">{{ $week->start_date->format('d-m-Y') }}</span> to <span class="font-medium">{{ $week->end_date->format('d-m-Y') }}</span></div>
                        --}}
                        @if($attendances->where('week_id', $week->id)->count() > 0)
                          <div class="font-base text-gray-900">Attendances last updated on <span class="font-medium">{{ $attendances->where('week_id', $week->id)->last()?->updated_at?->format('d-m-Y') ?? 'N/A'}}</span></div>
                        @else
                          <div class="font-base text-gray-900">No attendances found</div>
                        @endif
                      </td>
                      @foreach ($hourTypes as $hourType)
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                          <div class="hover:cursor-pointer">
                            <a href="{{ route('print.courseAttendanceList', [$course->id, $hourType]) }}" target="blank">
                                @svg('icons/pdf', 'h-6 w-6 text-blue-500')
                            </a>
                          </div>
                        </td>
                      @endforeach
                      @if (count($hourTypes) > 1)
                        <td class="whitespace-nowrap text-center pl-3 py-4 text-sm text-gray-500 justify-center items-center">
                          <div class="hover:cursor-pointer flex justify-center items-center">
                            <a href="{{ route('print.courseAttendanceListCombined', $course->id) }}" target="blank">
                              <img src="{{ asset('images/sheet.png') }}" alt="img" class="h-6 w-6"> 
                            </a>
                          </div>
                        </td>

                        <td class="whitespace-nowrap text-center pl-3 py-4 text-sm text-gray-500 justify-center items-center">
                          <div class="hover:cursor-pointer flex justify-center items-center">
                            <a href="{{ route('print.courseAttendanceListSingle', $course->id) }}" target="blank">
                              <img src="{{ asset('images/sheet.png') }}" alt="img" class="h-6 w-6"> 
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