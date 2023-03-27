<x-layout title="Courses">
  {{-- <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
      @foreach ($courses as $course)
      <li class="col-span-1 flex flex-col text-center bg-white rounded-lg shadow divide-y divide-gray-200">
          <div class="flex-1 flex flex-col p-8">
              <div class="bg-gradient-to-r from-red-500 to-red-900 text-2xl text-gray-50 font-bold py-10 w-full flex-shrink-0 mx-auto rounded-lg">
                  <span class="border-b border-white">{{ $course->code }}</span>
              </div>
            <h3 class="mt-6 text-gray-900 text-sm font-medium">{{ $course->name }}</h3>
          </div>
          <div>
            <div class="flex divide-x divide-gray-200 px-3">
              <div class="w-0 flex-1 flex">
                <a href="{{ route('course.students', $course->id) }}" class="relative -mr-px w-0 flex-1 inline-flex group items-start justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-bl-lg hover:text-gray-500">
                  @svg('icons/users', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')         
                  <span class="pl-3">Students</span>
                </a>
              </div>
              <div class="w-0 flex-1 flex pl-3">
                <a href="{{ route('course.syllabus.show', $course->id) }}" class="relative w-0 flex-1 inline-flex items-start group justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-br-lg hover:text-gray-500">
                  @svg('icons/pencil-square', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')       
                  <span class="ml-3">Syllabus</span>
                </a>
              </div>
            </div>
          </div>
          <div>
            <div class="flex divide-x divide-gray-200 mx-3">
              <div class="w-0 flex-1 flex">
                <a href="{{ route('course.evaluation.show', $course->id) }}" class="relative -mr-px w-0 flex-1 inline-flex group items-start justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-bl-lg hover:text-gray-500">
                  @svg('icons/calculator', 'w-5 h-5 text-gray-500 group-hover:text-gray-600') 
                  <span class="ml-3">Evaluation</span>
                </a>
              </div>
              <div class="w-0 flex-1 flex pl-3">
                <a href="{{ route('course.attendance.index', $course->id) }}" class="relative w-0 flex-1 inline-flex items-start group justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-br-lg hover:text-gray-500">
                  @svg('icons/users', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')
                  <span class="ml-3">Attendance</span>
                </a>
              </div>
            </div>
          </div>
          <div>
            <div class="flex divide-x divide-gray-200 mx-3">
              <div class="w-0 flex-1 flex">
                <a href="mailto:janecooper@example.com" class="relative -mr-px w-0 flex-1 inline-flex group items-start justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-bl-lg hover:text-gray-500">
                  @svg('icons/document', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')
                  <span class="ml-3">Exams</span>
                </a>
              </div>
              <div class="w-0 flex-1 flex pl-3">
                <a href="tel:+1-202-555-0170" class="relative w-0 flex-1 inline-flex items-start group justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-br-lg hover:text-gray-500">
                  @svg('icons/scale', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')
                  <span class="ml-3">Grades</span>
                </a>
              </div>
            </div>
          </div>
        </li>
      @endforeach
    
      <!-- More people... -->
  </ul> --}}


  <!-- This example requires Tailwind CSS v2.0+ -->
<div x-data="{
  colors: ['#db2777', '#9333ea', '#eab308', '#22c55e', '#06b6d4', '#e11d48', '#9333ea', '#db2777', '#84cc16'],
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
  {{-- <h2 class="text-gray-500 text-xs font-medium uppercase tracking-wide">Hello</h2> --}}
  <ul role="list" class="mt-3 grid grid-cols-1 gap-5 sm:gap-6 lg:grid-cols-2 xl:grid-cols-3">
    <template x-for="(course, index) in courses">
      <li class="col-span-1 flex shadow rounded-md">
        <div x-bind:style="'background-color: '+colors[index]" class="flex-shrink-0 flex items-center justify-center w-20 text-white text-sm font-medium rounded-l-md" x-text="course.code"></div>
        <div class="flex-1 flex items-center justify-between border-t border-r border-b border-gray-200 bg-white rounded-r-md overflow-visible">
          <div class="flex-1 px-4 py-2 text-sm overflow-visible truncate">
            <a href="#" class="text-gray-900 font-medium hover:text-gray-600" x-text="course.name.length > 20 ? course.name.substr(0, 20) + '...' : course.name"></a>
            <p class="text-gray-500" x-text="course.students.length +' Students'"></p>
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
                  <a :href="`/course/${course.id}/syllabus`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Syllabus</a>
                  <a :href="`/course/${course.id}/evaluation`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Evaluation</a>
                  <a :href="`/course/${course.id}/students`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Students</a>
                  <a :href="`/course/${course.id}/attendance`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Attendance</a>
                  <a :href="`/course/${course.id}/exams`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Exams</a>
                  <a :href="`/course/${course.id}/grades`" class="text-gray-700 hover:cursor-pointer hover:bg-gray-100 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a>
                </div>
              </div>
          </div>
        </div>
      </li>
    </template>
  </ul>
</div>
</x-layout>