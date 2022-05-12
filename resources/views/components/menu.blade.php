<ul class="flex flex-col md:min-h-screen overflow-hidden w-full md:w-auto fixed md:relative bg-gray-200 list-none text-sm text-gray-500 uppercase select-none font-medium shadow-md md:shadow-none z-20"
  x-data="{open: false}" :class="{'min-h-screen': open}">
  <li class="border-b border-gray-300 md:border-none bg-gray-200 md:bg-transparent">
    <div class="w-full p-3 md:p-6 flex justify-between">
      <a href="/" class="text-red-900">
        @svg('icons/logo-h', 'w-52 md:w-full')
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

  @php
    // TODO: refactor in the student class
    $ongoing = true; //Auth::user()->identity->studyStatus == 'Ongoing';
    $menuItems = [
      'Dashboard' => [ 'link' => '/dashboard', 'icon' => 'icons/dashboard' ],
      'Students' => [ 'link' => route('index'), 'icon' => 'icons/academic' ],
      'Registrations' => [ 'link' => route('student.create'), 'icon' => 'icons/user-plus' ],
      'Personnel' => [ 'link' => route('personnel.index'), 'icon' => 'icons/user-plus' ],
      'Photo' => [ 'link' => route('photo.create'), 'icon' => 'icons/course', 'show' => $ongoing ],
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
    @if(!isset($item['show']) || $item['show'])
      <li :class="{'hidden': !open}" class="md:block hover:bg-white cursor-pointer border-l-4 border-transparent
        {{ '/'.Route::current()->uri === $item["link"]?'text-red-900 border-red-900 bg-white':'' }}" x-cloak>
        <a href="{{ $item['link'] }}" class="flex p-5 items-center space-x-2">
          @svg($item['icon'], 'h-6 w-6')
          <span>{{ $itemName }}</span>
        </a>
      </li>
    @endif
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
