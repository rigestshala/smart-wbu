 <!-- Off-canvas menu for mobile, show/hide based on off-canvas menu state. -->
 <div x-show="mobileMenuOpen" class="fixed inset-0 flex z-40 md:hidden" role="dialog" aria-modal="true">
    <div x-show="mobileMenuOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-600 bg-opacity-75" aria-hidden="true">
    </div>

    <div x-show="mobileMenuOpen"
        x-transition:enter="transition ease-in-out duration-300 transform"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        x-on:click.away="mobileMenuOpen=false" class="relative flex-1 flex flex-col max-w-xs w-full pt-5 pb-4 bg-slate-900">
        
        <div x-show="mobileMenuOpen"
            x-transition:enter="ease-in-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in-out duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute top-0 right-0 -mr-12 pt-2">
            <button x-on:click="mobileMenuOpen=false" type="button" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                <span class="sr-only">Close sidebar</span>
                @svg('icons/cross', 'h-6 w-6 text-white')
            </button>
        </div>

        <div class="flex-shrink-0 flex items-center px-4">
            @svg('icons/logo-h', 'h-8 w-auto text-gray-50')
        </div>
        <div class="mt-5 flex-1 h-0 overflow-y-auto">
            <nav class="px-2 space-y-1">
                <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                <a href="#" class="text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                    @svg('icons/home', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                    Dashboard
                </a>
                

                @if (Auth::user()->hasRoles(['bis_student_affairs']))
                <div x-data="{open:false}" class="block" x-cloak>
                    <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                            <div class="flex items-center">
                                @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                                <div class="font-semibold">Students</div> 
                            </div>
                            <span class="bg-slate-700 rounded-md">
                                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </span>
                        </button>
                    </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('admissions.index') }}">Registrations</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('student.index') }}">Students</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if (Auth::user()->hasRoles(['bis_admission']))
                <div x-data="{open:false}" class="block" x-cloak>
                    <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                            <div class="flex items-center">
                                @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                                <div class="font-semibold">Students</div> 
                            </div>
                            <span class="bg-slate-700 rounded-md">
                                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </span>
                        </button>
                    </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('applications.index') }}">Applicants</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="">Students</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif


                @if (true)
                <div x-data="{
                        open: true, 
                        uri: {{ Js::from(request()->is('evaluation')) }},
                        stayOpen(){
                            if(this.uri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }"
                    x-init="stayOpen()" class="block" x-cloak>
                    <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                            <div class="flex items-center">
                                @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                                <div class="font-semibold text-base">Courses</div> 
                            </div>
                            <span class="bg-slate-700 rounded-md">
                                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </span>
                        </button>
                    </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Syllabus</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Evaluation</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('course.index') }}">Students</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Attendance</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Exams</a>
                            </div>
                            <div class="text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Grades</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if (Auth::user()->hasRoles(['bis_human_resources']))
                    <a href="{{ route('personnel.index') }}" class="text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                    <!-- Heroicon name: outline/users -->
                        @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                        Personnel
                    </a>
                @endif
    
                <a href="#" class="text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                <!-- Heroicon name: outline/folder -->
                    <svg class="text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                Projects
                </a>
    
                <a href="#" class="text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                <!-- Heroicon name: outline/calendar -->
                    <svg class="text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                Calendar
                </a>
    
                <a href="#" class="text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                <!-- Heroicon name: outline/inbox -->
                    <svg class="text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                Documents
                </a>
    
                <a href="#" class="text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                <!-- Heroicon name: outline/chart-bar -->
                    <svg class="text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                Reports
                </a>
            </nav>
        </div>
    </div>

    <div class="flex-shrink-0 w-14" aria-hidden="true">
        <!-- Dummy element to force sidebar to shrink to fit close icon -->
    </div>
</div>






<!-- Static sidebar for desktop -->
<div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0">
    <!-- Sidebar component, swap this element with another sidebar if you like -->
    <div class="flex-1 flex flex-col min-h-0 bg-slate-900">
        <a href="{{ route('student.index') }}" class="flex items-center h-16 flex-shrink-0 px-4 bg-slate-800">
            @svg('icons/logo-h', 'h-8 w-auto text-gray-50')
        </a>
        <div class="flex-1 flex flex-col overflow-y-auto">
            <nav class="flex-1 px-2 py-4 space-y-1">
                <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                <a href="#" class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                <!--
                    Heroicon name: outline/home
    
                    Current: "text-gray-300", Default: "text-gray-400 group-hover:text-gray-300"
                -->
                @svg('icons/home', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                Dashboard
                </a>
    
                @if (true)
                <div x-data="{
                    open: true, 
                    uri: {{ Js::from(request()->routeIs('student*')) }},
                    stayOpen(){
                        if(this.uri){
                            this.open = true;
                        }else{
                            this.open = false;
                        }
                        return this.open;
                    }
                }"
                x-init="stayOpen()" class="block" x-cloak>
                    <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                            <div class="flex items-center">
                                @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                <div class="font-semibold">Students</div> 
                            </div>
                            <span class="bg-slate-700 rounded-md">
                                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </span>
                        </button>
                    </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <a href="{{ route('admissions.index') }}"
                                class="{{ request()->routeIs('admissions*') ? 
                                ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' : 
                                'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                Registrations
                            </a>
                            <a href="{{ route('student.index') }}"
                                class="{{ request()->routeIs('student*') ? 
                                ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' : 
                                'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                Students
                            </a>
                        </div>
                    </div>
                </div>
                @endif
                
                @if (true)
                <div x-data="{open:false}" class="block" x-cloak>
                    <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                            <div class="flex items-center">
                                @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                <div class="font-semibold">Students</div> 
                            </div>
                            <span class="bg-slate-700 rounded-md">
                                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </span>
                        </button>
                    </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('applications.index') }}">Applicants</a>
                            </div>
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('admissions.index') }}">Admission List</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if (Auth::user()->hasRoles(['bis_academic_lecturer']))
                    <a href="{{ route('course.index') }}"
                        class="{{ request()->routeIs('course*') ? 
                        ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' : 
                        'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                        @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                        Courses
                    </a>
                @endif

                @if (true)
                    <a href="{{ route('personnel.index') }}" 
                        class="{{ request()->routeIs('personnel*') ? 
                        'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' : 
                        'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                        @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                    Personnel
                    </a>
                @endif
    
                
                <div x-data="{
                        open: true, 
                        uri: {{ Js::from(request()->routeIs('evaluation*')) }},
                        stayOpen(){
                            if(this.uri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }"
                    x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open"  class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    <svg class="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                    <div class="font-semibold">Dropdown</div> 
                                </div>
                                <span class="bg-slate-700 rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Syllabus</a>
                            </div>
                            <div class="{{ request()->routeIs('evaluation*') ? 
                                'text-cyan-400 bg-slate-900 hover:bg-slate-800 border border-transparent hover:border-cyan-400 hover:cursor-pointer hover:text-cyan-300 group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' : 
                                'text-gray-300 bg-slate-900 hover:bg-slate-800 border border-transparent hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1'  }}">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="$">Evaluation</a>
                            </div>
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('course.index') }}">Students</a>
                            </div>
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="$">Attendance</a>
                            </div>
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Exams</a>
                            </div>
                            <div class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="#">Grades</a>
                            </div>
                        </div>
                    </div>
                </div>
    
                <a href="#" class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                <!-- Heroicon name: outline/calendar -->
                    <svg class="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                Calendar
                </a>
    
                @if (true)
                    <a href="{{ route('advisors') }}" class="{{ request()->routeIs('advisors*') ? 
                        'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' : 
                        'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                        @svg('icons/academic-cap', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                    Advisors
                    </a>
                @endif
    
                <a href="#" class="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                <!-- Heroicon name: outline/chart-bar -->
                    <svg class="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                Reports
                </a>
            </nav>
        </div>
    </div>
</div>