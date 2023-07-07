<x-layout>
<div>
    @if ($course->exams->isNotEmpty())
    <form action="{{ route('course.exam.update', $course->id) }}" method="post">
        @csrf
        @method('patch')
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Exams for {{ $course->name }}</h1>
                <p class="hidden sm:block text-sm text-gray-700">A list of all your where you can add and update required fields.</p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <button type="submit" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-500 px-4 py-2 text-xs font-medium text-white shadow-sm hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-600 focus:ring-offset-2 sm:w-auto">Save All</button>
            </div>
        </div>
        <div class="mt-3 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                        <tr class="divide-x divide-gray-200">
                            <th scope="col" class="py-3.5 pl-4 pr-4 text-left text-xs font-semibold text-gray-900 sm:pl-6">No</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Exam Type</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Date</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Time</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Place</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Observer</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Eval.Percent</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-900">Max. Points</th>
                            <th scope="col" class="py-3.5 pl-4 pr-1 text-left text-xs font-semibold text-gray-900"></th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($course->exams->sortByDesc('type') as $exam)
                                <tr class="divide-x divide-gray-200">
                                    <td class="whitespace-nowrap py-3.5 pl-4 pr-4 text-left text-xs font-semibold text-gray-900 sm:pl-6">{{ $exam->order }}</td>
                                    <td class="whitespace-nowrap p-4 text-xs text-gray-500">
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
                                        <div class="relative">
                                           <span>----------</span>
                                        </div>
                                        @else
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            @svg('icons/calendar-icon', 'w-4 h-4 text-gray-500 dark:text-gray-400')
                                            </div>
                                            <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="data[{{ $exam->id }}][date]" value="{{ $exam->date }}" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="{{ $exam->type }} date">
                                        </div>
                                        @endif
                                    </td>
                                   
                                    <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                        @if ($exam->type === 'attendance')
                                        <div class="relative">
                                           <span>----------</span>
                                        </div>
                                        @else
                                        <div>
                                            <select name="data[{{ $exam->id }}][time]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md">
                                                <option selected disabled>Select</option>
                                                @foreach ($examTimes as $time)
                                                    <option value="{{ $time }}" @if ($exam->time == $time) selected @endif>{{ Str::limit($time, 5, '') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                        @if ($exam->type === 'attendance')
                                        <div class="relative">
                                           <span>----------</span>
                                        </div>
                                        @else
                                        <div>
                                            <select name="data[{{ $exam->id }}][classroom_id]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md">
                                                <option selected disabled>Select</option>
                                                @foreach ($classrooms as $class)
                                                    <option value="{{ $class->id }}" @if ($exam->classroom_id == $class->id) selected @endif>{{ $class->name }} ({{ $class->capacity }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                        @if ($exam->type === 'attendance')
                                        <div class="relative">
                                           <span>----------</span>
                                        </div>
                                        @else
                                        <div>
                                            <select name="data[{{ $exam->id }}][observer_id]" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md">
                                                <option selected disabled>Select</option>
                                                @foreach ($activePersonnel as $personnel)
                                                    <option value="{{ $personnel->id }}" @if ($exam->observer_id == $personnel->id) selected @endif>{{ $personnel->fullname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                        @if ($exam->type === 'midterm')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> {{ $exam->percent }} % </span>
                                        @elseif ($exam->type === 'final')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> {{ $exam->percent }} % </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"> {{ $exam->percent }} % </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap p-4 text-xs text-gray-500">
                                        @if ($exam->type === 'attendance')
                                        <div class="relative">
                                           <span>----------</span>
                                        </div>
                                        @else
                                        <select name="data[{{ $exam->id }}][over_point]" required class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-xs rounded-md">
                                            <option selected disabled>Select</option>
                                            @for ($maxPoints = 100; $maxPoints > 0; $maxPoints--) 
                                                <option value="{{ $maxPoints }}" @if ($exam->over_point == $maxPoints) selected @endif>{{ $maxPoints }}</option>
                                            @endfor
                                        </select>
                                        {{-- @error('data.over_point')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror --}}
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-1 text-xs text-gray-500">
                                        <div class="flex items-center">
                                            <a href="{{ route('print.examAttendanceList', [$course->id, $exam->id]) }}" target="blank" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-500 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-600 sm:w-auto">
                                                @svg('icons/pdf', 'h-4 w-4 mr-1')
                                                Presence
                                            </a>
                                            {{-- @svg('icons/pdf', 'h-4 w-4 hover:cursor-pointer')
                                            <a href="{{ route('print.examAttendanceList', [$course->id, $exam->id]) }}" target="blank" class="text-blue-700">Presence</a> --}}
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