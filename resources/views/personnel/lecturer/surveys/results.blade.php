<x-layout>
    @if(false)
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Results</h1>
            <p class="text-sm text-gray-700">{{ $semester->name_en }} ({{ $semester->academicYear->name }})</p>
        </div>
        <div x-data="{ selectedSemester: @json($semester->id) }">
            <select x-model="selectedSemester" 
                    @change="window.location.href = '/survey/results/' + selectedSemester" 
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                @foreach ($semesters as $s)
                    <option value="{{ $s->id }}" 
                        @if($s->id == $s->id) selected @endif>
                        {{ $s->name_en }} / {{ $s->academicYear->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 justify-center py-3 sm:py-4 bg-white rounded-lg shadow">
        <div class="flex items-center space-x-2 pl-3">
            <div class="w-10 h-6 rounded" style="background-color: #ff6384;"></div>
            <span class="text-sm font-medium text-gray-700">Never Agree</span>
        </div>
        
        <div class="flex items-center space-x-2 sm:pl-3">
            <div class="w-10 h-6 rounded" style="background-color: #ff9f40;"></div>
            <span class="text-sm font-medium text-gray-700">Not Agree</span>
        </div>
        
        <div class="flex items-center space-x-2 pl-3">
            <div class="w-10 h-6 rounded" style="background-color: #ffcd56;"></div>
            <span class="text-sm font-medium text-gray-700">Indecisive</span>
        </div>
        
        <div class="flex items-center space-x-2 sm:pl-3">
            <div class="w-10 h-6 rounded" style="background-color: #4bc0c0;"></div>
            <span class="text-sm font-medium text-gray-700">Agree</span>
        </div>
        
        <div class="flex items-center space-x-2 pl-3">
            <div class="w-10 h-6 rounded" style="background-color: #36a2eb;"></div>
            <span class="text-sm font-medium text-gray-700">Completely Agree</span>
        </div>
    </div>
    

    <!-- This example requires Tailwind CSS v2.0+ -->
    <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        @forelse ($courses as $course)
        <li class="col-span-1 flex flex-col text-center bg-white rounded-lg shadow divide-y divide-gray-200">
        <div class="flex-1 flex flex-col">
            <div x-data="{
                chartData: {
                    labels: ['Never Agree', 'Not Agree', 'Indecisive', 'Agree', 'Completely Agree'],
                    datasets: [{
                        label: 'Percentage',
                        data: @json(array_values($surveyAnswerPercentages[$course->id])),
                        backgroundColor: ['#ff6384', '#ff9f40', '#ffcd56', '#4bc0c0', '#36a2eb'],
                        borderWidth: 1
                    }]
                },
                chartOptions: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false // Disable the default legend from the chart
                        }
                    }
                },
                chart: null,
                init() {
                    const ctx = this.$refs.chart.getContext('2d');
                    this.chart = new Chart(ctx, {
                        type: 'pie',
                        data: this.chartData, 
                        options: this.chartOptions
                    });
                }
            }" x-cloak>
                <!-- Show Chart only if there are completed surveys -->
                <div x-show="@json($course->personnelSurveyOveralStatistics(auth()->user()->person)?->completed_count) > 0">
                    <canvas x-ref="chart" class="my-4"></canvas>
                </div>
                <!-- Show Alert if no surveys have been completed -->
                @if ($course->personnelSurveyOveralStatistics(auth()->user()->person)?->completed_count == 0)
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 px-4 py-4 sm:py-36 mb-4">
                        <span class="font-semibold">Notice:</span> No students have completed the survey yet.
                    </div>
                @endif
            </div>
            @if ($course->personnelSurveyOveralStatistics(auth()->user()->person)?->completed_count != 0)
                <a href="{{ route('lecturer.survey.details', ['semester' => $semester, 'course' => $course, auth()->user()->person->id]) }}" class="text-blue-600 hover:text-blue-500 hover:underline text-sm font-medium">{{ $course->code }} - {{ $course->section_order }}</a>
                <a href="{{ route('lecturer.survey.details', ['semester' => $semester, 'course' => $course, auth()->user()->person->id]) }}" class="text-blue-600 hover:text-blue-500 hover:underline text-sm font-medium">{{ $course->truncated_name }}</a>
            @else
                <p class="text-gray-700 text-sm font-medium">{{ $course->code }} - {{ $course->section_order }}</p>
                <p class="text-gray-700 text-sm font-medium">{{ $course->truncated_name }}</p>
            @endif
            <dl class="mb-5 flex-grow flex flex-col justify-between">
                <dt class="sr-only">Title</dt>
                <dt class="sr-only">Survey Completion</dt>
                <dd class="text-gray-500 text-sm">
                    @if ($course->students->count() > 0)
                        @if ($course->personnelSurveyOveralStatistics(auth()->user()->person))
                            {{ $course->personnelSurveyOveralStatistics(auth()->user()->person)->completed_count }} from {{ $course->students->count() }} students voted
                        @else
                            0 students voted
                        @endif
                    @else
                        No students enrolled
                    @endif
                </dd>
            </dl>
        </div>
        </li>
        @empty
        <div class="flex items-center col-span-4 p-4 mb-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">No courses found for this semester!</span>
            </div>
        </div>
        @endforelse
    </ul> 
    @endif
</x-layout>