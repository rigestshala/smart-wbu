<x-layout title="Student">
    <div class="flex flex-col lg:flex-row" x-data="load()" x-cloak>
        <div class="flex flex-col lg:flex-row w-full gap-5">
            <div class="w-full lg:w-2/6 space-y-5 relative">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                    <div class="absolute -right-2 -top-3 lg:hidden">
                        <a href="{{ route('student.edit', $student->id) }}" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Edit student profile</a>
                    </div>
                   
                    <img src="https://bis.beder.edu.al/content/photos/students/mid/{{ $student->photo }}">
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-center mb-4">
                            <div class="font-bold text-base">{{ $student->first_name }} {{ $student->last_name }}</div>
                            <div>
                                <span class="bg-green-100 text-green-800 text-sm font-semibold mr-2 px-2.5 py-0.5 rounded dark:bg-green-200 dark:text-green-900">Status</span>
                            </div>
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
                                    <a href="{{ route('print.courseDesc',[$student->id, 'sq']) }}" target="blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Course Description List - Shqip</a>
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
                                        href="{{ route('print.certificate', [$student->id, 'al']) }}"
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
                                    <a href="{{ route('print.courseDesc', [$student->id, 'en']) }}" target="blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">Course Description List - English</a>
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
                                        href="{{ route('print.certificate', [$student->id, 'al']) }}"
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
                            <a href="{{ route('print.contract', [$student->id, 'programType' => ($student->studyProgram->type === 'bachelor') ? 'bachelor' : ($student->studyProgram->master_type === 'science' ? 'master_sci' : 'master_pro')]) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                              Registration Contract - Shqip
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
                          {{ $student->program_langs->map(fn($lang) => $lang->name)->join(', ') }}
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
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                      <div class="font-medium text-base text-gray-500 mb-2">Registration Documents</div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Contract <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">CV <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Identification Document <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Notarized Diploma <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Original Transcript <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Photos <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Registration Form <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                      <div class="flex flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-2/3 sm:w-1/3">Residence Permit <span class="float-right pr-1">: </span></p>
                        <p class="text-gray-600 text-sm w-1/3 sm:w-2/3">@svg('icons/check', 'h-6 w-6 text-green-500')</p>
                      </div>
                    </div>
                </div>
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
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->marital_status == 0 ? 'Married' : 'Single' }}</p>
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
    </div>

@push('scripts')
    <script>
        function load(){
            return {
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
