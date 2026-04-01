<x-layout>
<div x-data="main()" x-cloak data-course-id="{{ $course->id }}">
@if ($course->exams->isNotEmpty())
    <form action="{{ route('course.exam.update', $course->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Evaluation for {{ $course->code }} - {{ $course->section_order }}</h1>
                <p class="hidden sm:block text-sm text-gray-700">A list of all components needing evaluation for <strong>{{ $course->translated_name }}</strong>.</p>
            </div>
            <div class="flex items-center mb-2 sm:mb-0">
                <div x-data="{ isOpen: false }" class="text-right">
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
                          <a href="{{ route('course.attendance.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Attendance</a>
                          <a href="{{ route('course.students', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Students</a>
                          {{-- <a href="{{ route('course.grade.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a> --}}
                        </div>
                      </div>
                    </div>
                </div>
                <div class="sm:flex-none ml-2">
                    <button type="submit" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-4 py-2 text-center">Save changes</button>
                </div>
            </div>
        </div>
        @if ($errors->any())
            <div class="flex items-center p-3 mb-3 mt-1 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
                <ul class="list-disc list-inside">
                        <!-- <li class="font-medium">Ju lutem sigurohuni që të gjitha fushat e kerkuara (<span class="text-red-600">*</span>) të jenë plotësuar për çdo provim. Kontrolloni fushat me border te kuq.</li> -->
                        <li class="font-medium">Please ensure all required fields (<span class="text-red-600">*</span>) are filled out for each component. Check the fields marked with a red border.</li>
                </ul>
            </div>
        @endif
        <div class="mt-1 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                            <tr class="divide-x divide-gray-200">
                                <th scope="col" class="py-3.5 px-2 text-center text-xs font-semibold text-gray-900">No</th>
                                <th scope="col" class="py-3.5 text-center text-xs font-semibold text-gray-900">Component</th>
                                <th scope="col" class="py-3.5 text-center text-xs font-semibold text-gray-900">Name</th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Date<span class="text-red-600 text-sm">*</span></th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Time<span class="text-red-600 text-sm">*</span></th>
                                {{-- <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Place<span class="text-red-600 text-sm">*</span></th> --}}
                                {{-- <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Observer</th> --}}
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Percent</th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Grades</th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Grades Status</th>
                                    @if(false)
                                    <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Max. Points<span class="text-red-600 text-sm">*</span></th>
                                    @endif
                                @can('department_coordinator')
                                <th scope="col" class="py-3.5 pl-4 pr-1 text-center text-xs font-semibold text-gray-900"></th>
                                <th scope="col" class="py-3.5 pl-4 pr-1 text-center text-xs font-semibold text-gray-900"></th>
                                @endcan
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($exams as $exam)

                                    @php
                                        if(!in_array($exam->type, ['midterm', 'final'])) {
                                            $studentCount = $courseRegistrations
                                                ->where('repeat_type', '<>', 'repeat-exempt')
                                                ->count();
                                        }
                                        else {
                                            $studentCount = $courseRegistrations->count();
                                        }

                                    @endphp

                                    <tr class="divide-x divide-gray-200">
                                        <td class="whitespace-nowrap py-3.5 text-center text-xs font-semibold text-gray-900">{{ $exam->order }}</td>

                                        <td class="whitespace-nowrap p-4 text-center text-xs text-gray-500">
                                            @php
                                                $colorMap = [
                                                     'participation' => 'bg-indigo-100 text-indigo-800',
                                                     'assignment' => 'bg-slate-100 text-slate-800',
                                                     'assessment1' => 'bg-orange-100 text-orange-800',
                                                     'assessment2' => 'bg-orange-100 text-orange-800',
                                                     'assessment3' => 'bg-orange-100 text-orange-800',
                                                     'assessment4' => 'bg-orange-100 text-orange-800',
                                                     'assessment5' => 'bg-orange-100 text-orange-800',
                                                     'assessment6' => 'bg-orange-100 text-orange-800',
                                                     'seminars' => 'bg-amber-100 text-amber-800',
                                                     'project' => 'bg-yellow-100 text-yellow-800',
                                                     'lab' => 'bg-lime-100 text-lime-800',
                                                     'practical' => 'bg-blue-100 text-blue-800',
                                                     'presentation' => 'bg-emerald-100 text-emerald-800',
                                                     'quiz' => 'bg-green-100 text-green-800',
                                                     'midterm' => 'bg-purple-100 text-purple-800',
                                                     'final' => 'bg-red-100 text-red-800',
                                                     'practical_assignment' => 'bg-yellow-100 text-yellow-800',
                                                     'other' => 'bg-sky-100 text-sky-800',
                                                    ]
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorMap[$exam->type] }}"> {{ $exam->type }} </span>
                                        </td>

                                        <td class="whitespace-nowrap p-4 text-center text-xs font-semibold text-gray-900">
                                            <input type="text" name="data[{{ $exam->id }}][name]" value="{{ $exam->name }}" class="w-full border border-gray-300 rounded-md px-2 py-1 text-xs">
                                        </td>

                                            <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                                @if ($exam->type === 'participation')
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @elseif(in_array($exam->type, ['midterm', 'final']) && !\Gate::check('department_coordinator'))
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @elseif(!in_array($exam->type, ['midterm', 'final']) && \Gate::check('department_coordinator'))
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @else
                                                    @php
                                                        $errorClass = $errors->has("data.$exam->id.date") ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '';
                                                        $oldValue = old("data.$exam->id.date", $exam->date);
                                                    @endphp
                                                    <div class="relative">
                                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                            @svg('icons/calendar-icon', 'w-4 h-4 text-gray-500 dark:text-gray-400')
                                                        </div>
                                                        <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="data[{{ $exam->id }}][date]" value="{{ $oldValue }}" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block pl-10 p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500 {{ $errorClass }}" placeholder="{{ $exam->type }} date">
                                                    </div>
                                                @endif
                                            </td>
                                        
                                            <td class="whitespace-nowrap p-2 text-xs text-gray-500">
                                                @if ($exam->type === 'participation')
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @elseif(in_array($exam->type, ['midterm', 'final']) && !\Gate::check('department_coordinator'))
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @elseif(!in_array($exam->type, ['midterm', 'final']) && \Gate::check('department_coordinator'))
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @else
                                                    @php
                                                        $errorClass = $errors->has("data.$exam->id.time") ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '';
                                                        $oldValue = old("data.$exam->id.time", $exam->time);
                                                    @endphp
                                                    <input type="time" name="data[{{ $exam->id }}][time]" value="{{ $oldValue }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500 {{ $errorClass }}" placeholder="{{ $exam->type }} time">
                                                    
                                                    @if(false)
                                                    <select name="data[{{ $exam->id }}][time]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md {{ $errorClass }}">
                                                        <option value="">Select</option>
                                                        @foreach ($examTimes as $time)
                                                            <option value="{{ $time }}" @if ($oldValue == $time) selected @endif>{{ Str::limit($time, 5, '') }}</option>
                                                        @endforeach
                                                    </select>
                                                    @endif
                                                @endif
                                            </td>

                                            @if(false)
                                            <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                                @if ($exam->type === 'participation')
                                                <div class="relative text-center">
                                                    <span>----------</span>
                                                </div>
                                                @else
                                                    @php
                                                        $errorClass = $errors->has("data.$exam->id.classroom_id") ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '';
                                                        $oldValue = old("data.$exam->id.classroom_id", $exam->classroom_id);
                                                    @endphp
                                                    <select name="data[{{ $exam->id }}][classroom_id]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md {{ $errorClass }}">
                                                        <option value="">Select</option>
                                                        @foreach ($classrooms as $class)
                                                            <option value="{{ $class->id }}" @if ($oldValue == $class->id) selected @endif>{{ $class->name }} ({{ $class->capacity }})</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            @endif

                                            @if(false)
                                            <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                                @if ($exam->type === 'participation')
                                                    <div class="relative text-center">
                                                        <span>----------</span>
                                                    </div>
                                                @else
                                                    @php
                                                        $errorClass = $errors->has("data.$exam->id.observer_id") ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '';
                                                        $oldValue = old("data.$exam->id.observer_id", $exam->observer_id);
                                                    @endphp
                                                    <select name="data[{{ $exam->id }}][observer_id]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md {{ $errorClass }}">
                                                        <option value="">Select</option>
                                                        @foreach ($activePersonnel as $personnel)
                                                            <option value="{{ $personnel->id }}" @if ($oldValue == $personnel->id) selected @endif>{{ $personnel->fullname }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            @endif


                                            <td class="whitespace-nowrap p-4 text-center text-xs text-gray-500">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorMap[$exam->type] }}"> {{ $exam->percent }} % </span>
                                            </td>


                                            <td class="whitespace-nowrap p-4 text-center text-xs text-gray-500">
                                                <div class="flex flex-col gap-3">
                                                    @if($exam->grades->count() >= $studentCount && $exam->grades->count() > 0)
                                                        <a href="{{ route('print.gradesListPoints', [$course->id, $exam->id]) }}" target="blank" class="text-white bg-sky-700 hover:bg-sky-800 font-semibold rounded-lg text-xs px-3 py-1 text-center inline-flex items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                            </svg>
                                                            List of Points         
                                                        </a>
                                                    @endif

                                                    @if($exam->type !== 'final' || true)
                                                        @can('department_coordinator')
                                                            <a href="{{ route('course.grade.show', ['course' => $exam->course_id, 'exam' => $exam->id]) }}" class="text-blue-500 hover:underline">
                                                                View Grades
                                                            </a>
                                                        @else
                                                            @if(!$exam->course->grades_finalized && ($exam->grades->count() === 0 || $exam->grades->pluck('updated_at')->max() > \Carbon\Carbon::now()->subDays(14)))
                                                                <a href="{{ route('course.grade.show', ['course' => $exam->course_id, 'exam' => $exam->id]) }}" class="text-blue-500 hover:underline">
                                                                    @if($exam->grades->count() == $studentCount && $exam->grades->count() > 0)
                                                                        Edit Grades
                                                                    @else
                                                                        Enter Grades
                                                                    @endif
                                                                </a>
                                                            @else
                                                                <span class="inline-flex justify-center items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800"> Grades Sealed </span>
                                                            @endif
                                                        @endcan
                                                        @else
                                                    <span class="inline-flex justify-center items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800"> Not yet available </span>
                                                    @endif
                                                </div>
                                            </td>


                                            <td class="whitespace-nowrap p-4 text-center text-xs text-gray-500 gap-2 items-center">
                                                <div class="flex flex-col items-center justify-center gap-3">
                                                    @if($exam->grades->count() < $studentCount)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> 
                                                            @can('department_coordinator')
                                                            {{ $exam->grades->count() }} / {{ $studentCount }} 
                                                            @else
                                                            Missing grades ({{ $exam->grades->count() }} / {{ $studentCount }})
                                                            @endcan
                                                        </span>
                                                     @endif

                                                    @if($exam->grades->count() > 0)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> Last updated: {{ $exam->grades->pluck('updated_at')->max()->format('d M Y \a\t g:i A') }} </span>
                                                    @endif
                                                </div>
                                            </td>

                                            @if(false)
                                            <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                                @php
                                                    $errorClass = $errors->has("data.$exam->id.over_point") ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '';
                                                    $oldValue = old("data.$exam->id.over_point", $exam->over_point);
                                                @endphp
                                                <select name="data[{{ $exam->id }}][over_point]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md {{ $errorClass }}">
                                                    <option value="">Select</option>
                                                    @for ($maxPoints = 100; $maxPoints > 0; $maxPoints--) 
                                                        <option value="{{ $maxPoints }}" @if ($oldValue == $maxPoints) selected @endif>{{ $maxPoints }}</option>
                                                    @endfor
                                                </select>
                                            </td>
                                            @endif

                                            @can('department_coordinator')
                                            <td class="whitespace-nowrap py-4 px-2 text-xs text-gray-500">
                                                <div class="flex items-center">
                                                    <a href="{{ route('print.examAttendanceListWithCodes', [$course->id, $exam->id]) }}" target="blank" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-500 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-600 sm:w-auto">
                                                        @svg('icons/pdf', 'h-4 w-4 mr-1')
                                                        Exam Codes
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap py-4 px-2 text-xs text-gray-500">
                                                <div class="flex items-center">
                                                    <a href="{{ route('print.examAttendanceList', [$course->id, $exam->id]) }}" target="blank" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-500 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-600 sm:w-auto">
                                                        @svg('icons/pdf', 'h-4 w-4 mr-1')
                                                        Attendance
                                                    </a>
                                                </div>
                                            </td>
                                            @endcan
                                    </tr>
                                @endforeach


                                <tr class="divide-x divide-gray-200 bg-yellow-100">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-4 text-sm font-medium text-gray-900 sm:pl-6">&ndash;</td>
                                    <td class="whitespace-nowrap p-4 text-center text-sm text-gray-500 font-semibold">Overall</td>
                                    <td class="whitespace-nowrap p-4 text-center text-sm text-gray-500">&ndash;</td>
                                    <td class="whitespace-nowrap p-4 text-center text-sm text-gray-500 font-semibold">&ndash;</td>
                                    <td class="whitespace-nowrap p-4 text-center text-sm text-gray-500">&ndash;</td>
                                    <td class="whitespace-nowrap p-4 text-center text-sm text-gray-500 font-semibold">100%</td>
                                    <td class="whitespace-nowrap p-4 text-center text-sm text-gray-500">&ndash;</td>
                                    <td class="whitespace-nowrap py-4 text-sm text-gray-500 text-center">
                                        <div class="flex items-center justify-center">
                                            <template x-if="!lecturerHasFinishedGrades">
                                                <p class="text-red-600 font-semibold">Missing grades !!!</p>
                                            </template>
                                            <template x-if="finalGradeDataExists && lecturerHasFinishedGrades">
                                                <div class="flex items-center text-center gap-2">
                                                    <!-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-lime-500">
                                                        <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                                                    </svg>                                    -->
                                                    @if(false)
                                                    <span class="text-gray-400 font-semibold">Coming Soon</span>
                                                    @else
                                                        <a href="{{ route('course.grade.overall', $course->id) }}" class="text-red-800 font-semibold hover:underline hover:cursor-pointer">Semester Grades</a>
                                                    @endif
                                                </div>
                                            </template>
                                            <template x-if="!finalGradeDataExists && lecturerHasFinishedGrades">
                                                <div class="flex items-center text-center">
                                                    <svg aria-hidden="true" class="inline w-5 h-5 mr-2 text-gray-200 animate-spin _dark:text-gray-600 fill-red-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                                                    </svg>
                                                    <span class="text-red-600 font-semibold">Calculating Grades...</span>
                                                </div>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </form>
@else
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <!-- Heroicon name: solid/exclamation -->
                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    Please make sure you have an approved syllabus for this course.
                    <a href="{{ route('course.syllabus.show', $course->id) }}" class="font-medium underline text-yellow-700 hover:text-yellow-600"> Click here (Syllabus). </a>
                </p>
            </div>
        </div>
    </div>
@endif 
</div>

@push('scripts')
    <script>
        function main(){
            return {
                courseId: {{ Js::from($course->id) }},
                intervalId: null,
                finalGradeDataExists: true,
                lecturerHasFinishedGrades: {{ Js::from($course->lecturerHasFinishedGrades) }},
            };
        }
    </script>
    @endpush
</x-layout>