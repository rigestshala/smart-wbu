<x-layout>
    <div class="px-2 sm:px-0">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Grades for {{ $course->name }} ({{ $course->code }} - {{ $course->section_order }})</h1>
                {{-- <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p> --}}
            </div>
            <div class="mt-4 sm:mt-0 sm:flex-none flex items-center gap-1">
                @svg('icons/arrow-left', 'h-4, w-4')
                <a href="{{ route('student.courses') }}" class="text-blue-500 font-medium hover:underline hover:text-blue-600">Go Back</a>
            </div>
        </div>

        @if ($courseExams->isEmpty())
            <div class="flex p-5 my-3 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
                <svg class="text-yellow-400 flex-shrink-0 inline w-5 h-5 mr-2" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">Warning alert!</span> Your lecturer has not published any grades for the exams yet. Please check again later.
                </div>
            </div>
        @elseif(false)
        
        @else
            <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="pl-3 text-left text-sm font-semibold text-gray-900 hidden sm:table-cell">No</th>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Evaluation Type</th>
                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Evaluation Date</th>
                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Evaluation Percent</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm text-gray-900">Result</th>
                            {{-- <th scope="col" class="py-3.5 pl-3 pr-4 text-left text-sm font-semibold text-gray-900 sm:pr-6">Effect</th> --}}
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                        @foreach ($courseExams->sortByDesc('type') as $exam)
                            <tr>
                                <td class="pl-3 py-4 text-sm text-gray-600 hidden sm:table-cell">{{ $loop->iteration }}</td>
                                <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                                    {{ $exam->name }}
                                    <dl class="font-normal lg:hidden">
                                        <dt class="sr-only">Date</dt>
                                        <dd class="mt-1 truncate text-gray-700">Date: {{ $exam->date ? \Carbon\Carbon::parse($exam->date)->format('d F Y, l') : '------' }}</dd>
                                        <dt class="sr-only sm:hidden">Percent</dt>
                                        <dd class="mt-1 truncate text-gray-500 sm:hidden">Percent: {{ $exam->percent }} %</dd>
                                    </dl>
                                </td>
                                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">
                                    {{ $exam->date ? \Carbon\Carbon::parse($exam->date)->format('d F Y, l') : '----------------------' }}
                                </td>
                                <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $exam->percent }} %</td>
                                <td class="px-3 py-4 text-sm font-medium" style="white-space: nowrap;">
                                    @php
                                        $points = $exam->getPoints($course, $student);
                                    @endphp
                                
                                    @if ($points !== 'NA' && $points !== null)
                                        {{ $points }} / {{ $exam->over_point }}
                                    @elseif ($points === 'NA')
                                    {{ $points }}
                                    @elseif( $points === null)
                                        &mdash;
                                    @endif
                                </td>
                                @if(false)
                                
                                <td class="py-4 pl-3 pr-4 text-left text-sm text-gray-500 sm:pr-6" style="white-space: nowrap;">
                                    @php
                                        $pointEffect = $exam->getPointEffect($course, $student);
                                    @endphp
                                    
                                    @if ($points === 'NA' || $points !== null)
                                        {{ $pointEffect }} / 100
                                    @endif
                                </td>

                                @endif
                            </tr>
                        @endforeach
                        <tr class="bg-yellow-100">
                            <td class="pl-3 py-4 text-sm text-gray-600 hidden sm:table-cell">Overall</td>
                            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">Overall Semester Grade</td>
                            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">---------------------</td>
                            <td class="hidden px-3 py-4 text-sm sm:table-cell">100 %</td>
                            {{-- <td class="px-3 py-4 text-sm font-medium" style="white-space: nowrap;">---></td> --}}
                            <td class="px-3 py-4 text-sm font-medium" style="white-space: nowrap;">
                                @if (empty($overall))
                                    &mdash;
                                @else
                                    {{ $overall['points'] }} <span class="text-base">[ {{ $overall['grade_letter'] }} ]</span> 
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layout>
