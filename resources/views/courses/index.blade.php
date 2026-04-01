<x-layout title="{{ __('Courses') }}">
  <script>
      console.log({{ Js::from($courses) }})
    
  </script>
<div x-data="{
  colors: {{ Js::from(config('courseColors')) }},
  courses: {{ Js::from($courses) }}.sort((a, b) => {
  const [lettersA, numberA] = a.code.split(' ');
  const [lettersB, numberB] = b.code.split(' ');

  const numDiff = parseInt(numberA, 10) - parseInt(numberB, 10);
  if (numDiff !== 0) return numDiff; // sort by number first

  return lettersA.localeCompare(lettersB); // then by letters
}),
  dropdownIndex: null,
  toggleDropdown(index) {
    if (this.dropdownIndex === index) {
      this.dropdownIndex = null;
    } else {
      this.dropdownIndex = index;
    }
  }
}">
  <ul role="list" class="flex flex-col _grid _grid-cols-1 gap-5 sm:gap-6 _lg:grid-cols-2 _xl:grid-cols-3">
    <template x-for="(course, index) in courses">
      <li class="col-span-1 flex shadow rounded-md">
        <div x-bind:style="'background-color: '+colors[index]" class="pt-4 flex-col flex-shrink-0 flex items-center justify-center w-24 text-white text-sm font-medium rounded-l-md">
          <span x-text="course.code + ' - ' + course.section_order"></span>
          <span class="text-xs capitalize font-light text-gray-50" x-text="`${course.version.language}`"></span>
        </div>
        <div class="p-2 flex-1 flex flex-col items-center justify-between border-t border-r border-b border-gray-200 bg-white rounded-r-md overflow-visible">
          <div class="flex-1 px-2 py-2 text-sm flex justify-between w-full gap-2">
            <button :href="`/course/${course.id}/syllabus`" class="text-left text-gray-900 text-lg font-medium hover:text-gray-600 whitespace-wrap" x-text="course.name_en"></button>
            <p class="text-gray-500 self-start text-right whitespace-nowrap" x-text="(course.approvedStudents?.length || 0) +' {{ __('Students') }}'"></p>
          </div>
          <div class="flex w-full justify-between flex-col md:flex-row gap-2">
            <a :href="`/course/${course.id}/syllabus`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 md:py-2 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50 md:bg-sky-100">{{ __('Syllabus') }}</a>
            <a :href="`/course/${course.id}/attendance`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 md:py-2 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50 md:bg-sky-100">{{ __('Attendance') }}</a>
            <a :href="`/course/${course.id}/students`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 md:py-2 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50 md:bg-sky-100">{{ __('Students') }}</a>
            <template x-if="course.contentStatus !== 'approved'">
              <div class="cursor-not-allowed w-full text-center text-sm text-gray-400 font-medium px-2 py-1 border border-gray-200 rounded bg-gray-100">
                {{ __('Evaluation') }}
                  <template x-if="course.contentStatus == 'waiting'">
                    <span> (awaiting approval)</span>
                  </template>
                  <template x-if="course.contentStatus !== 'waiting' && course.contentStatus !== 'approved'">
                    <span> (awaiting submission)</span>
                  </template>
              </div>
            </template>
            <template x-if="course.contentStatus === 'approved'">
              <a :href="`/course/${course.id}/evaluation`"
                class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 md:py-2 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50 md:bg-sky-100">
                {{ __('Evaluation') }}
              </a>
            </template>
 
            {{--
              <a target="_blank" :href="`/course/${course.id}/attendance-list`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50">{{ __('Print Lecture Attendance List') }}</a>

              <a target="_blank" :href="`/course/${course.id}/lecture/attendance-list`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50">{{ __('Print Lecture Attendance List') }}</a>
              <a target="_blank" :href="`/course/${course.id}/seminar/attendance-list`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50"
              x-show="course.seminar_hour_per_week > 0">{{ __('Print Seminar Attendance List') }}</a>
              <a target="_blank" :href="`/course/${course.id}/lab/attendance-list`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50"
              x-show="course.lab_hour_per_week > 0">{{ __('Print Lab Attendance List') }}</a>
              <a target="_blank" :href="`/course/${course.id}/practice/attendance-list`" class="w-full text-center text-sm text-gray-900 font-medium hover:text-gray-600 px-2 py-1 border border-gray-200 rounded hover:cursor-pointer hover:bg-gray-100 bg-sky-50"
              x-show="course.practice_hour_per_week > 0">{{ __('Print Practice Attendance List') }}</a>
              --}}
          </div>
          {{--
            
            <div class="flex-shrink-0 pr-2">
            <div class="relative inline-block text-left overflow-visible">
              <button @click="toggleDropdown(index)" type="button" class="z-10 w-8 h-8 bg-white inline-flex items-center justify-center text-gray-400 rounded-full bg-transparent hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <span class="sr-only">Open options</span>
                <!-- Heroicon name: solid/dots-vertical -->
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                </svg>
              </button>
              <div x-show="dropdownIndex === index" @click.away="dropdownIndex=null"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95"
                    class="origin-top-right absolute z-20 right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div class="py-1" role="none">
                  <a :href="`/course/${course.id}/syllabus`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">{{ __('quick_links.syllabus') }}</a>
                  <a :href="`/course/${course.id}/evaluation`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">{{ __('quick_links.evaluation') }}</a>
                  <a :href="`/course/${course.id}/students`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">{{ __('quick_links.students') }}</a>
                  <a :href="`/course/${course.id}/attendance`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">{{ __('quick_links.attendance') }}</a>
                  <a :href="`/course/${course.id}/exams`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">{{ __('quick_links.exams') }}</a>
                  <a :href="`/course/${course.id}/grades`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">{{ __('quick_links.grades') }}</a>
                </div>
              </div>
          </div>
          --}}
        </div>
      </li>
    </template>
  </ul>
</div>
</x-layout>
