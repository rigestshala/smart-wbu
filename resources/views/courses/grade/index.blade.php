<x-layout>
<div>
    @if ($course->exams->isNotEmpty())
        <div>
            <h1 class="text-xl font-semibold text-gray-900"></h1>
        </div>
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }} - Grades</h1>
            <p class="hidden sm:block text-sm text-gray-700">Here you can enter and update points foreach student in every exam.</p>
        </div>
        <div class="mt-2 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr class="divide-x divide-gray-200">
                                    <th scope="col" class="py-3.5 pl-4 text-left text-sm font-semibold text-gray-900">Exam No.</th>
                                    <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900">Exam Type</th>
                                    <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                                    <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900">Eval. Percent</th>
                                    <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900">Scale</th>
                                    <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                    <th scope="col" class="py-3.5 text-left text-sm font-semibold text-gray-900"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($course->exams->sortByDesc('type') as $exam)
                                    <tr class="divide-x divide-gray-200">
                                        <td class="whitespace-nowrap py-4 pl-4 text-sm font-medium text-gray-900">{{ $exam->order }}</td>
                                        <td class="whitespace-nowrap p-4 text-sm text-gray-500">
                                            @if ($exam->type === 'midterm')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> {{ $exam->type }} </span>
                                            @elseif ($exam->type === 'final')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> {{ $exam->type }} </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"> {{ $exam->type }} </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap p-4 text-sm text-gray-500">{{ $exam->date }}</td>
                                        <td class="whitespace-nowrap p-4 text-sm text-gray-500">
                                            @if ($exam->type === 'midterm')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> {{ $exam->percent }} % </span>
                                            @elseif ($exam->type === 'final')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> {{ $exam->percent }} % </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"> {{ $exam->percent }} % </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap p-4 text-sm text-gray-500">{{ $exam->over_point }}</td>
                                        <td class="whitespace-nowrap p-4 text-sm text-gray-500">
                                            @php
                                                $existingStudentExamGradeNr = \App\Models\StudentExamGrade::where('course_id', $course->id)->where('exam_id', $exam->id)->count();

                                                $studentTotalNr = $course->students->count();

                                                $statusPercent = $existingStudentExamGradeNr / $studentTotalNr * 100;

                                                $statusPercent = number_format($statusPercent, 2); 
                                            @endphp
                                            @if ($statusPercent >= 0.00 && $statusPercent <= 40.00)  
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"> {{ $statusPercent }} % entered </span>
                                            @elseif ($statusPercent > 40.00 && $statusPercent < 100.00)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"> {{ $statusPercent }} % entered </span>
                                            @elseif ($statusPercent = 100.00)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"> {{ $statusPercent }} % entered </span>
                                            @endif
                                        
                                        </td>
                                        <td class="whitespace-nowrap py-4 text-sm text-gray-500 text-center">
                                            @if (!$exam->over_point)
                                                <a href="#" class="text-red-500 font-semibold">Eval. percent or scale cannot be zero!</a>  
                                            @else
                                                <a href="{{ route('course.grade.show', [$course->id, $exam->id]) }}" class="text-blue-700 hover:underline">Enter/Update Grades</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                {{-- overall --}}
                                <tr class="divide-x divide-gray-200 bg-yellow-100">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-4 text-sm font-medium text-gray-900 sm:pl-6">-</td>
                                    <td class="whitespace-nowrap p-4 text-sm text-gray-500 font-semibold">Overall</td>
                                    <td class="whitespace-nowrap p-4 text-sm text-gray-500">-</td>
                                    <td class="whitespace-nowrap p-4 text-sm text-gray-500 font-semibold">{{ $totalEvalPercent }} %</td>
                                    <td class="whitespace-nowrap p-4 text-sm text-gray-500 font-semibold">100</td>
                                    <td class="whitespace-nowrap p-4 text-sm text-gray-500">-</td>
                                    <td class="whitespace-nowrap py-4 text-sm text-gray-500 text-center">
                                        <a href="{{ route('course.grade.overall', $course->id) }}" class="text-red-700 hover:underline font-semibold">Semester Letter Grades</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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