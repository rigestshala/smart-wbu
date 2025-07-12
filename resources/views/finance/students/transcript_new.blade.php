<x-layout>
  <div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        @cannot('student_affairs')
          <h1 class="text-xl font-semibold text-gray-900">{{ $student->fullname }} Student transcript</h1>
        @endcannot
        @can('student_affairs')
          <a href="{{ route('student.show', $student->id) }}" class="text-xl font-semibold text-blue-600 hover:underline hover:text-blue-500">{{ $student->fullname }}</a>
        @endcan
        <p class="text-sm text-gray-700">A list of all student courses including their code, name, ects and grade.</p>
      </div>
      <div class="sm:mt-0 sm:ml-16 sm:flex-none">
        @can('student')
        @if ($student->status == 'ongoing')
          <a href="{{ route('print.transcript.unofficial', ['student' => $student, 'lang' => 'sq']) }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-primary-darker focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 sm:w-auto">Download unofficial transcript</a>
        @endif
        @endcan
      </div>
    </div>
    
    @if (!$failedCourses->isEmpty())
    <div class="-mx-4 mt-2 mb-5 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th colspan="10" class="border-b py-2 pl-4 bg-red-200 text-left text-red-600 font-semibold">Failed Courses</th>
          </tr>
          <tr>
            <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-2 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name</th>
            <th scope="col" class="hidden px-3 py-2 text-center text-sm font-semibold text-gray-900 sm:table-cell">Credits</th>
            <th scope="col" class="hidden px-3 py-2 text-center text-sm font-semibold text-gray-900 sm:table-cell">ECTS</th>
            <th scope="col" class="hidden px-3 py-2 text-center text-sm font-semibold text-gray-900 sm:table-cell">Points</th>
            <th scope="col" class="px-3 py-2 text-center text-sm font-semibold text-gray-900">Coefficient</th>
            <th scope="col" class="text-center text-sm font-medium">Grade</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
          @foreach ($failedCourses as $failedGrade)
          @php
            $course = \App\Models\Course::find($failedGrade->course_id)
          @endphp
          <tr>
            <td class="w-full max-w-0 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
              {{ $course->code }}
              <dl class="font-normal lg:hidden">
                <dt class="sr-only">Name</dt>
                <dd class="mt-1 truncate text-gray-700">{{ $course->name }}</dd>
                <dt class="sr-only sm:hidden">ECTS</dt>
                <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS: {{ $course->ects }}</dd>
              </dl>
            </td>
            <td class="hidden px-3 py-2 text-sm text-gray-500 lg:table-cell">{{ $course->name }}</td>
            <td class="hidden px-3 py-2 text-center text-sm text-gray-500 sm:table-cell">{{ $course->credit }}</td>
            <td class="hidden px-3 py-2 text-center text-sm text-gray-500 sm:table-cell">{{ $course->ects }}</td>
            <td class="hidden px-3 py-2 text-center text-sm text-gray-500 sm:table-cell">{{ $failedGrade->grade_point }}</td>
            <td class="px-3 py-2 text-center text-sm text-gray-500">{{ number_format($failedGrade['evaluation']['overfour'], 2) ?? '-' }}</td>
            <td class="py-2 px-6 sm:px-3 text-center bg-red-200 text-sm border-b border-gray-100 font-medium">
              {{ $failedGrade->grade_letter }}
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif

    {{-- @if(request()->has('test'))
      @dd($transcriptData)
    @endif --}}

    @if(!$transcriptData)
    <div class="flex items-center p-4 my-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
      <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
      </svg>
      <span class="sr-only">Info</span>
      <div>
        <span class="font-medium">No data found for this student.
      </div>
    </div>
    @else
      <div class="-mx-4 mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
        <table class="min-w-full divide-y divide-gray-300">
          @foreach ($transcriptData as $data)
          @if(count($data) === 0) @continue @endif
          @if($data['grades']->isEmpty()) @continue @endif
          {{-- @dd($data) --}}
          <thead class="bg-gray-50">
            <tr>
              {{-- <th colspan="10" class="border-b py-2 pl-5 bg-yellow-100 text-left text-gray-800 font-semibold">{{ $data['semester']->name }} {{ $data['semester']->academicYear?->name }}</th> --}}
              <th colspan="10" class="border-b py-2 pl-5 bg-primary-darker text-left text-gray-100 font-semibold">{{ $data['semester']->name }} {{ $data['semester']->academicYear?->name }}</th>
            </tr>
            <tr>
              <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
              <th scope="col" class="hidden px-3 py-2 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name</th>
              <th scope="col" class="hidden px-3 py-2 text-center text-sm font-semibold text-gray-900 sm:table-cell">Credits</th>
              <th scope="col" class="hidden px-3 py-2 text-center text-sm font-semibold text-gray-900 sm:table-cell">ECTS</th>
              <th scope="col" class="px-3 py-2 text-center text-sm font-semibold text-gray-900">Points</th>
              <th scope="col" class="px-3 py-2 text-center text-sm font-semibold text-gray-900">Coefficient</th>
              <th scope="col" class="text-center text-sm font-medium">Grade</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            {{-- @if (!empty($data['courses']['include_credit'])) --}}
              @foreach ($data['grades'] as $grade)
              {{-- @dd($grade) --}}
                @php
                  $course = \App\Models\Course::find($grade->course_id)
                @endphp
                <tr>
                  <td class="w-full max-w-0 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                    {{ $course['code'] }}
                    <dl class="font-normal lg:hidden">
                      <dt class="sr-only">Name</dt>
                      <dd class="mt-1 truncate text-gray-700">{{ $course->name }}</dd>
                      <dt class="sr-only sm:hidden">ECTS</dt>
                      <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS: {{ $course->ects }}</dd>
                    </dl>
                  </td>
                  <td class="hidden px-3 py-2 text-sm text-gray-500 lg:table-cell">{{ $course->name }}</td>
                  <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $course->credit }}</td>
                  <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $course->ects }}</td>
                  <td class="px-3 py-2 text-sm text-center text-gray-500">{{ $grade->grade_point }}</td>
                  <td class="px-3 py-2 text-sm text-center text-gray-500">{{ number_format($grade['evaluation']['overfour'], 2) ?? '-'}}</td>
                  <td class="py-2 px-6 sm:px-3 text-center bg-slate-200 text-sm border-b border-gray-100 font-medium">
                    {{ $grade->grade_letter }}
                    @if ($grade->repeat)(R)@endif
                  </td>
                </tr>
              @endforeach
            {{-- @endif --}}
            {{-- @if (!empty($semester['courses']['non_credit']))
              @foreach ($semester['courses']['non_credit'] as $course)
              <tr>
                <td class="w-full max-w-0 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                  {{ $course['code'] }}
                  <dl class="font-normal lg:hidden">
                    <dt class="sr-only">Name</dt>
                    <dd class="mt-1 truncate text-gray-700">{{ $course['name'] }}</dd>
                    <dt class="sr-only sm:hidden">ECTS</dt>
                    <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS: {{ $course['ects'] }}</dd>
                  </dl>
                </td>
                <td class="hidden px-3 py-2 text-sm text-gray-500 lg:table-cell">{{ $course['name'] }}</td>
                <td class="hidden px-3 py-2 text-sm text-gray-500 sm:table-cell">{{ $course['ects'] }}</td>
                <td class="px-3 py-2 text-sm text-gray-500">{{ $course['grade_point'] }}</td>
                <td class="py-2 px-6 sm:px-3 text-center bg-slate-200 text-sm border-b border-gray-100 font-medium">
                  {{ $course['grade_letter'] }}
                </td>
              </tr>
              @endforeach
            @endif
            @foreach ($semester['courses']['include_average'] as $course)
            <tr>
              <td class="w-full max-w-0 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                {{ $course['code'] }}
                <dl class="font-normal lg:hidden">
                  <dt class="sr-only">Name</dt>
                  <dd class="mt-1 truncate text-gray-700">{{ $course['name'] }}</dd>
                  <dt class="sr-only sm:hidden">ECTS</dt>
                  <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS: {{ $course['ects'] }}</dd>
                </dl>
              </td>
              <td class="hidden px-3 py-2 text-sm text-gray-500 lg:table-cell">{{ $course['name'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-gray-500 sm:table-cell">{{ $course['ects'] }}</td>
              <td class="px-3 py-2 text-sm text-gray-500">{{ $course['grade_point'] }}</td>
              <td class="py-2 px-6 sm:px-3 text-center bg-slate-200 text-sm border-b border-gray-100 font-medium">
                {{ $course['grade_letter'] }}
              </td>
            </tr>
            @endforeach --}}
          </tbody>
          @endforeach 
        </table>

        <table class="min-w-full divide-y divide-gray-300">
          <thead class="bg-gray-50">
            <tr>
              <th colspan="8" class="border-b py-2 pl-5 bg-primary-darker text-left text-gray-100 font-semibold">Transcript totals</th>
            </tr>
            <tr>
              <th scope="col" class="py-3.5 pl-4 text-left text-sm font-semibold text-gray-900 sm:pl-6"></th>
              <th scope="col" class="hidden px-3 py-3.5 text-center text-sm font-semibold text-gray-900 lg:table-cell">Credit Attempted</th>
              <th scope="col" class="hidden px-3 py-3.5 text-center text-sm font-semibold text-gray-900 sm:table-cell">Credit Completed</th>
              <th scope="col" class="hidden px-3 py-3.5 text-center text-sm font-semibold text-gray-900 lg:table-cell">ECTS Attempted</th>
              <th scope="col" class="hidden px-3 py-3.5 text-center text-sm font-semibold text-gray-900 sm:table-cell">ECTS Completed</th>
              <th scope="col" class="px-3 py-3.5 text-center text-sm font-semibold text-gray-900">Grade Points</th>
              <th scope="col" class="text-center text-sm font-medium">CGPA</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white">
            <tr>
              <td class="w-full max-w-0 py-2 pl-4 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                Total Institution
                <dl class="font-normal lg:hidden">
                  <dt class="sr-only">ECTS Attempted</dt>
                  <dd class="mt-1 truncate text-gray-700">ECTS Attempted: {{  $transcriptTotals['total_ects'] }}</dd>
                  <dt class="sr-only sm:hidden">ECTS Completed</dt>
                  <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS Completed: {{  $transcriptTotals['total_ects_comp'] }}</dd>
                </dl>
              </td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 lg:table-cell">{{ $transcriptTotals['total_credit'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $transcriptTotals['total_credit_comp'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 lg:table-cell">{{ $transcriptTotals['total_ects'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $transcriptTotals['total_ects_comp'] }}</td>
              <td class="px-3 py-2 text-sm text-center text-gray-500">{{ $transcriptTotals['total_grade_points_overfour'] }}</td>
              <td class="py-2 px-6 sm:px-3 text-center bg-slate-200 text-sm border-b border-gray-100 font-medium">
                {{ $transcriptTotals['total_overfour_average' ]}}
              </td>
            </tr>
            

            {{-- @if ($transcriptData['transfers']['grades']->isNotEmpty()) --}}
            <tr>
              <td class="w-full max-w-0 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                Total Transfer
                <dl class="font-normal lg:hidden">
                  <dt class="sr-only">ECTS Attempted</dt>
                  <dd class="mt-1 truncate text-gray-700">ECTS Attempted: {{ $transcriptTotals['transfer_ects'] }}</dd>
                  <dt class="sr-only sm:hidden">ECTS Completed</dt>
                  <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS Completed: {{ $transcriptTotals['transfer_ects_comp'] }}</dd>
                </dl>
              </td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 lg:table-cell">{{ $transcriptTotals['transfer_credit'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $transcriptTotals['transfer_credit_comp'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 lg:table-cell">{{ $transcriptTotals['transfer_ects'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $transcriptTotals['transfer_ects_comp'] }}</td>
              <td class="px-3 py-2 text-sm text-center text-gray-500">{{  $transcriptTotals['transfer_grade_points_overfour']  }}</td>
              <td class="py-2 px-6 sm:px-3 text-center bg-slate-200 text-sm border-b border-gray-100 font-medium">
                {{ $transcriptTotals['transfer_overfour_average'] }}
              </td>
            </tr>
            {{-- @endif --}}
            <tr>
              <td class="w-full max-w-0 py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                Overall
                <dl class="font-normal lg:hidden">
                  <dt class="sr-only">ECTS Attempted</dt>
                  <dd class="mt-1 truncate text-gray-700">ECTS Attempted: {{ $transcriptTotals['overall_ects'] }}</dd>
                  <dt class="sr-only sm:hidden">ECTS Completed</dt>
                  <dd class="mt-1 truncate text-gray-500 sm:hidden">ECTS Completed: {{ $transcriptTotals['overall_ects_comp'] }}</dd>
                </dl>
              </td>
              {{-- @dd($transcriptData) --}}
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 lg:table-cell">{{ $transcriptTotals['overall_credit'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $transcriptTotals['overall_credit_comp'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 lg:table-cell">{{ $transcriptTotals['overall_ects'] }}</td>
              <td class="hidden px-3 py-2 text-sm text-center text-gray-500 sm:table-cell">{{ $transcriptTotals['overall_ects_comp'] }}</td>
              <td class="px-3 py-2 text-sm text-center text-gray-500">{{ $transcriptTotals['overall_grade_points_overfour'] }}</td>
              <td class="py-2 px-6 sm:px-3 text-center bg-slate-200 text-sm border-b border-gray-100 font-medium">
                {{ $transcriptTotals['overall_overfour_average'] }}
              </td>              
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    @endif
  </div>
</x-layout>