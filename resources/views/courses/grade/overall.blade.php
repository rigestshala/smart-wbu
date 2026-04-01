@php
    $anonymizeData = !Gate::check('student_affairs') && !$course->grades_finalized;


    $examOrder = [
        'attendance' => 1,
        'assignment' => 2,
        'seminars' => 3,
        'project' => 4,
        'lab' => 5,
        'practical' => 6,
        'presentation' => 7,
        'quiz' => 8,
        'other' => 9,
        'midterm' => 10,
        'final' => 11,

    ];

    $exams = $course->exams->sortBy(function ($exam) use ($examOrder) {
        return [
            $examOrder[$exam->type] ?? PHP_INT_MAX,  // primary sort: type order
            $exam->order,                            // secondary sort: order column
        ];
    });
@endphp

<x-layout>
<div x-data="main()" x-cloak>
    <div class="mx-4 sm:mx-0">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">{{ $course->code }} - Overall Semester Grades</h1>
                <p class="mb-2 text-sm text-gray-700">A list of all the students and their corresponding grades in <span class="font-semibold">{{ $course->name_en }}</span></p>
            </div>
            <div x-data="{ 
                loading: false, 
                requestFinalization(){ 
                    axios.post('/api/lecturer/finalize_course_grades', {course_id: {{ $course->id }}})
                    .then((res) => console.log(res.data)); 
                }
            }" x-cloak class="mt-4 sm:mt-0 sm:ml-16 flex items-center">
                {{-- <button x-on:click="requestFinalization" x-show="gradesFinalized" class="inline-flex items-center gap-x-1.5 rounded-md bg-slate-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-600">
                    @svg('icons/pdf', '-ml-0.5 h-4 w-4')
                    Final Evaluation Table
                </button> --}}
                @can('lecturer')
                    @if($course->grades_finalized)
                        <a href="{{ route('print.gradesFinalEvaluation', $course->id) }}" x-show="gradesFinalized" target="blank" class="inline-flex items-center gap-x-1.5 rounded-md bg-slate-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-600">
                            @svg('icons/pdf', '-ml-0.5 h-4 w-4')
                            Final Evaluation Table
                        </a>
                        @else
                            
                            @if(true)
                            <button type="button" x-on:click="finalizeGrades()" x-show="!gradesFinalized" class="px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center _dark:bg-blue-600 _dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white me-2">
                                    <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd" />
                                </svg>                      
                                Finalize Grades
                            </button>
                            <a href="{{ route('print.gradesFinalEvaluation', $course->id) }}" x-show="gradesFinalized" target="blank" class="inline-flex items-center gap-x-1.5 rounded-md bg-slate-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-600">
                                @svg('icons/pdf', '-ml-0.5 h-4 w-4')
                                Final Evaluation Table
                            </a> 
                            @else
                                <button type="button" x-on:click="() => return false" x-show="!gradesFinalized" class="px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-gray-300 hover:bg-gray-400 focus:ring-4 focus:outline-none focus:ring-gray-300 rounded-lg text-center _dark:bg-gray-600 _dark:hover:bg-gray-700 dark:focus:ring-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white me-2">
                                        <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd" />
                                    </svg>                      
                                    Finalize Grades (COMING SOON)
                                </button>
                            @endif
                        @endif
                @endcan
                @can('student_affairs')
                    @if (!$course->is_finalized && $course->grades_finalized && !$course->is_sealed)
                    <a href="{{ route("course.grade.finalize", $course->id) }}" @click="loading=true" x-show="!loading" class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-2.5 py-1.5 ml-1 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        @svg('icons/bookmark', '-ml-0.5 h-4 w-4')
                        Finalize
                    </a>
                    <template x-if="loading">
                        <div class="flex items-center rounded-md border border-transparent bg-yellow-500 px-3 py-1.5 ml-1 text-sm font-medium text-white shadow-sm sm:w-auto">
                          <svg aria-hidden="true" class="inline w-4 h-4 mr-2 text-gray-200 animate-spin _dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                          </svg>
                          Saving...
                        </div>
                      </template>
                    @endif
                @endcan
            </div>
        </div>

        <div class="flex items-center p-4 mb-1 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
        <div>
            <span class="font-medium">Info alert!</span> After finalizing the grades the full list will be available for download.
        </div>
                </div>

        <div class="flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr class="divide-x divide-gray-200">
                            <th colspan="3" scope="col" class="whitespace-nowrap px-3 py-2 text-left text-sm text-gray-900"></th>
                            @foreach($exams as $exam)
                                <th scope="col" class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-normal text-gray-900">{{ $exam->order }}. {{ ucfirst($exam->type) }} (<span class="font-medium">{{  $exam->percent }}%</span>)</th>
                            @endforeach
                            <th colspan="2" class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-normal text-gray-900">Semester Grade</th>
                        </tr>
                        <tr class="divide-x divide-gray-200 divide-y divide-gray-200">
                            <th scope="col" class="whitespace-nowrap px-3 py-2 text-left text-sm font-normal text-gray-900 border-t border-gray-200">No</th>
                            @if(!$anonymizeData)
                            <th scope="col" class="whitespace-nowrap py-2 pl-2 text-left text-sm font-normal text-gray-900">Name & No</th>
                            @else
                            <th scope="col" class="whitespace-nowrap py-2 pl-2 text-left text-sm font-normal text-gray-900">Student Code</th>
                            @endif
                            <th scope="col" class="whitespace-nowrap px-3 py-2 text-left text-sm font-normal text-gray-900">Attendance</th>
                            @foreach($course->exams as $exam)
                                <th scope="col" class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-normal text-gray-900">Points/{{ $exam->over_point }}</th>
                            @endforeach
                            <th class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-medium text-gray-900">Point</th>
                            <th class="whitespace-nowrap px-2 py-2 text-center text-sm font-medium text-gray-900">Letter</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @php
                            if($anonymizeData){
                                $allData = collect($allData)->shuffle();
                            }
                        @endphp
                        @foreach($allData as $key => $student)
                            <tr>
                                <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                    <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $loop->iteration }}</span>
                                </td>
                                <td class="whitespace-nowrap py-4 pl-1 text-sm sm:pl-2">
                                    @if(!$anonymizeData)
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0">
                                                <img class="rounded user-image hover:cursor-pointer" src="https://smart.wbu.edu.al/content/photos/students/mid/{{ $student['photo'] }}" alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-gray-900"> {{ $student['first_name'] }} {{ $student['last_name'] }}</div>
                                                <div class="text-gray-500">{{ $student['number'] }}</div>
                                            </div>
                                        </div>
                                        @else
                                        <div>
                                            {{ $students->where('id', $student['id'])->first()->examCode->code }}
                                            {{-- $student->examCode->code --}}
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                        @if($student['has_attended_course']) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                        @if(!$anonymizeData)
                                        {{ $student['attendance'] }} %  @if($student['is_exempt']) [R-ex] @endif
                                        @else
                                            @if($student['has_attended_course'])
                                                Sufficient
                                            @else
                                                Insufficient
                                            @endif
                                        @endif
                                    </span>
                                </td>
                                @php
                                    $studentExamGrades = collect($student['exams'])->sortBy(function ($exam) use ($examOrder) {
                                        return [
                                            $examOrder[$exam['type']] ?? PHP_INT_MAX,  // primary sort: type order
                                            $exam['order'],                            // secondary sort: order column
                                        ];
                                    });
                                @endphp

                                @foreach($studentExamGrades as $index => $exam)
                                    @if($exam['grades'] === null || empty($exam['grades'])) 
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 bg-red-100 border border-white text-center text-sm text-gray-600">&ndash;</td>
                                        @continue
                                    @endif

                                    @if($student['is_exempt'] && !in_array($exam['type'], ['final', 'midterm'])) 
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 bg-red-100 border border-white text-center text-sm text-gray-600">&ndash;</td>
                                        @continue
                                    @endif


                                    @if ($exam['grades'][0]['grade_letter'] === 'NA')
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 bg-red-100 border border-white text-center text-sm text-gray-600">NA</td>
                                    @elseif ($exam['grades'][0]['grade_letter'] === 'P' || $exam['grades'][0]['grade_letter'] === 'I')
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 bg-blue-100 border border-white text-center text-sm text-gray-600">{{  $exam['grades'][0]['grade_letter'] }}</td>
                                    @else
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 text-center text-sm text-gray-600">{{  $exam['grades'][0]['grade_point'] }}</td>
                                    @endif
                                @endforeach

                                <td class="whitespace-nowrap px-2 sm:px-0 py-4 text-center font-medium text-sm text-gray-800 bg-yellow-100 border-x border-gray-200">
                                    @if (false && ($exam['grades'][0]['grade_letter'] === 'P' || $exam['grades'][0]['grade_letter'] === 'I' || ($exam['type'] === 'final' && !$exam['grades'][0]['student_attended'] && !$student['has_attended_course']) || ($exam['type'] === 'final' && !$exam['grades'][0]['student_attended'])))
                                        -----
                                    @else
                                        {{ $student['overall']['points'] }} / 100
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-2 py-4 text-center font-medium text-sm text-gray-800 bg-yellow-100">{{  $student['overall']['grade_letter'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>
<script>
    function main() {
        return {
            courseId: {{ Js::from($course->id) }},
            gradesFinalized: {{ Js::from($course->grades_finalized) }},
            loading: false,
            finalizeGrades() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Once finalized, you will not be able to edit grades without permission.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, finalize it!',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.loading = true;
                        axios.get("{{ url(route('course.finalize', ['course' => $course->id])) }}")
                            .then(response => {
                                this.loading = false;
                                this.gradesFinalized = true;
                                Swal.fire({
                                    toast: true,
                                    icon: 'success',
                                    position: 'top-end',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    title: response.data.message,
                                }).then(() => window.location.reload());
                            })
                            .catch(error => {
                                this.loading = false;
                                console.error(error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Something went wrong. Please try again.',
                                });
                            });
                    }
                });
            }
        };
    }
</script>
</div>
</x-layout>