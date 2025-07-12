<x-layout>
<div>
@if ($course->is_locked && $course->exams->isNotEmpty())
    <form action="{{ route('course.exam.update', $course->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Exams for {{ $course->code }} - {{ $course->section_order }}</h1>
                <p class="hidden sm:block text-sm text-gray-700">A list of all exams for <strong>{{ $course->translated_name }}</strong>.</p>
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
                          <a href="{{ route('course.evaluation.show', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Evaluation</a>
                          <a href="{{ route('course.attendance.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Attendance</a>
                          <a href="{{ route('course.students', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Students</a>
                          <a href="{{ route('course.grade.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a>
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
                        <li class="font-medium">Ju lutem sigurohuni që të gjitha fushat e kerkuara (<span class="text-red-600">*</span>) të jenë plotësuar për çdo provim. Kontrolloni fushat me border te kuq.</li>
                        <li class="font-medium">Please ensure all required fields (<span class="text-red-600">*</span>) are filled out for each exam. Check the fields marked with a red border.</li>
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
                                <th scope="col" class="py-3.5 text-center text-xs font-semibold text-gray-900">Type</th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Date<span class="text-red-600 text-sm">*</span></th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Time<span class="text-red-600 text-sm">*</span></th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Place<span class="text-red-600 text-sm">*</span></th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Observer</th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Percent</th>
                                <th scope="col" class="px-4 py-3.5 text-center text-xs font-semibold text-gray-900">Max. Points<span class="text-red-600 text-sm">*</span></th>
                                <th scope="col" class="py-3.5 pl-4 pr-1 text-center text-xs font-semibold text-gray-900"></th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($exams as $exam)
                                    <tr class="divide-x divide-gray-200">
                                        <td class="whitespace-nowrap py-3.5 text-center text-xs font-semibold text-gray-900">{{ $exam->order }}</td>
                                        <td class="whitespace-nowrap p-4 text-center text-xs text-gray-500">
                                            @if ($exam->type === 'midterm')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> {{ $exam->type }} </span>
                                            @elseif ($exam->type === 'final')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> {{ $exam->type }} </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"> {{ $exam->type }} </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                            @if ($exam->type === 'attendance')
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
                                                    <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="data[{{ $exam->id }}][date]" value="{{ $oldValue }}" type="text" class="bg-gray-50 border sm:-mr-4 xl:-mr-6 2xl:-mr-8 border-gray-300 text-gray-900 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block pl-10 p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500 {{ $errorClass }}" placeholder="{{ $exam->type }} date">
                                                </div>
                                            @endif
                                        </td>
                                    
                                        <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                            @if ($exam->type === 'attendance')
                                                <div class="relative text-center">
                                                    <span>----------</span>
                                                </div>
                                            @else
                                                @php
                                                    $errorClass = $errors->has("data.$exam->id.time") ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '';
                                                    $oldValue = old("data.$exam->id.time", $exam->time);
                                                @endphp
                                                <select name="data[{{ $exam->id }}][time]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md {{ $errorClass }}">
                                                    <option value="">Select</option>
                                                    @foreach ($examTimes as $time)
                                                        <option value="{{ $time }}" @if ($oldValue == $time) selected @endif>{{ Str::limit($time, 5, '') }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                            @if ($exam->type === 'attendance')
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
                                        <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                            @if ($exam->type === 'attendance')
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
                                        <td class="whitespace-nowrap p-4 text-center text-xs text-gray-500">
                                            @if ($exam->type === 'midterm')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> {{ $exam->percent }} % </span>
                                            @elseif ($exam->type === 'final')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> {{ $exam->percent }} % </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"> {{ $exam->percent }} % </span>
                                            @endif
                                        </td>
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
                                        <td class="whitespace-nowrap py-4 pl-4 pr-1 text-xs text-gray-500">
                                            <div class="flex items-center">
                                                <a href="{{ route('print.examAttendanceList', [$course->id, $exam->id]) }}" target="blank" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-500 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-600 sm:w-auto">
                                                    @svg('icons/pdf', 'h-4 w-4 mr-1')
                                                    Presence
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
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
                    Please make sure you have finalized the EVALUATION for this course.
                    <a href="{{ route('course.evaluation.show', $course->id) }}" class="font-medium underline text-yellow-700 hover:text-yellow-600"> Click here (Evaluation). </a>
                </p>
            </div>
        </div>
    </div>
@endif 
</div>
</x-layout>