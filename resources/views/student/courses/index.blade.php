<x-layout title="Courses">
@if (auth()->user()->is_student && !auth()->user()->person->has_register_semester_courses)
  <div class="flex items-center p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
    <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
      <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
    </svg>
    <span class="sr-only">Info</span>
    <div>
      @if(!$courses->isEmpty())
        <span class="font-medium">Info alert!</span> You haven't completed course registration for this semester yet. The courses below are from the previous semester.
      @else
        <span class="font-medium">Info alert!</span> You haven't completed course registration for this semester yet .
      @endif
    </div>
  </div>
@endif

@if(!$courses->isEmpty())
  <div x-data="{
    colors: {{ Js::from(config('courseColors')) }},
    courses: {{ Js::from($courses) }},
    dropdownIndex: null,
    openDropdown(index) {
      if (this.dropdownIndex === index) {
        this.dropdownIndex = null;
      } else {
        this.dropdownIndex = index;
      }
    }
  }">
    <ul role="list" class="grid grid-cols-1 gap-5 sm:gap-6 lg:grid-cols-1 xl:grid-cols-1">
      <template x-for="(course, index) in courses">
        <li class="col-span-1 flex shadow rounded-md">
          <div x-bind:style="'background-color: '+colors[index]" class="flex-shrink-0 flex items-center justify-center w-24 text-white text-sm font-medium rounded-l-md" x-text="course.code + ' - ' +course.section_order"></div>
          <div class="flex-1 flex-col md:flex-row flex items-center justify-between border-t border-r border-b border-gray-200 bg-white rounded-r-md overflow-visible">
            <div class="flex-1 px-4 py-2 text-sm overflow-visible _truncate">
              <a href="#" class="text-gray-900 font-medium hover:text-gray-600" x-text="course.name_en"></a>
              <div class="flex items-center gap-1">
                <p class="text-gray-500" 
                  x-text="course.lecturer.title + ' ' + course.lecturer.first_name + ' ' + course.lecturer.last_name">
                </p>
              </div>
            </div>
        
        
            <div class="w-full p-2 flex-1 flex-col md:flex-row flex gap-3 md:items-center justify-between bg-white rounded-r-md overflow-visible">
              <a :href="course.content_status === 'approved' ? `student/course/${course.id}/syllabus` : '#'" 
                :class="course.content_status === 'approved' ? 'w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50' : 'w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-not-allowed cursor-not-allowed bg-gray-100'"
                  x-text="course.content_status === 'approved' ? '{{ __('Syllabus') }}' : '{{ __('Syllabus (available soon)') }}'"></a>

              @if(false)
              <a :href="course.content_status === 'approved' ? `student/course/${course.id}/grades` : '#'" 
                :class="course.content_status === 'approved' ? 'w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50' : 'w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-not-allowed cursor-not-allowed bg-gray-100'"
                  x-text="course.content_status === 'approved' ? '{{ __('Grades') }}' : '{{ __('Grades (available soon)') }}'"></a>
              @else
              <a :href="`student/course/${course.id}/grades`" 
                class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50"
                  x-text="'Grades'"></a>
              @endif

              <a :href="`student/course/${course.id}/attendance`" 
                class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50">
                {{ __('Attendance') }} <span x-text="`(${course.attendance_percent} %)`"></span>
              </a>

              <!-- <a :href="`student/course/${course.id}/attendance`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50">{{ __('Attendance') }}</a>  -->
            </div>

            <div class="hidden flex-shrink-0 pr-2">
              
              <div class="relative inline-block text-left overflow-visible">
                <button @click="openDropdown(index)" type="button" class="z-10 w-8 h-8 bg-white inline-flex items-center justify-center text-gray-400 rounded-full bg-transparent hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                  <span class="sr-only">Open options</span>
                  <!-- Heroicon name: solid/dots-vertical -->
                  <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                  </svg>
                </button>
                <div x-show="dropdownIndex === index"
                      x-transition:enter="transition ease-out duration-100"
                      x-transition:enter-start="transform opacity-0 scale-95"
                      x-transition:enter-end="transform opacity-100 scale-100"
                      x-transition:leave="transition ease-in duration-75"
                      x-transition:leave-start="transform opacity-100 scale-100"
                      x-transition:leave-end="transform opacity-0 scale-95"
                      class="origin-top-right absolute z-20 right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                  <div class="py-1" role="none">
                    <a :href="`student/course/${course.id}/syllabus`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Syllabus</a>
                    {{-- <a :href="`/course/${course.id}/evaluation`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Evaluation</a> --}}
                    {{-- <a :href="`/course/${course.id}/students`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Students</a> --}}
                    <a :href="`student/course/${course.id}/attendance`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Attendance</a>
                    <a :href="`student/course/${course.id}/exams`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Exams</a>
                    <a :href="`student/course/${course.id}/grades`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a>
                  </div>
                </div>
              </div>
          </div>
        </li>
      </template>
    </ul>
  </div>
@endif
</x-layout>