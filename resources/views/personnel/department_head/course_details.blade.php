<x-layout>
  <div class="overflow-hidden bg-white shadow sm:rounded-lg pb-6">
    <div class="px-4 py-6 sm:px-6 flex w-full">
      <div>
            <h3 class="text-base font-semibold leading-7 text-gray-900">General Information</h3>
            <p class="max-w-2xl text-sm leading-6 text-gray-500">{{ $course->name }} - {{ $course->lecturer->fullName }}</p>
      </div>
      <div class="flex justify-end w-full items-center gap-4">
        <div>
          <a href="{{ route('print.courseSyllabus', ['course' => $course]) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm whitespace-nowrap">
              Print Syllabus (EN)
          </a>
        </div>
        
          <a href="{{ route('print.courseSyllabus', ['course' => $course, 'lang' => 'sq']) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm whitespace-nowrap">
              Print Syllabus (SQ)
          </a>
      </div>
    </div>
    <div class="border-t border-gray-100">
      <dl class="divide-y divide-gray-100">
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Course Type</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->type }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Lecture Hours</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecture_hour_per_week }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Seminar Hours</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->seminar_hour_per_week }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Laborator Hours</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lab_hour_per_week }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Credit</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->credit }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">ECTS</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->ects }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Description Albanian</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->description_alb }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Description English</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->description_en }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Textbooks</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
            @if ($course->textbooks)
              <ul>
                  @foreach ($course->textbooks as $textbook)
                      <li> <span class="font-semibold">{{ $loop->iteration }}.</span> {{ $textbook->textbook }}</li>
                  @endforeach
              </ul>
            @endif
          </dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">References</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
            @if ($course->references)
              <ul>
                  @foreach ($course->references as $reference)
                      <li> <span class="font-semibold">{{ $loop->iteration }}.</span> {{ $reference->reference }}</li>
                  @endforeach
              </ul>
            @endif
          </dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Objectives Albanian</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->objective_alb }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Objectives English</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->objective_en }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Core Concepts Albanian</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->core_concepts_alb }}</dd>
        </div>
        <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
          <dt class="text-sm font-medium text-gray-900">Core Concepts English</dt>
          <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->core_concepts_en }}</dd>
        </div>
      </dl>
    </div>
  </div> 
  
  <div class="overflow-hidden bg-white shadow sm:rounded-lg mt-5 py-8">
    <div class="sm:flex sm:items-center px-4 sm:px-6">
      <div class="sm:flex-auto">
        <h1 class="text-base font-semibold leading-6 text-gray-900">Course Evaluation Methods</h1>
        {{-- <p class="pb-2 text-sm text-gray-700">For work completed from <time datetime="2022-08-01">August 1, 2022</time> to <time datetime="2022-08-31">August 31, 2022</time>.</p> --}}
      </div>
    </div>
    <div class="sm:px-6 flow-root">
      <table class="min-w-full">
        <colgroup>
          <col class="w-full sm:w-1/2">
          <col class="sm:w-1/6">
          <col class="sm:w-1/6">
          <col class="sm:w-1/6">
        </colgroup>
        <thead class="border-b border-gray-300 text-gray-900">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">In-term studies</th>
            <th scope="col" class="hidden px-3 py-3.5 text-right text-sm font-semibold text-gray-900 sm:table-cell">Quantity</th>
            <th scope="col" class="hidden px-3 py-3.5 text-right text-sm font-semibold text-gray-900 sm:table-cell">Percentage</th>
            <th scope="col" class="py-3.5 pl-3 pr-4 text-right text-sm font-semibold text-gray-900 sm:pr-0"><span class="hidden sm:inline">Total</span> Percentage</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Midterms</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->midterm_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->midterm_percent}} %</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->midterm_count * $course->midterm_percent }} %</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Quizzes</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->quiz_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->quiz_percent }} %</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->quiz_count * $course->quiz_percent }} %</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Projects</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->project_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->project_percent }} %</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->project_count * $course->project_percent }} %</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Term Projects</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->term_project_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->term_project_percent }} %</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->term_project_count * $course->term_project_percent }} %</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Laboratory</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->lab_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->lab_percent }} %</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->lab_count * $course->lab_percent }} %</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Class Participation</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->attendance_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->attendance_percent }} %</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->attendance_count * $course->attendance_percent }} %</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <th scope="row" colspan="3" class="pl-4 pr-3 pt-6 text-left sm:text-right text-sm font-normal text-gray-500 sm:pl-0">Total in-term evaluation percent</th>
            <td class="pl-3 pr-4 pt-6 sm:text-right text-sm text-gray-500 sm:pr-0">{{ $course->total_evaluation_percent }}  %</td>
          </tr>
          <tr>
            <th scope="row" colspan="3" class="pl-4 pr-3 pt-4 text-left sm:text-right text-sm font-normal text-gray-500 sm:pl-0">Final exam percent</th>
            <td class="pl-3 pr-4 pt-4 sm:text-right text-sm text-gray-500 sm:pr-0">{{ $course->final_exam_percent }}  %</td>
          </tr>
          <tr>
            <th scope="row" colspan="3" class="pl-4 pr-3 pt-4 text-left sm:text-right text-sm font-semibold text-gray-900 sm:pl-0">Total</th>
            <td class="pl-3 pr-4 pt-4 sm:text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $course->total_evaluation }}  %</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>



  <div class="overflow-hidden bg-white shadow sm:rounded-lg mt-5 py-8">
    <div class="sm:flex sm:items-center px-4 sm:px-6">
      <div class="sm:flex-auto">
        <h1 class="text-base font-semibold leading-6 text-gray-900">ECTS (Allocated Based on Student) Workload</h1>
        {{-- <p class="pb-2 text-sm text-gray-700">For work completed from <time datetime="2022-08-01">August 1, 2022</time> to <time datetime="2022-08-31">August 31, 2022</time>.</p> --}}
      </div>
    </div>
    <div class="sm:px-6 flow-root">
      <table class="min-w-full">
        <colgroup>
          <col class="w-full sm:w-1/2">
          <col class="sm:w-1/6">
          <col class="sm:w-1/6">
          <col class="sm:w-1/6">
        </colgroup>
        <thead class="border-b border-gray-300 text-gray-900">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Activities</th>
            <th scope="col" class="hidden px-3 py-3.5 text-right text-sm font-semibold text-gray-900 sm:table-cell">Quantity</th>
            <th scope="col" class="hidden px-3 py-3.5 text-right text-sm font-semibold text-gray-900 sm:table-cell">Duration (hours)</th>
            <th scope="col" class="py-3.5 pl-3 pr-4 text-right text-sm font-semibold text-gray-900 sm:pr-0"><span class="hidden sm:inline">Total</span> Workload (hours)</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Course Duration (Including the exam week : 16 x Total course hours)</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">16</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->duration_hours}}</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ 16 * $course->duration_hours }}</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Hours for off-the-classroom study (Pre-study, practice)</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->off_classroom_study_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->off_classroom_study_hour }}</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->off_classroom_study_count * $course->off_classroom_study_hour }}</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Assignments</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->assignment_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->assignment_hour }}</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->assignment_count * $course->assignment_hour }}</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Midterms</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->midterm_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->midterm_hour }}</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->midterm_count * $course->midterm_hour }}</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Final examination</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">1</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->final_hour }}</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->final_hour }}</td>
          </tr>
          <tr class="border-b border-gray-200">
            <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
              <div class="font-medium text-gray-900">Other</div>
            </td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->other_count }}</td>
            <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->other_hour }}</td>
            <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->other_count * $course->other_hour }}</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <th scope="row" colspan="3" class="pl-4 pr-3 pt-6 text-left sm:text-right text-sm font-normal text-gray-500 sm:pl-0">Total Work Load</th>
            <td class="pl-3 pr-4 pt-6 sm:text-right text-sm text-gray-500 sm:pr-0">{{ $course->total_workload }}</td>
          </tr>
          <tr>
            <th scope="row" colspan="3" class="pl-4 pr-3 pt-4 text-left sm:text-right text-sm font-normal text-gray-500 sm:pl-0">Total Work Load / 25 (hours)</th>
            <td class="pl-3 pr-4 pt-4 sm:text-right text-sm text-gray-500 sm:pr-0">{{ number_format($course->total_workload_over_twenty_five, 2) }}</td>
          </tr>
          <tr>
            <th scope="row" colspan="3" class="pl-4 pr-3 pt-4 text-left sm:text-right text-sm font-semibold text-gray-900 sm:pl-0">ECTS</th>
            <td class="pl-3 pr-4 pt-4 sm:text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $course->ects }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>


  <div class="overflow-hidden bg-white shadow sm:rounded-lg pb-6 mt-5">
    <div class="px-4 py-6 sm:px-6">
      <h3 class="text-base font-semibold leading-7 text-gray-900">Course Outcomes</h3>
      <p class="max-w-2xl text-sm leading-6 text-gray-500">Course outcomes in both languages.</p>
    </div>
    <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
      <dt class="text-sm font-medium text-gray-900">Albanian</dt>
      <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
        @if ($course->syllabusAlb)
          <ul>
              @foreach ($course->syllabusAlb?->outcomes as $outcome)
                  <li> <span class="font-semibold">{{ $loop->iteration }}.</span> {{ $outcome->text }}</li>
              @endforeach
          </ul>
        @endif
      </dd>
    </div>
    <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
      <dt class="text-sm font-medium text-gray-900">English</dt>
      <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
        @if ($course->syllabusEn)
          <ul>
              @foreach ($course->syllabusEn?->outcomes as $outcome)
                  <li> <span class="font-semibold">{{ $loop->iteration }}.</span> {{ $outcome->text }}</li>
              @endforeach
          </ul>
        @endif
      </dd>
    </div>
  </div> 

  <div class="overflow-hidden bg-white shadow sm:rounded-lg mt-5">
    <div class="px-4 py-6 sm:px-6">
      <h3 class="text-base font-semibold leading-7 text-gray-900">Course outlines</h3>
      <p class="max-w-2xl text-sm leading-6 text-gray-500">Course outlines in both languages.</p>
    </div>
    @php
      $englishOutlines = $course->syllabusEn->outlines;
    @endphp
    @foreach ($course->syllabusAlb->outlines as $outline)
    <div class="sm:flex gap-4 space-y-2 sm:space-y-0 px-4 pb-6 sm:px-6">
      <div class="flex-1 p-2 border border-blue-200 bg-blue-50 rounded">
        <div class="text-sm font-medium leading-6 text-gray-900">{{ $outline->order }}. week - Shqip</div>
        <div class="text-sm leading-6 text-gray-700">{{ $outline->text }}</div>
      </div>
      <div class="flex-1 p-2 border border-blue-200 bg-blue-50 rounded">
        <div class="text-sm font-medium leading-6 text-gray-900">{{ $outline->order }}. week - English</div>
        <div class="text-sm leading-6 text-gray-700">{{ $englishOutlines->where('order', $outline->order)->first()?->text }}</div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="overflow-hidden bg-white shadow sm:rounded-lg mt-5">
      <div class="px-4 py-6 sm:px-6">
        <h3 class="text-base font-semibold leading-7 text-gray-900">Outline Albanian</h3>
        <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Personal details and application.</p>
      </div>
      <div class="border-t border-gray-100">
        @foreach ($course->syllabusAlb->outlines as $outline) 
        <dl class="divide-y divide-gray-100">
          <div class="sm:col-span-2 px-4 sm:px-6 py-2 border-t border-gray-200">
            <dt class="text-sm font-medium leading-6 text-gray-900">{{ $outline->order }}. week</dt>
            <dd class="text-sm leading-6 text-gray-700">{{ $outline->text }}</dd>
          </div>
        </dl>
        @endforeach
      </div>
    </div>  
    <div class="overflow-hidden bg-white shadow sm:rounded-lg mt-5">
      <div class="px-4 py-6 sm:px-6">
        <h3 class="text-base font-semibold leading-7 text-gray-900">Outline English</h3>
        <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Personal details and application.</p>
      </div>
      <div class="border-t border-gray-100">
        @foreach ($course->syllabusEn->outlines as $outline) 
        <dl class="divide-y divide-gray-100">
          <div class="sm:col-span-2 px-4 sm:px-6 py-2 border-t border-gray-200">
            <dt class="text-sm font-medium leading-6 text-gray-900">{{ $outline->order }}. week</dt>
            <dd class="text-sm leading-6 text-gray-700">{{ $outline->text }}</dd>
          </div>
        </dl>
        @endforeach
      </div>
    </div>  
  </div> --}}
</x-layout>