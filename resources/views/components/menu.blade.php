<ul class="flex flex-col md:min-h-screen overflow-hidden w-full md:w-auto fixed md:relative bg-slate-900 list-none text-sm text-gray-500 select-none font-medium shadow-md md:shadow-none z-20"
  x-data="{open: false}" :class="{'min-h-screen': open}">
  <li class="border-b border-gray-300 md:border-none bg-gray-50 md:bg-transparent">
    <div class="w-full p-3 md:p-4 flex justify-between text-slate-900">
      <a href="/" class="text-red-900 md:text-gray-50">
        @svg('icons/logo-h', 'w-52 md:w-1.2')
      </a>
      <div @click="()=>open = !open" class="md:hidden flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"
          class="icon icon-tabler icon-tabler-menu-2 h-10 w-10">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
          <line x1="4" y1="6" x2="20" y2="6" class="transition transform origin-top"
            :class="{'rotate-45 translate-y-2 translate-x-1': open}"/>
          <line x1="4" y1="12" x2="20" y2="12" class="transition transform origin-center"
            :class="{'scale-x-0': open}"/>
          <line x1="4" y1="18" x2="20" y2="18" class="transition transform origin-bottom"
            :class="{'-rotate-45 -translate-y-2 translate-x-1': open}"/>
        </svg>
      </div>
    </div>
  </li>

   
  <div class="md:flex flex-col md:flex-row w-full" x-data="{show: false}">
    <div @click.away="open = false" class="flex flex-col w-full md:w-64 text-gray-700 _dark-mode:text-gray-200 _dark-mode:bg-gray-800 flex-shrink-0" x-data="{ open: false }">
      <nav :class="{'block': open, 'hidden': !open}" class="flex-grow md:block p-2">
        <div @click.away="open = false" class="relative" x-data="{ open: false }" @mouseover.away = "show = false">
          <button @click="open = !open" @mouseover="show = true" class="flex flex-row items-center w-full md:block px-4 py-3 mt-2 text-sm font-semibold text-left text-gray-200 bg-slate-800 hover:bg-slate-800 rounded-lg">
            <span class="uppercase">Dropdown</span>
            <span class="float-right bg-slate-700 rounded" x-show="show" @mouseout="show = false">
                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </span>
          </button>
          <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="right-0 w-full mt-2 origin-top-right rounded-md" style="display: none;">
            <div>
              <a class="block px-4 py-3 mt-2 text-sm text-gray-200 font-semibold bg-transparent rounded-lg md:mt-0 border border-transparent hover:bg-slate-800 hover:border-red-800 rounded-lg capitalize" href="#">Subject #1</a>
              <a class="block px-4 py-3 mt-2 text-sm text-gray-200 font-semibold bg-transparent rounded-lg md:mt-0 border border-transparent hover:bg-slate-800 hover:border-red-800 rounded-lg capitalize" href="#">Subject #2</a>
              <a class="block px-4 py-3 mt-2 text-sm text-gray-200 font-semibold bg-transparent rounded-lg md:mt-0 border border-transparent hover:bg-slate-800 hover:border-red-800 rounded-lg capitalize" href="#">Subject #3</a>
            </div>
          </div>
        </div>
      </nav>
    </div>
  </div>

  <div class="md:flex flex-col md:flex-row w-full" x-data="{show: false}">
    <div @click.away="open = false" class="flex flex-col w-full md:w-64 text-gray-700 _dark-mode:text-gray-200 _dark-mode:bg-gray-800 flex-shrink-0" x-data="{ open: false }">
      <nav :class="{'block': open, 'hidden': !open}" class="flex-grow md:block px-2 mb-2">
        <div @click.away="open = false" class="relative" x-data="{ open: false }" @mouseover.away = "show = false">
          <button @click="open = !open" @mouseover="show = true" class="flex flex-row items-center w-full md:block px-4 py-3 text-sm font-semibold text-left text-gray-200 bg-slate-800 hover:bg-slate-800 rounded-lg">
            <span class="uppercase">Course</span>
            <span class="float-right bg-slate-700 rounded" x-show="show" @mouseout="show = false">
                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </span>
          </button>
          <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="right-0 w-full mt-2 origin-top-right rounded-md" style="display: none;">
            <div>
              <a class="block px-4 py-3 mt-2 text-sm text-gray-200 font-semibold bg-transparent rounded-lg md:mt-0 border border-transparent hover:bg-slate-800 hover:border-red-800 rounded-lg" href="{{ route('syllabus.index') }}">Syllabus</a>
              <a class="block px-4 py-3 mt-2 text-sm text-gray-200 font-semibold bg-transparent rounded-lg md:mt-0 border border-transparent hover:bg-slate-800 hover:border-red-800 rounded-lg" href="{{ route('evaluation.index') }}">Evaluation</a>
              <a class="block px-4 py-3 mt-2 text-sm text-gray-200 font-semibold bg-transparent rounded-lg md:mt-0 border border-transparent hover:bg-slate-800 hover:border-red-800 rounded-lg" href="{{ route('course.index') }}">Students</a>
            </div>
          </div>
        </div>
      </nav>
    </div>
  </div>
 

  @php
    // TODO: refactor in the student class
    $ongoing = true; //Auth::user()->identity->studyStatus == 'Ongoing';
    $menuItems = [
      // 'Dashboard' => [ 'link' => '/dashboard', 'icon' => 'icons/dashboard' ],
      'Students' => [ 'link' => route('student.index'), 'icon' => 'icons/academic', 'roles' => ['bis_student_affairs']],
      'Registrations' => [ 'link' => route('admissions.index'), 'icon' => 'icons/user-plus', 'roles' => ['bis_student_affairs'] ],
      'Personnel' => [ 'link' => route('personnel.index'), 'icon' => 'icons/user-plus', 'roles' => ['bis_human_resources'] ],
      'Applications' => [ 'link' => route('applications.index'), 'icon' => 'icons/user-plus', 'roles' => ['bis_admission'] ],
      'Admissions' => [ 'link' => route('admissions.index'), 'icon' => 'icons/user-plus', 'roles' => ['bis_admission'] ],
      'Fees' => [ 'link' => route('fees.index'), 'icon' => 'icons/money', 'roles' => ['bis_finance']],
      // 'Timetable' => [ 'link' => '/timetable', 'icon' => 'icons/calendar-week', 'show' => $ongoing ],
      // 'Course Selection' => [ 'link' => '/course-selection', 'icon' => 'icons/course-selection' ],
      // 'Course Evaluation' => [ 'link' => '/course-evaluation', 'icon' => 'icons/evaluate' ],
      // 'Academic Progress' => [ 'link' => '/academic-progress', 'icon' => 'icons/progress' ],
      // 'Study Regulations' => [ 'link' => '/regulations', 'icon' => 'icons/regulation' ],
      // 'Student Affairs' => [ 'link' => '/student-affairs', 'icon' => 'icons/academic' ],
      // 'Opportunities' => [ 'link' => '/opportunities', 'icon' => 'icons/gift' ],
      // 'Information' => [ 'link' => '/information', 'icon' => 'icons/information' ],
      // 'Library' => [ 'link' => '/library', 'icon' => 'icons/library' ],
      // 'Settings' => [ 'link' => '/settings', 'icon' => 'icons/settings' ],
      // 'Profile' => [ 'link' => '/profile', 'icon' => 'icons/user' ],
    ];
  @endphp

  @foreach($menuItems as $itemName=>$item)
    @roles($item['roles'])
      <li :class="{'hidden': !open}" class="md:block text-gray-50 hover:bg-slate-800 text-sm border border-transparent hover:border-red-800 transition delay-100 duration-300 cursor-pointer rounded-xl mx-2
        {{ '/'.Route::current()->uri === $item["link"]?'text-red-900 border-red-900 bg-white':'' }}" x-cloak>
        <a href="{{ $item['link'] }}" class="flex p-3 items-center space-x-2">
          @svg($item['icon'], 'h-6 w-6')
          <span>{{ $itemName }}</span>
        </a>
      </li>
    @endroles  
  @endforeach

  <li class="md:hidden flex-grow"></li>
  <li class="md:hidden p-5" :class="{'hidden': !open}" x-cloak>
      <!-- Logout -->
    <a class="border-2 border-red-900 my-3 rounded-lg px-5 py-3 flex justify-center items-center font-medium space-x-2 text-sm transition-colors text-red-900 hover:bg-red-100 cursor-pointer group"
      href="/logout">
      @svg('icons/unlock', 'transition-transform transform group-hover:scale-125 text-red-900')
      <span>Log out</span>
    </a>
  </li>
</ul>
{{-- <ul class="min-h-screen -mb-12 w-1/6 left-1/6 bg-gray-200 list-none text-sm text-center text-gray-500 select-none z-10 shadow-md absolute">
  @foreach(['COM 101 - 1', 'CMP 131 -2'] as $course)
    <li class="flex p-5 items-center space-x-2 hover:bg-gray-300 cursor-pointer font-medium">
      @svg('icons/dot', 'h-6 w-6')
      <span>{{ $course }}</span>
    </li>
  @endforeach
</ul> --}}
