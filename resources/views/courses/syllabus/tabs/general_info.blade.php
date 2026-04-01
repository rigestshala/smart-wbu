<x-card>
    <div class="px-2 py-8">
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.course_name_en') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 w-full font-semibold sm:w-2/3">{{ $course->name_en }}</p>
      </div>

      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
      <!-- <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('Course name') }}<span class="float-right pr-1 hidden sm:block">: </span></p> -->
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.course_name_sq') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 w-full font-semibold sm:w-2/3">{{ $course->name }}</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.course_code') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 font-semibold w-full sm:w-2/3">{{ $course->code }}</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <!-- Label Section -->
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">
            {{ __('courses/syllabus.course_type') }}
            {{-- <span class="float-right pr-1 hidden sm:block">:</span> --}}
        </p>
        
        <!-- Content Section -->
        <div class="text-sm leading-6 text-gray-700 w-full sm:w-2/3">
          @if (!is_null($course->programs))
            <ul class="list-disc list-inside">
              @foreach ($course->programs as $program)
                @php
                    // Filter the curriculum courses for the matching course definition version ID
                    $courseInCurricula = $program->curricula->courses
                        ->where('pivot.course_definition_version_id', $course->version_id)
                        ->first();
                    
                    $type = $courseInCurricula->pivot->type ?? 'N/A'; // Access pivot type or set default
                @endphp
                <li>
                    <span class="font-semibold">{{ $type }}</span>
                    <span class="text-gray-600">({{ $program->name }})</span>
                </li>
              @endforeach
            </ul>
          @else
            <p class="text-sm leading-6 text-gray-700 font-semibold w-full sm:w-2/3">{{ $course->type }}</p>
          @endif
        </div>
    </div>
    
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
          <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.department') }}<span class="float-right pr-1 hidden sm:block"></span></p>
          <div class="text-sm leading-6 text-gray-700 w-full sm:w-2/3">
            <ul class="list-disc list-inside">
              @foreach ($course->programs?->map->department->unique() ?? [] as $department)
                <li>{{ $department->translated_name }}</li>
              @endforeach
              @if (is_null($course->programs))
                <li>&mdash;</li>
              @endif
            </ul>
          {{-- $course->department->translated_name --}}
        
        </div>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.lecture_hours') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 w-full sm:w-2/3">{{ $course->lecture_hour_per_week }} hour(s) / week</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.seminar_hours') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 w-full sm:w-2/3">{{ $course->seminar_hour_per_week }} hour(s) / week</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.lab_hours') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 w-full sm:w-2/3">{{ $course->lab_hour_per_week }} hour(s) / week</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.practice_hours') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-sm leading-6 text-gray-700 w-full sm:w-2/3">{{ $course->practice_hour_per_week }} hour(s) / week</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.credit') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-gray-900 font-semibold text-sm w-full sm:w-2/3">{{ $course->credit }}</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 py-3">
        <p class="text-sm font-medium leading-6 text-gray-900 w-full sm:w-1/3">{{ __('courses/syllabus.ects') }}<span class="float-right pr-1 hidden sm:block">: </span></p>
        <p class="text-gray-900 font-semibold text-sm w-full sm:w-2/3">{{ $course->ects }}</p>
      </div>
    </div>
</x-card>
