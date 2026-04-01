<x-layout>
@if ($student->suspended)
<div class="flex items-center p-4 mb-6 mt-2 text-sm text-red-800 border border-red-300 rounded-lg bg-red-100 _dark:bg-gray-800 _dark:text-red-400 _dark:border-red-800" role="alert">
  <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
  </svg>
  <span class="sr-only">Info</span>
  <div>
    <span class="font-medium">This student is suspended by Finance Office!</span> Please consult the office before taking further action.
  </div>
</div>
@endif
@if (!$student->document_status)
<div class="flex items-center p-4 mb-6 mt-2 text-sm text-red-800 border border-red-300 rounded-lg bg-red-100 _dark:bg-gray-800 _dark:text-red-400 _dark:border-red-800" role="alert">
  <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
  </svg>
  <span class="sr-only">Info</span>
  <div>
    <span class="font-medium">This student has issues with their documents!</span> Additionally, the student cannot proceed with course semester registration.
  </div>
</div>
@endif
<div class="flex flex-col lg:flex-row mt-4" x-data="load()" x-cloak>
    <div class="flex flex-col lg:flex-row w-full gap-5">
        <div class="w-full lg:w-2/6 space-y-5 relative">
            <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                <div class="absolute -right-2 -top-3 lg:hidden">
                    <a href="{{ route('student.edit', $student->id) }}" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Edit student profile</a>
                </div>
                
                <div class="bg-gradient-to-r from-red-500 to-red-800 py-5">
                  @if ($student->photo)
                    <!-- <img src="https://smart.wbu.edu.al/content/photos/students/orig/{{ $student->photo }}" class="h-48 mx-auto max-w-full rounded"> -->
                    <img src="{{ asset('storage/photos/students/orig/' . $student->photo) }}" class="h-48 mx-auto max-w-full rounded">
                  @else
                  <div class="text-center">
                    @svg('icons/avatar', 'h-48 mx-auto max-w-full rounded-full text-blue-500 bg-blue-50 shadow-lg border border-white')
                  </div>
                  @endif
                </div>
                <div class="px-6 py-4">
                  <div class="flex justify-between items-center mb-4">
                    <div class="font-bold text-base">{{ $student->first_name }} {{ $student->last_name }}</div>
                      <span class="inline-flex items-center gap-x-1.5 rounded-md px-2 py-1 text-xs font-medium 
                          @php
                              switch ($student->status) {
                                  case 'ongoing':
                                      $bgColorClass = 'bg-green-100';
                                      $textColorClass = 'text-green-700';
                                      $svgFillColorClass = 'fill-green-500';
                                      break;
                                  case 'terminated':
                                      $bgColorClass = 'bg-red-100';
                                      $textColorClass = 'text-red-700';
                                      $svgFillColorClass = 'fill-red-500';
                                      break;
                                  default:
                                      $bgColorClass = 'bg-yellow-100';
                                      $textColorClass = 'text-yellow-800';
                                      $svgFillColorClass = 'fill-yellow-600';
                              }
                          @endphp
                          {{ $bgColorClass }} {{ $textColorClass }}">
                          <svg class="h-1.5 w-1.5 {{ $svgFillColorClass }}" viewBox="0 0 6 6" aria-hidden="true">
                              <circle cx="3" cy="3" r="3" />
                          </svg>
                          {{ ucfirst($student->status) }}
                      </span>
                    </div>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/phone', 'h-4 w-4 text-gray-900')</div>
                        <div class="text-gray-600 font-normal text-sm">{{ $student->phone }}</div>
                    </div>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/location', 'h-4 w-4 text-gray-900')</div>
                        <div class="text-gray-600 font-normal text-sm">{{ $student->address }}</div>
                    </div>
                    <p class="text-gray-500 text-sm">Email address</p>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                        <div class="text-gray-600 font-normal text-sm">{{ $student->email }}</div>
                    </div>
                    {{--
                      <p class="text-gray-500 text-sm">Personal email</p>
                      <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                        <div class="text-gray-600 font-normal text-sm">{{ $student->personal_email }}</div>
                      </div>
                    --}}
                  </div>
                </div>
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="text-gray-800" x-data="{ selected: 'option-1' }">
                        <nav class="border-b border-gray-300">
                            <div class="flex justify-start space-x-2 w-full">
                                <div class="" x-bind:class="{ 'border-b-2 border-blue-500': selected === 'option-1' }">
                                    <a href="#option-1" x-on:click="selected = 'option-1'"
                                        class="w-full mb-1 flex items-center justify-center border border-transparent text-sm font-medium rounded-md"
                                        x-bind:class="{ 'text-blue-700 hover:text-blue-800': selected === 'option-1', 'text-gray-500 hover:text-blue-600 duration-300': selected !== 'option-1' }"> 
                                        Documents - Shqip 
                                    </a>
                                </div>
                                <div class="" x-bind:class="{ 'border-b-2 border-blue-500': selected === 'option-2' }">
                                    <a href="#option-2" x-on:click="selected = 'option-2'" 
                                        class="w-full mb-1 flex items-center justify-center border border-transparent text-sm font-medium rounded-md"
                                        x-bind:class="{ 'text-blue-700 hover:text-blue-800': selected === 'option-2', 'text-gray-500 hover:text-blue-600 duration-300': selected !== 'option-2' }"> 
                                        Documents - English 
                                    </a>
                                </div>
                            </div>
                        </nav>
                    
                    
                        <div  x-show="selected === 'option-1'" 
                              x-transition:enter="transition ease-out duration-300"
                              x-transition:enter-start="opacity-0 scale-90"
                              x-transition:enter-end="opacity-100 scale-100"
                              class="pt-4">
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.courseDesc', ['student' => $student, 'lang' => 'sq']) }}" target="blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Course Description List - Shqip</a>
                            </div>
                            {{-- <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                @if ($student->status === 'graduated')
                                  @if ($student->graduation->graduation_date < '2021-01-01')
                                    <a href="https://osmart.wbu.edu.al/student_affairs?action=print_official_transcript_dkfoiauweroiqjofivsaoiojoqfq&lang=sh&student_id={{ $student->id }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a>
                                  @else
                                    <a href="https://bis.staging.beder.edu.al/student/{{ $student->number }}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/sq" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a>
                                  @endif
                                @elseif ($student->status === 'terminated')
                                  @if ($student->termination->date < '2023-01-01')
                                    <a href="https://osmart.wbu.edu.al/student_affairs?action=print_official_transcript_dkfoiauweroiqjofivsaoiojoqfq&lang=sh&student_id={{ $student->id }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a>
                                  @else
                                    <a href="https://bis.staging.beder.edu.al/student/{{ $student->number }}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/sq" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a>
                                  @endif
                                @else --}}
                                  {{-- @if ($student->reg_date < '2021-01-01')
                                    <a href="https://osmart.wbu.edu.al/student_affairs?action=print_official_transcript_dkfoiauweroiqjofivsaoiojoqfq&lang=sh&student_id={{ $student->id }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a>
                                  @else --}}
                                    {{-- <a href="https://bis.staging.beder.edu.al/student/{{ $student->number }}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/sq" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a> --}}
                                  {{-- @endif --}}
                                {{-- @endif
                            </div> --}}
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.transcript.special', ['student' => $student, 'lang' => 'sq']) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500" style="background: aqua; padding-x: 5px;">Transcript - Shqip (Special)</a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.transcript', ['student' => $student, 'lang' => 'sq']) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip</a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.transcript.unofficial', ['student' => $student, 'lang' => 'sq']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Unofficial)</a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a class="text-gray-600 font-normal text-sm hover:text-blue-500 hover:cursor-pointer" target="blank"
                                  @if ($student->status === 'graduated' || $student->status === 'terminated')
                                    x-on:click="showErrorModal('This student cannot have student certificate, </br> because the student has either <strong>graduated</strong> or <strong>terminated</strong> status.')" 
                                  @else
                                    href="{{ route('print.certificate', ['student' => $student, 'lang' => 'sq']) }}"
                                  @endif  
                                >
                                  Student Certificate - Shqip
                                </a>
                            </div>
                            {{-- <div class="flex items-center space-x-2 mb-2.5">
                              <div>@svg('icons/pdf', 'h-6 w-6')</div>
                              <a href="{{ route('print.progressReport', $student->id) }}" target="blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Progress Report</a>
                          </div> --}}
                        </div>

                    
                        <div  x-show="selected === 'option-2'"
                              x-transition:enter="transition ease-out duration-300"
                              x-transition:enter-start="opacity-0 scale-90"
                              x-transition:enter-end="opacity-100 scale-100" 
                              class="pt-4">
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.courseDesc', ['student' => $student, 'lang' => 'en']) }}" target="blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Course Description List - English</a>
                            </div>
                            {{-- <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                @if ($student->status === 'graduated')
                                  @if ($student->graduation->graduation_date < '2021-01-01')
                                    <a href="https://osmart.wbu.edu.al/student_affairs?action=print_official_transcript_dkfoiauweroiqjofivsaoiojoqfq&lang=en&student_id={{ $student->id }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a>
                                  @else
                                    <a href="https://bis.staging.beder.edu.al/student/{{ $student->number }}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/en" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a>
                                  @endif
                                @elseif ($student->status === 'terminated')
                                  @if ($student->termination->date < '2023-01-01')
                                    <a href="https://osmart.wbu.edu.al/student_affairs?action=print_official_transcript_dkfoiauweroiqjofivsaoiojoqfq&lang=en&student_id={{ $student->id }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a>
                                  @else
                                    <a href="https://bis.staging.beder.edu.al/student/{{ $student->number }}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/en" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a>
                                  @endif
                                @else --}}
                                  {{-- @if ($student->reg_date < '2021-01-01')
                                    <a href="https://osmart.wbu.edu.al/student_affairs?action=print_official_transcript_dkfoiauweroiqjofivsaoiojoqfq&lang=en&student_id={{ $student->id }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a>
                                  @else --}}
                                    {{-- <a href="https://bis.staging.beder.edu.al/student/{{ $student->number }}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/en" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a> --}}
                                  {{-- @endif --}}
                                {{-- @endif --}}
                            {{-- </div> --}}
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.transcript.special', ['student' => $student, 'lang' => 'en']) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500" style="background-color: aqua; padding-x: 5px;">Transcript - English (Special)</a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.transcript', ['student' => $student, 'lang' => 'en']) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English</a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                              <div>@svg('icons/pdf', 'h-6 w-6')</div>
                              <a href="{{ route('print.transcript.unofficial', ['student' => $student, 'lang' => 'en']) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Unofficial)</a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a class="text-gray-600 font-normal text-sm hover:text-blue-500 hover:cursor-pointer" target="blank" 
                                  @if ($student->status === 'graduated' || $student->status === 'terminated')
                                    x-on:click="showErrorModal('This student cannot have student certificate, </br> because the student has either <strong>graduated</strong> or <strong>terminated</strong> status.')" 
                                  @else
                                    href="{{ route('print.certificate', ['student' => $student, 'lang' => 'en']) }}"
                                  @endif
                                >
                                  Student Certificate - English
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Registration Documents</div>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/pdf', 'h-6 w-6')</div>
                        <a href="{{ route('print.contract', ['student' => $student, 'lang' => 'sq']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                          Registration Contract - Shqip
                        </a>
                    </div>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/pdf', 'h-6 w-6')</div>
                        <a href="{{ route('print.contract', ['student' => $student, 'lang' => 'en']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                          Registration Contract - English
                        </a>
                    </div>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/pdf', 'h-6 w-6')</div>
                        <a href="{{ route('print.registrationForm', ['student' => $student, 'lang' => 'sq']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                          Registration Form - Shqip
                        </a>
                    </div>
                    <div class="flex items-center space-x-2 mb-2.5">
                        <div>@svg('icons/pdf', 'h-6 w-6')</div>
                        <a href="{{ route('print.registrationForm', ['student' => $student, 'lang' => 'en']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                          Registration Form - English
                        </a>
                    </div>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Student Progress</div>
                    <ul class="list-disc">
                        <li class="ml-5 text-red-800"><a href="{{ route('finance.student.transcript', $student->id) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Current Transcript</a></li>
                        <li class="ml-5 text-red-800"><a href="{{ route('finance.student.transcript.special', $student->id) }}?detailed" class="text-gray-600 font-normal text-sm hover:text-blue-500" style="background: yellow; padding-x: 5px;">Current Transcript (Special)</a></li>
                        <li class="ml-5 text-red-800"><a href="{{ route('finance.student.transcript', $student->id) }}?detailed" class="text-gray-600 font-normal text-sm hover:text-blue-500">Current Transcript (Detailed)</a></li>
                        <li class="ml-5 text-red-800"><a href="{{ route('course_syllabus_recover.student_courses', $student->id) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Student Courses</a></li>
                        <li class="ml-5 text-red-800"><a href="{{ route('course_syllabus_recover.studentCurriculum', [$student->studyProgram->id, $student->curriculum->start_year]) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Student Curriculum</a></li>
                    </ul>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Transfer</div>
                    <ul class="list-disc">
                        <li class="ml-5 text-red-800">
                          <a href="{{ route('student.transfer.create', $student) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Transfer Data</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Exchange</div>
                    <ul class="list-disc">
                        <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Exchange Data
                        </a></li>
                    </ul>
                </div>
            </div>
            @if ($student->status != 'terminated')
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Graduation</div>
                    <ul class="list-disc">
                        <li class="ml-5 text-red-800">
                            <a href="{{ route('student.graduation.create', $student) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Graduation Status</a>
                        </li>
                        <li class="ml-5 text-red-800">
                            <button @click="openDialog=true" class="text-gray-600 font-normal text-sm hover:text-blue-500">Get Graduation Documents</button>
                        </li>
                    </ul>
                </div>
            </div>
            @endif
            @if ($student->status != 'graduated')
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Termination</div>
                    <ul class="list-disc">
                        <li class="ml-5 text-red-800">
                            <button @click="openModal = true" type="button" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Termination Status</button>
                        </li>
                        @if ($student->termination)
                          <li class="ml-5 text-red-800">
                              <a href="{{ route('print.termination.document', $student->id) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">Download Termination Document</a>
                          </li>
                        @endif
                    </ul>
                </div>
            </div>
            @endif
            <div class="rounded-lg overflow-hidden shadow-lg bg-slate-300">
                <div class="px-6 py-4">
                    <div class="border-b border-gray-50 text-gray-500 font-medium text-sm mb-4">Registration Freezing</div>
                    <ul class="list-disc">
                        <li class="ml-5 text-red-800">
                            <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Enter Freezing Status</a>
                        </li>
                        <li class="ml-5 text-red-800">
                            <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Freezing Status</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-4/6 space-y-5 relative">
            <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                <div class="absolute -right-2 -top-3 hidden lg:block">
                    <a href="{{ route('student.edit', $student->id) }}" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Edit student profile</a>
                </div>
                <div class="px-6 py-4">
                  <div class="font-medium text-base text-gray-500 mb-2">Student Information</div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Name - Surname <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->first_name }} {{ $student->last_name }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Matricullation No. <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->matriculation_number }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Student No. <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->number }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Registration Date <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ \Carbon\Carbon::parse($student->reg_date)->format('d M Y') }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Faculty <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->department->faculty->name }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Department <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->department->name }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Program <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->name }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Program Language(s)<span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                      {{ $student->program_languages->map(fn($lang) => $lang->name)->join(', ') }}
                      {{-- {{ $student->program_languages }} --}}
                    </p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Status <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ ucwords($student->status) }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Academic Advisor <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3"> @if ($student->advisor)  {{ $student->advisor->personnel->first_name }} {{ $student->advisor->personnel->last_name }}, {{ $student->advisor->personnel->title }}@endif</p>
                  </div>
                </div>
            </div>
            
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                  <div class="font-medium text-base text-gray-500 mb-2">Semester Information</div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Finance Approval <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                      @if ($student->currentSemesterPayment?->payment_status)
                        OK
                      @else
                        Not OK
                      @endif
                    </p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Course Registration <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                      @if ($student->has_register_semester_courses)
                        Registered
                      @else
                        Not Registered
                      @endif
                    </p>
                  </div>
                </div>
            </div>
            {{-- <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                  <div class="font-medium text-base text-gray-500 mb-2">Registration Documents</div>
                  @foreach ($student->documentTypes as $document)
                  <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">{{ $document->name }} <span class="float-right pr-1">: </span></p>
                    <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                  </div>
                  @endforeach
                </div>
            </div> --}}
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                  <div class="font-medium text-base text-gray-500 mb-2">Personal Information</div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Gender <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->gender == 0 ? 'Female' : 'Male' }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">ID/Passport Number <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->id_personal_number }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Father's Name <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->father_name }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Citizenship <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->nationality->name }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Secondary Citizenship <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->second_nationality ? $student->second_nationality->name : '' }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Birth Date <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ \Carbon\Carbon::parse($student->birthdate)->format('d M Y') }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Birth Place <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->birthplace_city }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Marital Status <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->marital_status == 1 ? 'Married' : 'Single' }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Blood Type <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->blood }}</p>
                  </div>
                </div>
            </div>
            <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                <div class="px-6 py-4">
                  <div class="font-medium text-base text-gray-500 mb-2">Family Information</div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Father's Profession <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->father_profession }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Father's Current Occupation <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->father_current_occupation }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Mother's Profession <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->mother_profession }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Mother's Current Occupation <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->mother_current_occupation }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Father's Phone<span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->father_phone }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Mother's Phone<span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->mother_phone }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Home Phone <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->home_phone }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Current Address <span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->address_city }}</p>
                  </div>
                  <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Family Address<span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->family_address }}</p>
                  </div>
                </div>
            </div>
            @if ($student->semester_courses->isNotEmpty())
              <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                  <div class="px-6 py-4">
                      <div class="font-medium text-base text-gray-500 mb-2">Semester Courses @if(!$student->has_register_semester_courses)<span class="ml-4 text-amber-600 text-sm">(Not Approved)</span>@endif</div>
                          <table class="min-w-full divide-y divide-gray-300">
                              <thead>
                              <tr>
                                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Code</th>
                                  <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Name</th>
                                  <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Lecturer</th>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Ects</th>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Credit</th>
                              </tr>
                              </thead>
                              <tbody class="divide-y divide-gray-200 bg-white">
                                  @foreach ($student->semester_courses as $course)
                                      <tr>
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">{{ $course->code }}-{{ $course->section_order }}</td>
                                          <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->name }}</td>
                                          <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $course->lecturer?->fullname }}</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->ects }}</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->credit }}</td>
                                      </tr>
                                  @endforeach
                              </tbody>
                          </table>
                      </div>
                  </div>
              <div>
            @endif
        </div>
    </div>

    {{-- Student termination modal --}}
    <div x-show="openModal" class="relative z-20" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <div x-show="openModal" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
      </div>
      <div class="fixed inset-0 w-screen overflow-y-auto">
        <div x-show="openModal" class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <div x-show="openModal" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
              x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
              x-transition:leave="transition ease-in duration-200"
              x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
              x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"  class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
            <form action="{{ route('student.terminate', $student->id) }}" method="POST">
              @csrf
              <div>
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                  <svg class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                  </svg>
                </div>
                <div class="mt-3 text-center">
                  <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Terminate {{ $student->fullname }}</h3>
                </div>
                <div class="mt-3 sm:mt-5 text-left">
                  <div class="mt-2 space-y-4"> 
                    <div>
                      <label for="termination-date" class="block text-sm font-medium leading-6 text-gray-900">Termination Date <span class="text-red-500">*</span></label>
                      <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="termination_date" id="termination-date" value="{{ $student->termination ? $student->termination->date : old('termination_date') }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="termination date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                      </div>
                      @error("termination_date")
                        <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                      @enderror
                    </div>
                    <div>
                      <label for="termination-reason" class="block text-sm font-medium leading-6 text-gray-900">Termination Type</label>
                      <select id="termination-reason" name="termination_reason_id" class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        <option value="0">Select</option>
                        @foreach ($terminationReasons as $reason)
                          <option value="{{ $reason->id }}" @if ($student->termination?->reason_id == $reason->id) selected @endif>{{ $reason->reason }}</option>
                        @endforeach
                      </select>
                      @error("termination_reason_id")
                          <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                      @enderror
                    </div>
                    <div>
                      <label for="decision-date" class="block text-sm font-medium leading-6 text-gray-900">Decision Date <span class="text-red-500">*</span></label>
                      <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="decision_date" value="{{ $student->termination ? $student->termination->decision_date : old('decision_date') }}" id="decision-date" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="decision date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                      </div>
                      @error("decision_date")
                          <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                      @enderror
                    </div>
                    <div>
                      <label for="decision-no" class="block text-sm font-medium leading-6 text-gray-900">Decision Number <span class="text-red-500">*</span></label>
                      <div class="mt-1">
                        <input name="decision_number" value="{{ $student->termination ? $student->termination->decision_number : old('decision_number') }}" type="text" name="text" id="decision-no" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="decision number">
                        @error("decision_number")
                          <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-5 sm:mt-8 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3">
                <button type="submit" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 sm:col-start-2">Submit</button>
                <button type="button" @click="openModal = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:col-start-1 sm:mt-0">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    
    {{-- Student graduation documents dialog --}}
    <div x-show="openDialog" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <div x-show="openDialog" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
      </div>
      <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div x-show="openDialog" class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <div x-show="openDialog" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
              x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
              x-transition:leave="transition ease-in duration-200"
              x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
              x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"  class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
              <div>
                <div class="text-center">
                  <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Graduation documents for {{ $student->fullname }}</h3>
                </div>
                <div>
                  <ul role="list" class="mt-3 space-y-4">
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-green-500 rounded-l-md text-sm font-medium text-white">ALB</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="#" class="font-medium text-gray-900 hover:text-gray-600">Official Diploma</a>
                          
                          @if ($student->diploma)
                            <p class="text-gray-500">Downloaded: {{ $student->diploma->print_date->format('d.m.Y') }}</p>
                          @else
                            <p class="text-gray-500">Not Downloaded</p>
                          @endif
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <a class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 hover:cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none"
                            @if ($student->graduation && $student->graduation->graduation_date->diffInMonths(now()) > 3 && false)
                              x-on:click="showErrorModal('Graduation date is more than 3 months ago. Cannot download diploma.')" 
                            @else
                              href="{{ route('student.diploma.download', $student->id) }}"
                            @endif
                            >
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </a>
                        </div>
                      </div>
                    </li>
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-purple-600 rounded-l-md text-sm font-medium text-white">ENG</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="{{ route('student.supplement.download', ['student_no'=>$student->number, 'lang'=> 'en']) }}" class="font-medium text-gray-900 hover:text-gray-600">Diploma Supplement (English)</a>
                          <p class="text-gray-500">Not Downloaded</p>
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <a href="{{ route('student.supplement.download', ['student_no'=>$student->number, 'lang'=> 'en']) }}" class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none">
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </a>
                        </div>
                      </div>
                    </li>
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-purple-600 rounded-l-md text-sm font-medium text-white">ALB</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="{{ route('student.supplement.download', ['student_no'=>$student->number, 'lang'=> 'sq']) }}" class="font-medium text-gray-900 hover:text-gray-600">Diploma Supplement (Albanian)</a>
                          <p class="text-gray-500">Not Downloaded</p>
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <a href="{{ route('student.supplement.download', ['student_no'=>$student->number, 'lang'=> 'sq']) }}" class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none">
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </a>
                        </div>
                      </div>
                    </li>
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-yellow-500 rounded-l-md text-sm font-medium text-white">ENG</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="{{ route('print.graduationCertificate', ['student' => $student, 'lang' => 'en']) }}" class="font-medium text-gray-900 hover:text-gray-600">Graduation Certificate (English)</a>
                          <p class="text-gray-500">Not Downloaded</p>
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <a href="{{ route('print.graduationCertificate', ['student' => $student, 'lang' => 'en']) }}" class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none">
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </a>
                        </div>
                      </div>
                    </li>
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-yellow-500 rounded-l-md text-sm font-medium text-white">ALB</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="{{ route('print.graduationCertificate', ['student' => $student, 'lang' => 'sq']) }}" class="font-medium text-gray-900 hover:text-gray-600">Graduation Certificate (Albanian)</a>
                          <p class="text-gray-500">Not Downloaded</p>
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <a href="{{ route('print.graduationCertificate', ['student' => $student, 'lang' => 'sq']) }}" class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none">
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </a>
                        </div>
                      </div>
                    </li>
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-pink-600 rounded-l-md text-sm font-medium text-white">ENG</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="#" class="font-medium text-gray-900 hover:text-gray-600">Official Transcript (English)</a>
                          <p class="text-gray-500">Not Downloaded</p>
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <button type="button" class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none">
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </button>
                        </div>
                      </div>
                    </li>
                    <li class="col-span-1 flex rounded-md shadow-sm">
                      <div class="flex w-16 flex-shrink-0 items-center justify-center bg-pink-600 rounded-l-md text-sm font-medium text-white">ALB</div>
                      <div class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white">
                        <div class="flex-1 truncate px-4 py-2 text-sm">
                          <a href="#" class="font-medium text-gray-900 hover:text-gray-600">Official Transcript (Albanian)</a>
                          <p class="text-gray-500">Not Downloaded</p>
                        </div>
                        <div class="flex-shrink-0 pr-2">
                          <button type="button" class="inline-flex h-8 w-8 border-2 border-gray-300 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-none">
                            @svg('icons/arrow-down-circle', 'h-5 w-5')
                          </button>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>                
              </div>
              <button type="button" @click="openDialog = false" class="mt-5 sm:mt-8 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:col-start-1 sm:mt-0">Cancel</button>
          </div>
        </div>
      </div>
    </div>
</div>
@push('scripts')
    <script>
        function load(){
            return {
              openModal: false,
              openDialog: false,
              validationErrors: {{ Js::from($errors->toArray()) }},
              htmlMessage: '',
              showErrorModal(htmlMessage){ 
                  Swal.fire({
                  icon: 'error',
                  title: 'Oops...',
                  html: htmlMessage,
                  allowOutsideClick: false,
                  allowEscapeKey: false
                })
              },
              init(){
                if (Object.keys(this.validationErrors).length > 0) {
                  this.openModal = true;
                }
              }
            }
        }
    </script>
@endpush
</x-layout>
