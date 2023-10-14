<x-layout title="Student">
    <div class="flex flex-col lg:flex-row" x-data="load()" x-cloak x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
        <div class="flex flex-col lg:flex-row w-full gap-5">
            <div class="w-full lg:w-2/6 space-y-5 relative">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                    <div class="absolute -right-2 -top-3 lg:hidden">
                        <a href="{{ route('student.edit', $student->id) }}" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Edit student profile</a>
                    </div>
                   
                    <div class="bg-gradient-to-r from-red-500 to-red-800 py-5">
                      @if ($student->photo)
                        <img src="https://bis.beder.edu.al/content/photos/students/mid/{{ $student->photo }}" class="h-48 mx-auto max-w-full rounded">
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
                        <p class="text-gray-500 text-sm">Personal email</p>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal text-sm">{{ $student->personal_email }}</div>
                        </div>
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
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip (Official)</a>
                                </div>
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - Shqip</a>
                                </div>
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a class="text-gray-600 font-normal text-sm hover:text-blue-500 hover:cursor-pointer" target="blank"
                                      @if ($student->status === 'graduated' || $student->status === 'terminated')
                                        x-on:click="showModal()" 
                                      @else
                                        href="{{ route('print.certificate', ['student' => $student, 'lang' => 'sq']) }}"
                                      @endif  
                                    >
                                      Student Certificate - Shqip
                                    </a>
                                </div>
                                <div class="flex items-center space-x-2 mb-2.5">
                                  <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                  <a href="{{ route('print.progressReport', $student->id) }}" target="blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Progress Report</a>
                              </div>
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
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English (Official)</a>
                                </div>
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Transcript - English</a>
                                </div>
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a class="text-gray-600 font-normal text-sm hover:text-blue-500 hover:cursor-pointer" target="blank" 
                                      @if ($student->status === 'graduated' || $student->status === 'terminated')
                                        x-on:click="showModal()" 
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
                    </div>
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                       <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Student Progress</div>
                       <ul class="list-disc">
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Current Transcript</a></li>
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Semester Courses</a></li>
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Semester Attendance</a></li>
                       </ul>
                    </div>
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                       <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Transfer</div>
                       <ul class="list-disc">
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Transfer Data
                            </a></li>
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
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                        <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Graduation</div>
                        <ul class="list-disc">
                            <li class="ml-5 text-red-800">
                                <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Graduation Status</a>
                            </li>
                            <li class="ml-5 text-red-800">
                                <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Get Graduation Documents</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                        <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Termination</div>
                        <ul class="list-disc">
                            <li class="ml-5 text-red-800">
                                <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Update Termination Status</a>
                            </li>
                        </ul>
                    </div>
                </div>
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
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->matricullation_number }}</p>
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
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Program's Language(s) of Study<span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">
                          {{-- {{ $student->program_langs->map(fn($lang) => $lang->name)->join(', ') }} --}}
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
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">Not OK</p>
                      </div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Course Registration <span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">Not Registered</p>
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
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Mother's Phone<span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->mother_phone }}</p>
                      </div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Home Phone <span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->home_phone }}</p>
                      </div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Current Address <span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->address }}</p>
                      </div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Family Address<span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->family_address }}</p>
                      </div>
                    </div>
                </div>
            </div>
        </div>


        @if (false)
            <div x-show="openModal" class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div 
                    x-show="openModal" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                
                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div x-show="openModal" class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="openModal" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"  
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                        <button type="button" @click="openModal = false" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        </div>
                        <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Update termination status for {{ $student->fullname }}</h3>
                            <div class="mt-2 space-y-4"> 
                              <div>
                                <label for="termination-date" class="block text-sm font-medium leading-6 text-gray-900">Termination date</label>
                                <div class="relative mt-1">
                                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                      @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                                  </div>
                                  <input x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'" id="termination-date" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="start date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                </div>
                              </div>
                              <div>
                                <label for="location" class="block text-sm font-medium leading-6 text-gray-900">Termination Type</label>
                                <select id="location" name="location" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                  <option>United States</option>
                                  <option selected>Canada</option>
                                  <option>Mexico</option>
                                </select>
                              </div>
                              <div>
                                <label for="decision-date" class="block text-sm font-medium leading-6 text-gray-900">Decision date</label>
                                <div class="relative mt-1">
                                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                      @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                                  </div>
                                  <input x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'" id="decision-date" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="start date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                </div>
                              </div>
                              <div>
                                <label for="decision-no" class="block text-sm font-medium leading-6 text-gray-900">Decision no.</label>
                                <div class="mt-2">
                                  <input type="text" name="email" id="decision-no" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="you@example.com">
                                </div>
                              </div>
                              {{-- <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                <div class="mt-2 sm:col-span-2 sm:mt-0">
                                    <label for="termination-date" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Termination date</label>
                                </div>
                                <div class="mt-2 sm:col-span-2 sm:mt-0">
                                  <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                                    </div>
                                    <input x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'" id="termination-date" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="start date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                  </div>
                                </div>
                              </div>  --}}
                              
                            </div>
                            {{-- <div class="mt-2 space-y-4">
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <label for="official-fee" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Official Fee</label>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <input type="number" x-model="currentYearFee.official_amount" name="official_fee" id="official-fee" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <label for="scholarship-percent" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Scholarship Percent</label>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <input type="number" x-model="currentYearFee.scholarship_percent" name="scholarship_percent" id="scholarship-percent" min="0" max="100" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <label for="scholarship-amount" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Scholarship Amount</label>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5" x-text="scholarshipAmount + '.00 €'"></p>
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Total Fee</p>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5" x-text="totalFee + '.00 €'"></p>
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Total Payments</p>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">0.00</p>
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Remaining Payments</p>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">0.00</p>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                        <button type="button" x-show="!loading" @click="saveAll" class="inline-flex w-full justify-center rounded-md bg-lime-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-lime-500 sm:ml-3 sm:w-auto">Save all</button>
                        <button type="button" x-show="loading" class="inline-flex w-full justify-center rounded-md bg-yellow-500 px-3 py-2 text-sm font-semibold text-white shadow-sm sm:ml-3 sm:w-auto">Saving ...</button>
                        <button type="button" @click="openModal=false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

@push('scripts')
    <script>
        function load(){
            return {
              openModal: true,
                showModal(){ 
                    Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: "This student cannot have student certificate, </br> because the student has either <strong>graduated</strong> or <strong>terminated</strong> status.",
                    allowOutsideClick: false,
                    allowEscapeKey: false
                    })
                }
            }
        }
    </script>
@endpush
</x-layout>
