<x-layout title="Courses">
    <!-- This example requires Tailwind CSS v2.0+ -->
    <div x-data="{
      colors: {{ Js::from(config('courseColors')) }},
      courses: {{ Js::from($courses) }},
      dropdownIndex: null,
      toggleDropdown(index) {
        if (this.dropdownIndex === index) {
          this.dropdownIndex = null;
        } else {
          this.dropdownIndex = index;
        }
      }
    }">
      <ul role="list" class="mt-3 grid grid-cols-1 gap-5 sm:gap-6 lg:grid-cols-2 xl:grid-cols-3">
        <template x-for="(course, index) in courses">
          <li class="col-span-1 flex shadow rounded-md">
            <div x-bind:style="'background-color: '+colors[index]" class="flex-shrink-0 flex items-center justify-center w-20 text-white text-sm font-medium rounded-l-md" x-text="course.code"></div>
            <div class="flex-1 flex items-center justify-between border-t border-r border-b border-gray-200 bg-white rounded-r-md overflow-visible">
              <div class="flex-1 px-4 py-2 text-sm overflow-visible truncate">
                <a href="#" class="text-gray-900 font-medium hover:text-gray-600" x-text="course.name.length > 20 ? course.name.substr(0, 20) + '...' : course.name"></a>
                <div class="flex items-center gap-1">
                    <p class="text-gray-500">Attendance:</p> 
                    <span x-text="course.attendancePercent + ' %'"
                        :class="{'bg-green-100 text-green-700': course.attendancePercent >= 66.6, 'bg-yellow-100 text-yellow-800': course.attendancePercent < 66.6}" 
                        class="inline-flex items-center gap-x-1.5 rounded-md px-1.5 py-0.5 text-xs font-medium">
                        <svg class="h-1.5 w-1.5 fill-yellow-500" viewBox="0 0 6 6" aria-hidden="true">
                          <circle cx="3" cy="3" r="3" />
                        </svg>
                    </span>
                </div>
              </div>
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
</x-layout>