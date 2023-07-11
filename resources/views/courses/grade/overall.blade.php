<x-layout>
<div x-data="main()" x-cloak>
    {{-- <span x-text="JSON.stringify(isBlocked)"></span> --}}
    <div class="mx-4 sm:mx-0">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">{{ $course->code }} - Overall Semester Grades</h1>
                <p class="mb-2 text-sm text-gray-700">A list of all the students and their corresponding grades in <span class="font-semibold">{{ $course->name_en }}</span></p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <a href="{{ route('print.gradesFinalEvaluation', $course->id) }}" target="blank" x-show="isBlocked" class="inline-flex items-center gap-x-1.5 rounded-md bg-slate-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-600">
                    @svg('icons/pdf', '-ml-0.5 h-4 w-4')
                    Final Evaluation Table
                </a>
                @can('lecturer')
                    <button x-on:click="finalizeGrades()" x-show="!isBlocked" class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-2.5 py-1.5 ml-1 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        @svg('icons/bookmark', '-ml-0.5 h-4 w-4')
                        Finalize grades
                    </button>
                @endcan
                @can('student_affairs')
                    @if (!$course->grades_finalized)
                    <button type="button" class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-2.5 py-1.5 ml-1 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        @svg('icons/bookmark', '-ml-0.5 h-4 w-4')
                        Finalize
                    </button>
                    @endif
                @endcan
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
                            @foreach($course->exams as $exam)
                                <th scope="col" class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-normal text-gray-900">{{ $exam->order }}. {{ ucfirst($exam->type) }} (<span class="font-medium">{{  $exam->percent }}%</span>)</th>
                            @endforeach
                            <th colspan="2" class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-normal text-gray-900">Semester Grade</th>
                        </tr>
                        <tr class="divide-x divide-gray-200 divide-y divide-gray-200">
                            <th scope="col" class="whitespace-nowrap px-3 py-2 text-left text-sm font-normal text-gray-900 border-t border-gray-200">No</th>
                            <th scope="col" class="whitespace-nowrap py-2 pl-2 text-left text-sm font-normal text-gray-900">Name & No</th>
                            <th scope="col" class="whitespace-nowrap px-3 py-2 text-left text-sm font-normal text-gray-900">Attendance</th>
                            @foreach($course->exams as $exam)
                                <th scope="col" class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-normal text-gray-900">Points/{{ $exam->over_point }}</th>
                            @endforeach
                            <th class="whitespace-nowrap px-2 sm:px-0 py-2 text-center text-sm font-medium text-gray-900">Point</th>
                            <th class="whitespace-nowrap px-2 py-2 text-center text-sm font-medium text-gray-900">Letter</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($allData as $key => $student)
                            <tr>
                                <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                    <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $loop->iteration }}</span>
                                </td>
                                <td class="whitespace-nowrap py-4 pl-1 text-sm sm:pl-2">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="rounded" src="https://bis.beder.edu.al/content/photos/students/thumb/{{ $student['photo'] }}" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-medium text-gray-900"> {{ $student['first_name'] }} {{ $student['last_name'] }}</div>
                                            <div class="text-gray-500">{{ $student['number'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                        @if($student['has_attended_course']) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                        {{ $student['attendance'] }} %
                                    </span>
                                </td>
                                @foreach($student['exams'] as $index => $exam)
                                    @if ($exam->grades->first()->grade_letter === 'NA')
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 bg-red-100 border border-white text-center text-sm text-gray-600">NA</td>
                                    @elseif ($exam->grades->first()->grade_letter === 'P' || $exam->grades->first()->grade_letter === 'I')
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 bg-blue-100 border border-white text-center text-sm text-gray-600">{{  $exam->grades->first()->grade_letter }}</td>
                                    @else
                                        <td class="whitespace-nowrap px-2 sm:px-0 py-4 text-center text-sm text-gray-600">{{  $exam->grades->first()->grade_point }}</td>
                                    @endif
                                @endforeach
                                <td class="whitespace-nowrap px-2 sm:px-0 py-4 text-center font-medium text-sm text-gray-800 bg-yellow-100 border-x border-gray-200">
                                    {{-- {{ dd($exam->grades->first()) }} --}}
                                    @if ($exam->grades->first()->grade_letter === 'P' || $exam->grades->first()->grade_letter === 'I' || ($exam->type === 'final' && !$exam->grades->first()->student_attended && !$student['has_attended_course']))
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
            isBlocked: {{ Js::from($course->isBlocked) }},
            loading: false,
            finalizeGrades() {
                this.loading = true;
                axios.get("{{ url(route('course.finalize', ['course' => $course->id])) }}")
                .then(response => {
                    this.loading = false
                    this.isBlocked = true
                    Swal.fire({
                        toast: true,
                        icon: 'success',
                        position: 'top-end',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        title: response.data.message,
                    })
                })
                .catch(error => {
                    // Handle the error
                    console.error(error);
                });
            }
        };
    }
</script>
</div>
</x-layout>