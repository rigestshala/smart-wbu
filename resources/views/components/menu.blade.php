<ul class="min-h-screen -mb-12 w-1/6 bg-gray-100 list-none text-sm text-gray-500 uppercase select-none font-medium z-20 relative">
  <li>
    <div class="w-full p-6">
      <a href="/" class="text-red-900">
        @svg('icons/logo-h', '')
      </a>
    </div>
  </li>

  @php
    // TODO: refactor in the student class
    $ongoing = true; //Auth::user()->identity->studyStatus == 'Ongoing';
    $menuItems = [
      'Dashboard' => [ 'link' => '/dashboard', 'icon' => 'icons/dashboard' ],
      'Students' => [ 'link' => route('index'), 'icon' => 'icons/academic' ],
      'Registrations' => [ 'link' => route('student.create'), 'icon' => 'icons/user-plus' ],
      // 'Courses' => [ 'link' => '/courses', 'icon' => 'icons/course', 'show' => $ongoing ],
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
      <li class="hover:bg-gray-200 cursor-pointer border-l-4 border-transparent
        {{ '/'.Route::current()->uri === $item["link"]?'text-red-900 border-red-900 bg-gray-200':'' }}">
        <a href="{{ $item['link'] }}" class="flex p-5 items-center space-x-2">
          @svg($item['icon'], 'h-6 w-6') 
          <span>{{ $itemName }}</span>
        </a>
      </li>
    @endif
  @endforeach
</ul>

{{-- <ul class="min-h-screen -mb-12 w-1/6 left-1/6 bg-gray-200 list-none text-sm text-center text-gray-500 select-none z-10 shadow-md absolute">
  @foreach(['COM 101 - 1', 'CMP 131 -2'] as $course)
    <li class="flex p-5 items-center space-x-2 hover:bg-gray-300 cursor-pointer font-medium">
      @svg('icons/dot', 'h-6 w-6')
      <span>{{ $course }}</span>
    </li>
  @endforeach
</ul> --}}
