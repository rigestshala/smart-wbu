<x-layout>
<div x-data="{ open: false, lang: '{{ $lang }}' }" x-init="$watch('lang', (value) => window.location.search = `?lang=${value}`)">
  <div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">{{ $course->code }} - {{ $course->section_order }} / {{ $course->name_en }}</h1>
        <p class="text-sm text-gray-700">
          <span class="font-semibold"> Lecturer:</span> {{ $course->lecturer?->fullNameWithTitle }} -
          @if ($course->assistant)
            <span class="font-semibold"> Assistant: </span> {{ $course->assistant?->fullNameWithTitle }} - 
          @endif
          {{ $semester->name_en }} / {{ $semester->academicYear->name }}
        </p>
      </div>
      <div class="m-1 sm:mt-0 sm:ml-16 sm:flex-none">
        <button @click="open = true" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-primary-darker focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 sm:w-auto">
          See Calculation Method
        </button>
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto" onclick="window.print();">Print</button>
      </div>
    </div>
    <dl class="mt-2 sm:mt-1 grid grid-cols-1 gap-5 sm:grid-cols-3">
      <div class="px-4 py-5 bg-white shadow rounded-lg overflow-hidden lg:p-6">
        <dt class="text-sm font-medium text-gray-500 truncate">Students Attended</dt>
        <dd class="mt-1 flex justify-between items-baseline md:block lg:flex">
          <div class="flex items-baseline text-3xl font-semibold text-gray-900">
            {{ $studentsWithSufficientAttendanceCount }}
            <span class="ml-2 text-sm font-medium text-gray-500"> from {{ $course->students->count() }} </span>
          </div>
  
          <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800 md:mt-2 lg:mt-0">
            <span class="sr-only"> Attendance Percent </span>
            {{ $totalAttendancePercentage }} %
          </div>
        </dd>
      </div>
  
      <div class="px-4 py-5 bg-white shadow rounded-lg overflow-hidden lg:p-6">
        <dt class="text-sm font-medium text-gray-500 truncate">Overall Arithmetic Mean</dt>
        <dd class="mt-1 text-3xl font-semibold text-gray-900">
            {{ $overallMean }}
            <span class="ml-2 text-sm font-medium text-gray-500"> from 5.00 </span>
        </dd>
      </div>
  
      <div class="px-4 py-5 bg-white shadow rounded-lg overflow-hidden lg:p-6">
        <dt class="text-sm font-medium text-gray-500 truncate">Overall Percentage</dt>
        <dd class="mt-1 text-3xl font-semibold text-gray-900">
            {{ $overallPercentage }}%
            <span class="ml-2 text-sm font-medium text-gray-500"> from 100% </span>
        </dd>
      </div>
    </dl>
  </div>

  <div class="-mx-4 mt-5 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
    <table class="min-w-full divide-y divide-gray-300">
      <thead class="bg-gray-50">
        <tr>
          <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
            <div class="flex gap-10">
              Questions
              <div class="flex items-center space-y-0 space-x-6">
                <div class="flex items-center">
                  <input id="shqip" name="notification-method" type="radio" x-model="lang" value="sq" class="focus:ring-indigo-500 hover:cursor-pointer h-4 w-4 text-indigo-600 border-gray-300">
                  <label for="shqip" class="ml-1 block text-sm hover:cursor-pointer font-medium text-gray-700">Shqip</label>
                </div>
                <div class="flex items-center">
                  <input id="english" name="notification-method" type="radio" x-model="lang" value="en" class="focus:ring-indigo-500 hover:cursor-pointer h-4 w-4 text-indigo-600 border-gray-300">
                  <label for="english" class="ml-1 block text-sm hover:cursor-pointer font-medium text-gray-700">English</label>
                </div>
              </div>
            </div>
          </th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Mean</th>
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Percentage</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
          @foreach ($questions as $question)
          <tr>
              <td class="w-full max-w-0 py-4 sm:py-1 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                  {{ $loop->iteration }}. {{ $question->text }}
                  <dl class="font-normal lg:hidden">
                  <dt class="sr-only">Mean</dt>
                  <dd class="mt-1 truncate text-gray-700">Mean: {{ $questionStats[$question->id]['mean'] }} / 5.00</dd>
                  <dt class="sr-only sm:hidden">Percentage</dt>
                  <dd class="mt-1 truncate text-gray-500 sm:hidden">
                    Percentage: {{ $questionStats[$question->id]['percentage'] }} %
                    <div class="relative bg-red-600 w-full h-5">
                      <div class="absolute left-0 top-0 bg-lime-500 h-full" style="width: {{ $questionStats[$question->id]['percentage'] }}%"></div>
                      <div class="absolute left-[100%] top-0 bg-red-500 h-full"></div>
                    </div>
                  </dd>
                  </dl>
              </td>
              <td class="hidden px-3 py-4 lg:py-1 text-sm text-gray-500 lg:table-cell">{{ $questionStats[$question->id]['mean'] }} / 5.00</td>
              <td class="hidden px-3 py-4 sm:py-1 text-sm text-gray-500 sm:table-cell">
                {{ $questionStats[$question->id]['percentage'] }} %
                  <div class="relative bg-red-600 w-full h-5">
                      <div class="absolute left-0 top-0 bg-lime-500 h-full" style="width: {{ $questionStats[$question->id]['percentage'] }}%"></div>
                      <div class="absolute left-[100%] top-0 bg-red-500 h-full"></div>
                  </div>
              </td>
          </tr>
          @endforeach
      </tbody>
    </table>
  </div>



  <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" x-transition:enter-start="translate-x-full" x-transition:leave-end="translate-x-full" class="fixed inset-0 overflow-hidden z-50">
    <div class="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
  
    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
      <div class="pointer-events-auto w-screen max-w-2xl">
        <div class="flex h-full flex-col overflow-y-scroll bg-white py-6 shadow-xl">
          <div class="px-4 sm:px-6">
            <div class="flex items-start justify-between">
              <h2 class="text-lg font-medium text-gray-900" id="slide-over-title">Calculation Method</h2>
              <div class="ml-3 flex h-7 items-center">
                <button @click="open = false" type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                  <span class="sr-only">Close panel</span>
                  <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
  
          <!-- Panel Content -->
          <div class="relative mt-6 flex-1 px-4 sm:px-6">
            <div class="space-y-2">
              <p class="text-sm text-gray-600">
                The overall percentage and mean are calculated based on the responses to each survey question. Each response is given a score on a scale from 1 to 5, where:
              </p>
              <ul class="list-disc pl-5 space-y-2">
                <li class="text-sm text-gray-600"><strong>1:</strong> Strongly Disagree</li>
                <li class="text-sm text-gray-600"><strong>2:</strong> Disagree</li>
                <li class="text-sm text-gray-600"><strong>3:</strong> Neutral (Indecisive)</li>
                <li class="text-sm text-gray-600"><strong>4:</strong> Agree</li>
                <li class="text-sm text-gray-600"><strong>5:</strong> Strongly Agree</li>
              </ul>
              <p class="text-sm text-gray-600">
                For this survey, positive responses are considered as scores of 4 and 5, and to ensure a balanced view, half responses of 3 (Neutral/Indecisive) are also treated as positive for the calculation.
              </p>
  
              <!-- Mean and Percentage for Each Question -->
              <div>
                <h4 class="font-semibold text-gray-700">Metrics for Survey Questions</h4>
                <p class="text-sm text-gray-600">
                  For each question, two key metrics are calculated:
                </p>
                <ul class="list-disc pl-5 space-y-2">
                  <li class="text-sm text-gray-600">
                    <strong>Mean (Average Score):</strong>
                    <div class="bg-gray-100 p-2 rounded-md text-sm">
                      <code>Mean = Sum of all answers ÷ Total number of answers</code>
                    </div>
                    <p class="mt-1 text-sm text-gray-600">
                      <strong>Example:</strong>  
                      <ul class="list-disc pl-5 space-y-1">
                        <li>3 students: <code>2</code> (Disagree)</li>
                        <li>4 students: <code>3</code> (Neutral)</li>
                        <li>3 students: <code>4</code> (Agree)</li>
                      </ul>
                      <code>Mean = (2 + 2 + 2 + 3 + 3 + 3 + 3 + 4 + 4 + 4) ÷ 10 = 3.0</code>
                    </p>
                  </li>
                  <li class="text-sm text-gray-600">
                    <strong>Positive Percentage:</strong>
                    <div class="bg-gray-100 p-2 rounded-md text-sm">
                      <code>Percentage = (Positive answers ÷ Total answers) × 100</code>
                    </div>
                    <p class="mt-1 text-sm text-gray-600">
                      Positive answers include scores of <code>4</code>, <code>5</code>, and <code>0.5 × 3</code> (Neutral).  
                      <strong>Example:</strong>  
                      <ul class="list-disc pl-5 space-y-1">
                        <li>3 students: <code>2</code> (Disagree)</li>
                        <li>4 students: <code>3</code> (Neutral)</li>
                        <li>3 students: <code>4</code> (Agree)</li>
                      </ul>
                      <code>Positive answers = (0.5 × 4) + 3 + 3 = 2 + 3 = 5</code>  
                      <code>Percentage = (5 ÷ 10) × 100 = 50%</code>
                    </p>
                  </li>
                </ul>
              </div>
              
              <div>
                <h4 class="font-semibold text-gray-700">Number of Students Attended</h4>
                <p class="text-sm text-gray-600">
                  The number of students who attended a specific course is determined by counting all students who have met the minimum required attendance percentage for the course.
                </p>
                <ul class="list-disc pl-5 space-y-2">
                  <li class="text-sm text-gray-600">
                    <strong>Example:</strong>
                    <div class="bg-gray-100 p-3 rounded-md text-sm space-y-2">
                      <ul class="list-disc pl-5">
                        <li>Total students in the course: <code>5</code></li>
                        <li>Students meeting the minimum attendance: <code>4</code></li>
                      </ul>
                      <p>
                        <strong>Calculation:</strong>  
                        <code>Percentage = (4 ÷ 5) × 100 = 80%</code>  
                      </p>
                      <p>
                        <strong>Result:</strong>  
                        <code>4 out of 5 students (80%) attended the course.</code>
                      </p>
                    </div>
                  </li>
                </ul>
              </div>              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</x-layout>