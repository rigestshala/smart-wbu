<x-layout title="Student">
    <div class="flex flex-col lg:flex-row">
        <div class="flex flex-col lg:flex-row w-full gap-5">
            <div class="w-full lg:w-2/6 space-y-5">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div x-data="imageViewer()">
                        <template x-if="imageUrl">
                            <img :src="imageUrl" class="rounded-lg p-5">
                        </template>
                    </div>
                    <div class="px-6 py-4">
                        <div class="font-bold text-xl mb-2">{{ $student->first_name }} {{ $student->last_name }}</div>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/phone', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal">{{ $student->phone }}</div>
                        </div>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/location', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal">{{ $student->address }}</div>
                        </div>
                        <p class="text-gray-500 text-base"> Email address</p>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal">{{ $student->email }}</div>
                        </div>
                        <p class="text-gray-500 text-base"> Personal email</p>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal">{{ $student->personal_email }}</div>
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
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Course Description List - Shqip</a>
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
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Student Certificate - Shqip</a>
                                </div>
                            </div>
                        
                            <div  x-show="selected === 'option-2'"
                                  x-transition:enter="transition ease-out duration-300"
                                  x-transition:enter-start="opacity-0 scale-90"
                                  x-transition:enter-end="opacity-100 scale-100" 
                                  class="pt-4">
                                <div class="flex items-center space-x-2 mb-2.5">
                                    <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Course Description List - English</a>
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
                                    <a href="#" class="text-gray-600 font-normal text-sm hover:text-blue-500">Student Certificate - English</a>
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
                            <a href="{{ route('print.contract', $student->id) }}" class="text-gray-600 font-normal hover:text-blue-500">Registration Contract - Shqip</a>
                        </div>
                    </div>
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                       <div class="border-b border-gray-300 text-gray-600 mb-4">Student Progress</div>
                       <ul class="list-disc">
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal hover:text-blue-500">Current Transcript</a></li>
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal hover:text-blue-500">Semester Courses</a></li>
                            <li class="ml-5 text-red-800"><a href="#" class="text-gray-600 font-normal hover:text-blue-500">Semester Attendance</a></li>
                       </ul>
                    </div>
                </div>
            </div>
            

            <div class="w-full lg:w-4/6">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                    <div class="px-6 py-4">
                      <div class="font-medium text-base text-gray-500 mb-2">Student Information</div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Name - Surname <span class="float-right pr-1 hidden sm:block hidden sm:block">: </span></p>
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
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->first_name }}</p>
                      </div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Status <span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">Graduated</p>
                      </div>
                      <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Academic Advisor <span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-2/3">Genti Kruja, PhD</p>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    


    <script>
        function imageViewer() {
            return {

                @if ($student->photo)
                    imageUrl: "/photo/student/{{ $student->photo }}.orig",
                @else
                    imageUrl: '',
                @endif

                fileChosen(event) {
                this.fileToDataUrl(event, src => this.imageUrl = src)
                },

                fileToDataUrl(event, callback) {
                if (! event.target.files.length) return

                let file = event.target.files[0],
                    reader = new FileReader()

                reader.readAsDataURL(file)
                reader.onload = e => callback(e.target.result)
                },
            }
        }
    </script>
</x-layout>
