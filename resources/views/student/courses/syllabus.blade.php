<x-layout>

    <div class="px-2 sm:px-0">
        <div class="sm:flex sm:items-center mb-5">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Syllabus for {{ $course->name }}</h1>
            </div>
            <div class="mt-4 sm:mt-0 sm:flex-none flex items-center gap-1">
                @svg('icons/arrow-left', 'h-4, w-4')
                <a href="{{ route('student.courses') }}" class="text-blue-500 font-medium hover:underline hover:text-blue-600">Go Back</a>
            </div>
        </div>
<div x-data="{ selected: 'personalInfo' }" x-cloak>
    <div class="sm:hidden mb-5">
      <label for="tabs" class="sr-only">Select a tab</label>
      <select id="tabs" name="tabs" x-model="selected" class="block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        <option value="personalInfo">Personal Information</option>
        <option value="mainInfo">Main Information</option>
        <option value="courseOutline">Course Outline</option>
        <option value="courseMaterials">Course Materials</option>
        <option value="courseOutcome">Course Outcome</option>
        <option value="courseComponents">Evaluation Methods</option>
      </select>
    </div>
    <div class="hidden sm:block mb-5">
      <nav class="isolate flex divide-x divide-gray-200 rounded-lg shadow" aria-label="Tabs">
        <a href="#" x-on:click.prevent="selected = 'personalInfo'" :class="{ 'text-gray-900 rounded-l-lg': selected === 'personalInfo', 'rounded-l-lg text-gray-500 hover:text-gray-700': selected !== 'personalInfo' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10" aria-current="page">
          <span>Personal Information</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'personalInfo', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'personalInfo' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'mainInfo'" :class="{ 'text-gray-900': selected === 'mainInfo', 'text-gray-500 hover:text-gray-700': selected !== 'mainInfo' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10" aria-current="page">
          <span>Main Information</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'mainInfo', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'mainInfo' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseOutline'" :class="{ 'text-gray-900': selected === 'courseOutline', 'text-gray-500 hover:text-gray-700': selected !== 'courseOutline' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Outline</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseOutline', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseOutline' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseMaterials'" :class="{ 'text-gray-900': selected === 'courseMaterials', 'text-gray-500 hover:text-gray-700': selected !== 'courseMaterials' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Materials</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseMaterials', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseMaterials' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseOutcome'" :class="{ 'text-gray-900': selected === 'courseOutcome', 'text-gray-500 hover:text-gray-700': selected !== 'courseOutcome' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Outcome</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseOutcome', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseOutcome' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseComponents'" :class="{ 'text-gray-900 rounded-r-lg': selected === 'courseComponents', 'rounded-r-lg text-gray-500 hover:text-gray-700': selected !== 'courseComponents' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Components</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseComponents', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseComponents' }"></span>
        </a>
      </nav>
    </div>

    <div x-show="selected === 'personalInfo'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">
        <div class="overflow-hidden bg-white shadow rounded-lg py-5">
            <div class="px-4 sm:px-10">
                <div class="px-4 sm:px-0">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Personal Information</h3>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Personal details and application.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="col-span-2 mt-6 border-t border-gray-100">
                    <dl class="divide-y divide-gray-100">
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Full name</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecturer->fullname }}, {{ $course->lecturer->title }}</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Email</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecturer->email }}</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Office Phone No.</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecturer->office_number }}</dd>
                        </div>
                        {{--
                        
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Website</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">LinkedIn</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Facebook</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Short Bio</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        --}}
                    </dl>
                    </div>
                    <div class="pl-4 sm:pl-10">
                        @if ($course->lecturer->photo)
                            <img src="https://smart.wbu.edu.al/content/photos/personnel/orig/{{ $course->lecturer->photo }}" class="rounded-lg" alt="photo">
                        @else
                            @svg('icons/avatar', 'h-64 text-gray-200 bg-slate-300 rounded-lg')
                        @endif
                    </div>
                </div>
            </div>
        </div>  
    </div>


    <div x-show="selected === 'mainInfo'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">
        <div class="overflow-hidden bg-white shadow rounded-lg py-5">
            <div class="px-4 sm:px-10">
                <div class="px-4 sm:px-0">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Main Information</h3>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Personal details and application.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2">
                    <div class="mt-6 border-t border-gray-100">
                        <dl class="divide-y divide-gray-100">
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Name</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
                                    {{ $course->name }}
                                </dd>
                            </div>

                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Type</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
                                    @php
                                        $courseInCurricula = auth()->user()->person->studyProgram->curricula->courses
                                            ->where('pivot.course_definition_version_id', $course->version_id)
                                            ->first();
                                        
                                        $type = $courseInCurricula->pivot->type ?? 'N/A';
                                    @endphp
                                    {{ $type }}
                                </dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Credit</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->credit }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">ECTS</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->ects }}</dd>
                            </div>
                            {{--
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Languages</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->languages_alb }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Regular Semester</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->semester_order }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                    <dt class="text-sm font-medium leading-6 text-gray-900">Prerequisites</dt>
                                    <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">Studenti duhet të frekuentojë lëndën në masën minimale prej 75%.</dd>
                                </div>
                            --}}
                        </dl>
                    </div>
                    <div class="mt-6 border-t border-gray-100">
                        <dl class="divide-y divide-gray-100">
                            {{--
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Level</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ ucfirst($course->version->level) }}</dd>
                            </div>
                            --}}

                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Lecture Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecture_hour_per_week * 15 }} hour(s) / semester</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Seminar Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->seminar_hour_per_week * 15 }} hour(s) / semester</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Laboratory Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lab_hour_per_week * 15 }} hour(s) / semester</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Practice Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->practice_hour_per_week * 15 }} hour(s) / semester</dd>
                            </div>
                        </dl>
                    </div>
                </div>
                <div class="sm:border-t sm:border-gray-300">
                    <div class="px-4 py-6 sm:px-0">
                        <dt class="text-sm font-medium leading-6 text-gray-900">Course Description</dt>
                        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:mt-0">{{ $course->description_en }}</dd>
                    </div>
                    <div class="px-4 py-6 sm:gap-4 sm:px-0">
                        <dt class="text-sm font-medium leading-6 text-gray-900">Course Objectives</dt>
                        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:mt-0">{{ $course->objective_en }}</dd>
                    </div>
                </div>
            </div>
        </div>  
    </div>

    {{-- course outline --}}
    <div x-show="selected === 'courseOutline'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">
        <div class="overflow-hidden bg-white shadow rounded-lg py-5">
            <div class="px-4 sm:px-10">
                <div class="px-4 sm:px-0">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Course Outlines</h3>
                    <p class="max-w-2xl text-sm leading-6 text-gray-500">Overview of course content.</p>
                </div>
                @if ($course->syllabusEn)
                    @foreach ($course->syllabusEn->outlines as $outline)
                        @php
                            $suffix = '';
                            if ($outline->order === 1 ) {
                                $suffix = 'st';
                            } elseif ($outline->order  === 2 ) {
                                $suffix = 'nd';
                            } elseif ($outline->order === 3 ) {
                                $suffix = 'rd';
                            } else {
                                $suffix = 'th';
                            }
                        @endphp
                        <div class="p-4 sm:grid sm:grid-cols-5 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium text-gray-900 bg-slate-200 p-2 rounded-lg shadow">{{ $outline->order }}<sup>{{ $suffix }}</sup> week</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 bg-blue-100 p-2 rounded-lg shadow sm:col-span-4 sm:mt-0">{{ $outline->text }}</dd>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>  
    </div>
   

    {{-- course materials --}}
    <div x-show="selected === 'courseMaterials'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">
        <div class="overflow-hidden bg-white shadow rounded-lg py-5">
            <div class="px-4 sm:px-10">
                <div class="px-4 sm:px-0">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Course Materials</h3>
                    <p class="max-w-2xl text-sm leading-6 text-gray-500">Overview of course materials.</p>
                </div>
                <div class="p-4 sm:grid sm:grid-cols-5 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium text-gray-900 bg-slate-200 p-2 rounded-lg shadow">Textbooks</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 bg-blue-100 p-2 pl-6 rounded-lg shadow sm:col-span-4 sm:mt-0">
                        <ul class="list-disc">
                            @foreach ($course->textbooks as $textbook)
                                <li>{{ $textbook->textbook }}</li>
                            @endforeach
                        </ul>
                    </dd>
                </div>
                <div class="p-4 sm:grid sm:grid-cols-5 sm:gap-4 sm:px-0">
                    <dt class="text-sm font-medium text-gray-900 bg-slate-200 p-2 rounded-lg shadow">References</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 bg-blue-100 p-2 pl-6 rounded-lg shadow sm:col-span-4 sm:mt-0">
                        <ul class="list-disc">
                            @foreach ($course->references as $reference)
                                <li>{{ $reference->reference }}</li>
                            @endforeach
                        </ul>
                    </dd>
                </div>
            </div>
        </div>  
    </div>

    {{-- course outcome --}}
    <div x-show="selected === 'courseOutcome'"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-90"
     x-transition:enter-end="opacity-100 scale-100">
     <div class="overflow-hidden bg-white shadow rounded-lg py-5">
         <div class="px-4 sm:px-10">
             <div class="px-4 sm:px-0">
                 <h3 class="text-base font-semibold leading-7 text-gray-900">Course Outlines</h3>
                 <p class="max-w-2xl text-sm leading-6 text-gray-500">Overview of course content.</p>
             </div>
            @if ($course->syllabusEn)
                @foreach ($course->syllabusEn->outcomes->sortBy('order') as $outcome)
                    <div class="p-4 sm:grid sm:grid-cols-5 sm:gap-4 sm:px-0">
                        <dt class="text-sm font-medium text-gray-900 bg-slate-200 p-2 rounded-lg shadow">{{ $outcome->order }}</dt>
                        <dd class="mt-1 text-sm leading-6 text-gray-700 bg-blue-100 p-2 rounded-lg shadow sm:col-span-4 sm:mt-0">{{ $outcome->text }}</dd>
                    </div>
                @endforeach
            @endif
         </div>
     </div>  
 </div>
        
     <div x-show="selected === 'courseComponents'" x-data="{
            evaluationComponents: {
                'participation': window.Alpine.reactive({
                    label: 'Participation',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->attendance_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->attendance_percent ?? 0) }}),
                }),
                'seminars_grade': window.Alpine.reactive({
                    label: 'Seminars Grade',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->seminars_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->seminars_percent ?? 0) }}),
                }),
                'project': window.Alpine.reactive({
                    label: 'Project',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->project_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->project_percent ?? 0) }}),
                }),
                'labs': window.Alpine.reactive({
                    label: 'Labs',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->lab_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->lab_percent ?? 0) }}),
                }),
                'practical_assignment': window.Alpine.reactive({
                    label: 'Practical Assignment',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->practical_assignment_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->practical_assignment_percent ?? 0) }}),
                }),
                'presentation': window.Alpine.reactive({
                    label: 'Presentation',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->presentation_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->presentation_percent ?? 0) }}),
                }),
                'quiz': window.Alpine.reactive({
                    label: 'Quiz',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->quiz_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->quiz_percent ?? 0) }}),
                }),
                'midterm': window.Alpine.reactive({
                    label: 'Mid Term',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->midterm_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->midterm_percent ?? 0) }}),
                }),
                'final_exam': window.Alpine.reactive({
                    label: 'Final Exam',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->final_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->final_percent ?? 0) }}),
                }),
                'assignments': window.Alpine.reactive({
                    label: 'Assignments',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assignment_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assignment_percent ?? 0) }}),
                }),
                'assessment1': window.Alpine.reactive({
                    label: 'Assessment 1',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assessment1_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assessment1_percent ?? 0) }}),
                }),
                'assessment2': window.Alpine.reactive({
                    label: 'Assessment 2',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assessment2_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assessment2_percent ?? 0) }}),
                }),
                'assessment3': window.Alpine.reactive({
                    label: 'Assessment 3',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assessment3_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assessment3_percent ?? 0) }}),
                }),
                'assessment4': window.Alpine.reactive({
                    label: 'Assessment 4',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assessment4_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assessment4_percent ?? 0) }}),
                }),
                'assessment5': window.Alpine.reactive({
                    label: 'Assessment 5',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assessment5_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assessment5_percent ?? 0) }}),
                }),
                'assessment6': window.Alpine.reactive({
                    label: 'Assessment 6',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->assessment6_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->assessment6_percent ?? 0) }}),
                }),
                'other': window.Alpine.reactive({
                    label: 'Other',
                    maxQuantity: 10,
                    quantity: Number({{ Js::from($course->other_count ?? 0) }}),
                    percentage: Number({{ Js::from($course->other_percent ?? 0) }}),
                }),
            }
     }">

         <div class="px-5 pt-8">
           <div class="flex flex-row justify-between items-center border-b border-gray-300 w-full pb-2">
                <div class="w-4/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">In-term Studies</p></div>
                <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Quantity</p></div>
                <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Percentage</p></div>
                <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Tot. Percent.</p></div>
            </div>

            <template x-for="(component, componentKey) in evaluationComponents">
                <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                    <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="component.label"></p></div>
                    <div class="w-2/12 flex items-center">
                        <span x-text="component.quantity"></span>
                    </div>
                    <div class="w-2/12">
                        <span x-text="component.percentage"></span>
                    </div>
                    <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="`${component.quantity * component.percentage || 0}%`"></p></div>
                </div>
            </template>
        </div>

            </div>
</div>
</x-layout>