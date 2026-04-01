 <!-- Off-canvas menu for mobile, show/hide based on off-canvas menu state. -->
<style>
    @media (max-width: 768px) {
        .offsetTop{
            z-index: 150;
        }
    }
</style>

 <div x-show="mobileMenuOpen" class="fixed inset-0 flex z-50 md:hidden offsetTop" role="dialog" aria-modal="true" x-cloak>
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
        x-on:click.away="mobileMenuOpen=false" class="relative flex-1 flex flex-col max-w-xs w-full pt-5 pb-4 bg-primary">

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
            <img src="{{ asset('images/smart-logo-white.png') }}" alt="Smart Logo" class="p-2 h-12 w-auto text-gray-100">
        </div>
        <div class="mt-5 flex-1 h-0 overflow-y-auto">
            <nav class="px-2 space-y-1">
                <!-- Current: "bg-gray-900 text-white", Default: "text-gray-100 hover:bg-gray-700 hover:text-white" -->
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ?
                    'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                    'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                    @svg('icons/home', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                    Dashboard
                </a>

                 @canany(['lecturer', 'teaching_assistant'])
                    {{-- @if (app()->env != 'production') --}}
                    @if (\Auth::user()->person->activeCourses->isNotEmpty())
                        <a href="{{ route('course.index') }}"
                            class="{{ request()->routeIs('course.*') ?
                            'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                            'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                            @svg('icons/book-open', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                            {{ __('Courses') }}
                        </a>
                    @endif
                    {{-- @endif --}}
                @endcan


                @can('student_affairs')
                    <div x-data="{
                            open: true,
                            studentUri: {{ Js::from(request()->routeIs('student*')) }},
                            admissionUri: {{ Js::from(request()->routeIs('admissions*')) }},
                            stayOpen(){
                                if(this.studentUri || this.admissionUri){
                                    this.open = true;
                                }else{
                                    this.open = false;
                                }
                                return this.open;
                            }
                        }" x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                                    <div class="font-semibold text-base">Students</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <div class="">
                                <a href="{{ route('admissions.index') }}" class="{{ request()->routeIs('admissions*') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Registrations
                                </a>
                                <a href="{{ route('student.index') }}"
                                class="{{ request()->routeIs('student*') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Students
                                </a>
                            </div>
                        </div>
                        @if(app('currentSemester'))
                        <a href="{{ route('grades.finalization', app('currentSemester')->id) }}"
                            class="{{ request()->routeIs('grades.finalization') ?
                            'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                            'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                            @svg('icons/pencil-square', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                            Semester Grades
                        </a>
                        @endif
                        <a href="{{ route('card.applications') }}"
                            class="{{ request()->routeIs('card.applications*') ?
                            'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                            'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                            @svg('icons/credit_card', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                            Student Cards
                        </a>
                        <a href="{{ route('course_registration.statistics') }}"
                            class="{{ request()->routeIs('course_registration*') ?
                            'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg':
                            'text-gray-100 bg-primary hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg'}}">
                            @svg('icons/chart-bar', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                            {{ trans('sidebar_menu.course_registrations') }}
                        </a>
                    {{-- <a href="https://osmart.wbu.edu.al/_report" class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/chart-bar', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                        Raport
                    </a> --}}
                @endcan
                @canany(['admission', 'dean_of_students'])
                    <div x-data="{
                        open: true,
                        studentUri: {{ Js::from(request()->routeIs('student*')) }},
                        admissionUri: {{ Js::from(request()->routeIs('admissions*')) }},
                        stayOpen(){
                            if(this.studentUri || this.admissionUri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }" x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                                    <div class="font-semibold text-base">Admissions</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <div class="">
                                <a href="{{ url('admission/applications?query=&filters=is_albanian:true|year:' . now()->year) }}" class="{{ request()->routeIs('applications*') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Applicants
                                </a>
                                @can('admission')
                                <a href="{{ route('admissions.index') }}" class="{{ request()->routeIs('admissions*') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Admission List
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('scholarship.applicant.index') }}"
                        class="{{ request()->routeIs('scholarship.*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg> 
                        Scholarship Applicants
                    </a>
                @endcan

                @canany(['finance', 'chancellor', 'vice_rector'])
                    <a href="{{ url('finance/students?query=&filters=status:ongoing') }}"
                        class="{{ request()->routeIs('finance.students*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg'}}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.students') }}
                    </a>
                    <a href="{{ route('course_registration.statistics') }}"
                        class="{{ request()->routeIs('course_registration*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg'}}">
                        @svg('icons/chart-bar', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.course_registrations') }}
                    </a>
                @endcan

                @can('chancellor')
                    <a href="{{ route('surveys.results') }}"
                        class="{{ request()->routeIs('surveys.results') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-3 py-2 text-base font-medium rounded-lg'}}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                        </svg>
                        {{ ucfirst(trans('sidebar_menu.semester_surveys')) }}
                    </a>
                @endcan
                
                @can('student')
                    @if (auth()->user()->person->status == 'ongoing')
                        <a href="{{ route('student.courses') }}"
                            class="{{ request()->routeIs('student.courses*') ?
                            'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                            'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                            @svg('icons/book-open', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                            {{ __('Courses') }}
                        </a>
                    @endif
                    {{-- <a href="{{ route('student.finance.index') }}"
                        class="{{ request()->routeIs('student.finance*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                        @svg('icons/credit_card', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                        Finance
                    </a> --}}
                    <a href="{{ route('student.curriculum.index') }}"
                        class="{{ request()->routeIs('student.curriculum*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                        @if (request()->routeIs('student.curriculum*'))
                            @svg('icons/document-list-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                        @else
                            @svg('icons/document-list', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                        @endif
                        Curriculum
                    </a>
                @endcan

                @can('human_resources')
                <a href="{{ route('personnel.index') }}"
                class="{{ request()->routeIs('personnel*') ?
                'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                Personnel
                </a>
                @if(false)
                <a href="{{ route('course.appointment') }}" class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/book-open' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Course Appointments
                    </a>
                    @endif
                @endcan

                @can('student')
                    @if (auth()->user()->person->has_course_registration_period && !(auth()->user()->person->has_add_and_drop_period && auth()->user()->person->hasRegisterLatestSemesterCourses))
                        <a href="{{ route('course.registration.index') }}" 
                            class="{{ request()->routeIs('course.registration*') ?
                            'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-base font-medium rounded-lg my-1' :
                            'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg my-1' }}">
                            @if (request()->routeIs('course.registration*'))
                                @svg('icons/pencil-square-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                            @else
                                @svg('icons/pencil-square', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                            @endif
                            Course Registrations
                            <span class="ml-auto bg-primary-darker rounded-full">
                                @svg('icons/clock' , 'text-[#25D366] group-hover:text-lime-400 flex-shrink-0 h-5 w-5 m-0.5')
                            </span>
                        </a>
                    @elseif (auth()->user()->person->has_add_and_drop_period)
                            <a href="{{ route('course.addDrop.index') }}" 
                                class="{{ request()->routeIs('course.addDrop*') ?
                                'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                @if (request()->routeIs('course.addDrop*'))
                                    @svg('icons/pencil-square-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                                @else
                                    @svg('icons/pencil-square', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                                @endif
                                Add & Drop
                                <span class="ml-auto bg-primary-darker rounded-full">
                                    @svg('icons/clock' , 'text-[#25D366] group-hover:text-lime-400 flex-shrink-0 h-5 w-5 m-0.5')
                                </span>
                            </a>
                        @endif
                @endcan
                @can('_finance')
                    <a href="{{ route('semester.index') }}"
                        class="{{ request()->routeIs('personnel*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                        </svg>
                        Semesters
                    </a>

                    <a href="{{ route('programs') }}" class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/newspaper' , 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                        Curricula
                    </a>

                    <a href="{{ route('advisors') }}" class="{{ request()->routeIs('advisors*') ?
                        'text-gray-100 bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                        'text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                        @svg('icons/academic-cap', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                        Advisors
                    </a>

                    <a href="{{ route('fees.academicYears') }}" class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/money' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Fees
                    </a>
                    @if (!empty(app('courseRegistration')) && app('courseRegistration') == ['registration'])
                    <a href="{{ route('course.registration.index') }}" class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/book-open' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Course Appointments
                    </a>
                    @endif
                    @if (!empty(app('courseRegistration')) && app('courseRegistration') == ['add_drop'])
                    <a href="{{ route('course.addDrop.index') }}" class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/book-open' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Add and Drop
                    </a>
                    @endif
                @endcan



                @can('academic_advisor')
                    <div x-data="{
                        open: true,
                        uri: {{ Js::from(request()->routeIs('advisor.*')) }},
                        stayOpen(){
                            if(this.uri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }" x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    @svg('icons/academic-cap', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6')
                                    <div class="font-semibold text-base">{{ trans('sidebar_menu.academic_advisor') }}</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <div class="">
                                <a href="{{ route('advisor.students') }}"
                                    class="{{ request()->routeIs('advisor.*') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    {{ trans('sidebar_menu.students') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endcan
               

                @can('dean')
                <div x-data="{
                        open: true,
                        uri: {{ Js::from(request()->routeIs('registration.statistics*') || request()->routeIs('surveys.results')) }},
                        stayOpen(){
                            if(this.uri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }"x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                    </svg> 
                                    <div class="font-semibold text-base">{{ trans('sidebar_menu.department') }}</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <a href="{{ route('registration.statistics') }}"
                                class="{{ request()->routeIs('registration.statistics*') ?
                                'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ ucfirst(__('sidebar_menu.registration_statistics')) }}
                            </a>
                            
                           <a href="{{ route('surveys.results') }}"
                                class="{{ request()->routeIs('surveys.results') ?
                                'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ ucfirst(__('sidebar_menu.semester_surveys')) }}
                            </a>
                        </div>
                    </div>
                @endcan
                @can('department_head')
                    @php
                        $authPerson = Auth::user()->person;

                        $depHeadRoleId = \DB::table('personnel_roles')->select('id')
                            ->where('bis_role_key', 'bis_department_head')
                            ->first()?->id;

                        $appointment = \App\Models\PersonnelAppointment::active()
                            ->where('personnel_id', $authPerson->id)
                            ->where('personnel_role_id', $depHeadRoleId)
                            ->first();

                        $firstProgram = $appointment?->schoolUnit?->department?->studyPrograms?->first()?->id;
                    @endphp 
                    @if ($appointment)
                    <div x-data="{
                        open: true,
                        uri: {{ Js::from(request()->routeIs('dep_head.*')) }},
                        stayOpen(){
                            if(this.uri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }" x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                    </svg> 
                                    <div class="font-semibold text-base">{{ trans('sidebar_menu.department') }}</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <div class="">
                                @if ($appointment && $firstProgram)
                                <a href="{{ route('dep_head.curriculums', $firstProgram) }}" 
                                    class="{{ request()->routeIs('dep_head.curriculums') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    {{ trans('sidebar_menu.curriculums') }}
                                </a>
                                @endif
                                <a href="{{ route('dep_head.department.courses') }}" class="{{ request()->routeIs('dep_head.department.course*') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    {{ trans('sidebar_menu.semester_courses') }}
                                </a>
                                <a href="{{ route('surveys.results') }}"
                                    class="{{ request()->routeIs('surveys.results') ?
                                    'text-gray-100 bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                    'text-gray-100 bg-primary hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    {{ ucfirst(__('sidebar_menu.semester_surveys')) }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                @endcan

                @can('student')
                <ul role="list" class="px-2 gap-y-7 pt-8">
                    <li>
                        <div class="text-xs font-semibold leading-6 text-gray-100">Your progress</div>
                        <ul role="list" class="-mx-2 mt-2 space-y-1">
                            @if (auth()->user()->person->status === 'ongoing' && auth()->user()->person->has_register_semester_courses)
                            <li>
                                <a href="{{ route('student.progress') }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">S</span>
                                <span class="truncate">Semester</span>
                                </a>
                            </li>
                            @endif
                            {{-- @if (auth()->user()->person->status != 'ongoing') --}}
                            <li>
                                <a href="{{ route('finance.student.transcript', auth()->user()->person_id) }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">T</span>
                                <span class="truncate">Transcript</span>
                                </a>
                            </li>
                            {{-- @endif --}}
                        </ul>
                    </li>
                </ul>
                    @if (auth()->user()->person->status === 'ongoing')
                    <ul role="list" class="px-2 gap-y-7 pt-8">
                        <li>
                            <div class="text-xs font-semibold leading-6 text-gray-100">Other</div>
                            @php
                                $programLevel = auth()->user()->person->studyProgram?->type;
                                $locale = app()->getLocale();
                            @endphp
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <a href="/content/student-handbook/StudentHandbook.pdf" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" 
                                    target="_blank">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">K</span>
                                        <span class="truncate">Student Handbook</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://wbu.edupage.org/timetable/" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" 
                                    target="_blank">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">K</span>
                                        <span class="truncate">Timetable</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('university.academic-calendar') }}" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">K</span>
                                        <span class="truncate">Academic Calendar</span>
                                    </a>
                                </li>
                                 @if ($isCardIntervalActive && auth()->user()->person->status === 'ongoing' && auth()->user()->person->currentClass == 1)
                                    <li>
                                        <a href="{{ route('card.create', auth()->user()->person->number) }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">C</span>
                                            <span class="truncate">Student Card</span>
                                        </a>
                                    </li>
                                @endif

                                @if(false)

                                <li>
                                    @php
                                        $pdfPath = "content/academic_calendars/2024-2025/$programLevel/$locale.pdf";
                                    @endphp
                                    <a href="{{ asset($pdfPath) }}" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" 
                                    target="_blank">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">K</span>
                                        <span class="truncate">Kalendari Akademik</span>
                                    </a>
                                </li>
                                <li>
                                    @php
                                        $guidePath = "content/student_guide/guida_e_studentit.pdf";
                                    @endphp
                                    <a href="{{ asset($guidePath) }}"
                                        class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold"
                                        target="_blank">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">G</span>
                                        <span class="truncate">Guida Studentore</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                    </ul>
                    @endif
                @endcan

                @canany(['vice_rector', 'chancellor'])
                    <a href="{{ route('personnel.teaching_load.index') }}"
                        class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg> --}}
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>                          
                        {{ ucfirst(__('sidebar_menu.teaching_load')) }}
                    </a>
                @endcan

                @canany(['dean_of_students', 'department_head', 'vice_rector', 'chancellor', 'finance'])
                    <a href="{{ route('registration.statistics') }}"
                        class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                        {{ ucfirst(__('sidebar_menu.registration_statistics')) }}
                    </a>
                @endcan

                @can('lecturer')
                    @if(false)
                    <a href="{{ route('lecturer.survey.results') }}"
                        class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                        {{ ucfirst(__('sidebar_menu.survey_results')) }}
                    </a>
                    @endif
                @endcan

                @can('head_of_curriculum')
                    <a href="https://curricula.shala.al/impersonate/hr" target="_blank"
                        class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>  
                        {{ ucfirst(__('sidebar_menu.curriculums')) }}
                    </a>
                @endcan

                @can('department_coordinator')
                    <a href="{{ route('dep_coordinator.students') }}"
                        class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6') 
                        {{ ucfirst(__('sidebar_menu.students')) }}
                    </a>
                    <a href="{{ route('dep_coordinator.courses') }}"
                        class="{{ request()->routeIs('dep_coordinator.courses*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.courses') }}
                    </a>
                @endcan


                @can('it_office')
                     <a href="{{ route('advisors') }}"
                        class="text-gray-100 bg-primary hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-4 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>  
                        {{ ucfirst(__('sidebar_menu.advisors')) }}
                    </a>
                @endcan

                @can('personnel')
                    @if (auth()->user()->person->hasActiveAppointment && false)
                    <ul role="list" class="px-2 gap-y-7 pt-8">
                        <li>
                            <div class="text-xs font-semibold leading-6 text-gray-100">Other</div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <a href="{{ route('uniDocs.index') }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">D</span>
                                        <span class="truncate">WBU Documents</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    @endif
                @endcan
            </nav>
        </div>
    </div>

    <div class="flex-shrink-0 w-14" aria-hidden="true">
        <!-- Dummy element to force sidebar to shrink to fit close icon -->
    </div>
</div>






<!-- Static sidebar for DESKTOP -->
<div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0" _style="padding-top: 56px">

    <!-- Sidebar component, swap this element with another sidebar if you like -->
    <div class="flex-1 flex flex-col min-h-0 bg-primary">
        <a href="{{ route('home') }}" class="flex items-center h-16 flex-shrink-0 px-4 bg-primary-dark">
        <img src="{{ asset('images/smart-logo-white.png') }}" alt="Smart Logo" class="p-2 h-12 w-auto text-gray-100">
            {{-- @svg('icons/logo-h', 'h-12 w-auto text-gray-100') --}}
        </a>
        <div class="flex-1 flex flex-col overflow-y-auto">
            <nav class="flex-1 px-2 py-4 space-y-1">
                <!-- Current: "bg-gray-900 text-white", Default: "text-gray-100 hover:bg-gray-700 hover:text-white" -->
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}"
                    >
                    @if ( request()->routeIs('home'))
                        @svg('icons/home_solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                    @else
                        @svg('icons/home', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                    @endif
                    Dashboard
                </a>

                @canany(['lecturer', 'teaching_assistant'])
                     {{-- @if (app()->env != 'production') --}}
                     @if (\Auth::user()->person->activeCourses->isNotEmpty())
                        <a href="{{ route('course.index') }}"
                            class="{{ request()->routeIs('course.*') ?
                            'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                            'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                            @if (request()->routeIs('course*'))
                                @svg('icons/book-open-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                            @else
                                @svg('icons/book-open', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                            @endif
                            {{ __('Courses') }}
                        </a>
                    @endif
                    {{-- @endif --}}
                @endcan

                @can('student_affairs')
                    <div x-data="{
                        open: true,
                        studentUri: {{ Js::from(request()->routeIs('student*')) }},
                        admissionUri: {{ Js::from(request()->routeIs('admissions*')) }},
                        stayOpen(){
                            if(this.studentUri || this.admissionUri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }"
                    x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                                    <div class="font-semibold">Students</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <div class="">
                                <a href="{{ route('admissions.index') }}"
                                    class="{{ request()->routeIs('admissions*') ?
                                    ' text-white bg-primary bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Registrations
                                </a>
                                <a href="{{ route('student.index') }}"
                                    class="{{ request()->routeIs('student*') ?
                                    ' text-white bg-primary bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Students
                                </a>
				<a href="{{ route('scholarship_office.students') }}"
                                    class="{{ request()->routeIs('admissions*') ?
                                    ' text-white bg-primary bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
					Scholarship Averages
                                </a>
                            </div>
                        </div>
                    </div>
                    @if(app('currentSemester'))
                    <a href="{{ route('grades.finalization', app('currentSemester')->id) }}"
                        class="{{ request()->routeIs('grades.finalization') ?
                            'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                            'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}"
                        >
                        @svg('icons/pencil-square', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Semester Grades
                    </a>
                    @endif
                    <a href="{{ route('card.applications') }}"
                        class="{{ request()->routeIs('card.applications*') ?
                            'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                            'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}"
                        >
                        @svg('icons/credit_card', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Student Cards
                    </a>
                    <a href="{{ route('course_registration.statistics') }}"
                        class="{{ request()->routeIs('course_registration*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/chart-bar', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.course_registrations') }}
                    </a>
                @endcan

                @canany(['admission', 'dean_of_students'])
                    <div x-data="{
                        open: true,
                        applicantsUri: {{ Js::from(request()->routeIs('applications.index')) }},
                        applicationCreateUri: {{ Js::from(request()->routeIs('admission.create')) }},
                        admissionListUri: {{ Js::from(request()->routeIs('admissions*')) }},
                        stayOpen(){
                            if(this.applicantsUri || this.admissionListUri || this.applicationCreateUri){
                                this.open = true;
                            }else{
                                this.open = false;
                            }
                            return this.open;
                        }
                    }"
                    x-init="stayOpen()" class="block" x-cloak>
                        <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                                    <div class="font-semibold">Admissions</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <div class="">
                                <a href="{{ url('admission/applications?query=&filters=is_albanian:true|year:' . now()->year) }}"
                                    class="{{ (request()->routeIs('applications.index') || request()->routeIs('admission.create')) ?
                                    ' text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Applicants
                                </a>
                                @can('admission')
                                <a href="{{ route('admissions.index') }}"
                                    class="{{ request()->routeIs('admissions*') ?
                                    ' text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    Admission List
                                </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('scholarship.applicant.index') }}"
                        class="{{ request()->routeIs('scholarship.*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>                          
                        Scholarship Applicants
                    </a>
                @endcan

                {{-- @can('admission')
                <div x-data="{open:false}" class="block" x-cloak>
                    <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                        <button x-on:click="open=!open" class="flex flex-grow items-center justify-between py-2">
                            <div class="flex items-center">
                                @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                                <div class="font-semibold">Students</div>
                            </div>
                            <span class="bg-primary-darker rounded-md">
                                <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </span>
                        </button>
                    </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('applications.index') }}">Applicants</a>
                            </div>
                            <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                <a href="{{ route('admissions.index') }}">Admission List</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endcan --}}

                @canany(['finance', 'chancellor', 'vice_rector'])
                    <a href="{{ url('finance/students?query=&filters=status:ongoing') }} "
                        class="{{ request()->routeIs('finance.students*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.students') }}
                    </a>
                    <a href="{{ route('course_registration.statistics') }}"
                        class="{{ request()->routeIs('course_registration*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/chart-bar', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.course_registrations') }}
                    </a>
                @endcan

                @can('chancellor')
                    <a href="{{ route('surveys.results') }}"
                            class="{{ request()->routeIs('surveys.results') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        {{-- @svg('icons/chart-bar', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6') --}}
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                        </svg>
                        {{ ucfirst(trans('sidebar_menu.semester_surveys')) }}
                    </a>
                @endcan
                
                @can('student')
                    @if (auth()->user()->person->status == 'ongoing') 
                    <a href="{{ route('student.courses') }}"
                        class="{{ request()->routeIs('student.courses*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @if (request()->routeIs('student.courses*'))
                            @svg('icons/book-open-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                        @else
                            @svg('icons/book-open', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        @endif
                        {{ __('Courses') }}
                    </a>
                    @endif
                    {{-- <a href="{{ route('student.finance.index') }}"
                        class="{{ request()->routeIs('student.finance*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @if (request()->routeIs('student.finance*'))
                            @svg('icons/credit-card-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                        @else
                            @svg('icons/credit_card', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        @endif
                        Finance
                    </a> --}}
                    <a href="{{ route('student.curriculum.index') }}"
                        class="{{ request()->routeIs('student.curriculum*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @if (request()->routeIs('student.curriculum*'))
                            @svg('icons/document-list-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                        @else
                            @svg('icons/document-list', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        @endif
                        Curriculum
                    </a>
                @endcan

                @can('human_resources')
                    <a href="{{ route('personnel.index') }}"
                        class="{{ request()->routeIs('personnel*') ?
                        'text-white bg-primary bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Personnel
                    </a>
                @endcan

                @can('_finance')
                    <a href="{{ route('semester.index') }}"
                        class="{{ request()->routeIs('personnel*') ?
                        'text-white bg-primary bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                          </svg>
                        Semesters
                    </a>
                @endcan

                @can('academic_advisor')
                <div x-data="{
                        open: true,
                        uri: {{ Js::from(request()->routeIs('advisor.*')) }},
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
                        <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open"  class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    @svg('icons/academic-cap', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                                    <div class="font-semibold">{{ trans('sidebar_menu.academic_advisor') }}</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                    <div x-show="open" x-collapse.duration.500ms>
                        <div class="">
                            <a href="{{ route('advisor.students') }}"
                                class="{{ request()->routeIs('advisor.*') ?
                                'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ trans('sidebar_menu.students') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endcan

                @can('_finance')
                    <a href="{{ route('programs') }}" class="text-gray-100 bg-primary hover:bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                        <!-- Heroicon name: outline/calendar -->
                        @svg('icons/newspaper' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Curricula
                    </a>
                @endcan

                @can('_finance')
                    <a href="{{ route('advisors') }}" class="{{ request()->routeIs('advisors*') ?
                        'text-white bg-primary bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                        @svg('icons/academic-cap', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                    Advisors
                    </a>
                @endcan

                 @can('_finance')
                    <a href="{{ route('fees.academicYears') }}" class="text-gray-100 bg-primary hover:bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                        @svg('icons/money' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Fees
                    </a>
                @endcan

                @if(false)
                @can('human_resources')
                    <a href="{{ route('course.appointment') }}" class="text-gray-100 bg-primary hover:bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                        @svg('icons/book-open' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Course Appointments
                    </a>
                @endcan
                @endif

                @can('student')
                @if (auth()->user()->person->has_course_registration_period && !(auth()->user()->person->has_add_and_drop_period && auth()->user()->person->hasRegisterLatestSemesterCourses))                        <a href="{{ route('course.registration.index') }}" 
                            class="{{ request()->routeIs('course.registration*') ?
                            'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                            'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                            @if (request()->routeIs('course.registration*'))
                                @svg('icons/pencil-square-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                            @else
                                @svg('icons/pencil-square', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                            @endif
                            Course Registrations
                            <span class="ml-auto bg-primary-darker rounded-full">
                                @svg('icons/clock' , 'text-[#25D366] group-hover:text-lime-400 flex-shrink-0 h-5 w-5 m-0.5')
                            </span>
                        </a>
                @elseif (auth()->user()->person->has_add_and_drop_period)
                        <a href="{{ route('course.addDrop.index') }}" 
                            class="{{ request()->routeIs('course.addDrop*') ?
                            'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                            'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                            @if (request()->routeIs('course.addDrop*'))
                                @svg('icons/pencil-square-solid', 'text-white mr-3 flex-shrink-0 h-6 w-6')
                            @else
                                @svg('icons/pencil-square', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                            @endif
                            Add & Drop
                            <span class="ml-auto bg-primary-darker rounded-full">
                                @svg('icons/clock' , 'text-[#25D366] group-hover:text-lime-400 flex-shrink-0 h-5 w-5 m-0.5')
                            </span>
                        </a>
                    @endif
                @endcan

                @can('_finance')
                    @if(app('currentSemester'))
                    <a href="{{ route('grades.finalization', app('currentSemester')->id) }}" class="text-gray-100 bg-primary hover:bg-primary-dark hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                        @svg('icons/book-open' , 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        Grades Finalization
                    </a>
                    @endif
                @endcan

                @can('dean')
                    <div x-data="{
                            open: true,
                            uri: {{ Js::from(request()->routeIs('registration.statistics*') || request()->routeIs('surveys.results')) }},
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
                        <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open"  class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                    </svg>                                      
                                    {{-- @svg('icons/academic-cap', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6') --}}
                                    <div class="font-semibold">{{ trans('sidebar_menu.faculty') }}</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            <a href="{{ route('registration.statistics') }}"
                                class="{{ request()->routeIs('registration.statistics*') ?
                                'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ ucfirst(__('sidebar_menu.registration_statistics')) }}
                            </a>
                            <a href="{{ route('surveys.results') }}"
                                class="{{ request()->routeIs('surveys.results') ?
                                'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ ucfirst(__('sidebar_menu.semester_surveys')) }}
                            </a>
                        </div>
                    </div>
                @endcan
                @can('department_head')
                    @php
                        $authPerson = Auth::user()->person;

                        $depHeadRoleId = \DB::table('personnel_roles')->select('id')
                            ->where('bis_role_key', 'bis_department_head')
                            ->first()?->id;

                        $appointment = \App\Models\PersonnelAppointment::active()
                            ->where('personnel_id', $authPerson->id)
                            ->where('personnel_role_id', $depHeadRoleId)
                            ->first();

                        $firstProgram = $appointment?->schoolUnit?->department?->studyPrograms->first()?->id;
                    @endphp 
                    @if ($appointment)
                    <div x-data="{
                            open: true,
                            uri: {{ Js::from(request()->routeIs('dep_head.*')) }},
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
                        <div class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                            <button x-on:click="open=!open"  class="flex flex-grow items-center justify-between py-2">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                    </svg>                                      
                                    {{-- @svg('icons/academic-cap', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6') --}}
                                    <div class="font-semibold">{{ trans('sidebar_menu.department') }}</div>
                                </div>
                                <span class="bg-primary-darker rounded-md">
                                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </span>
                            </button>
                        </div>
                        <div x-show="open" x-collapse.duration.500ms>
                            @if ($appointment && $firstProgram)
                                {{-- <a href="{{ route('dep_head.department.students') }}"
                                    class="{{ request()->routeIs('dep_head.department.students') ?
                                    'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    {{ trans('sidebar_menu.students') }}
                                </a> --}}
                                <a href="{{ route('dep_head.curriculums', $firstProgram) }}"
                                    class="{{ request()->routeIs('dep_head.curriculums') ?
                                    'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                    'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                    @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                    {{ trans('sidebar_menu.curriculums') }}
                                </a>
                            @endif
                            <a href="{{ route('dep_head.department.courses') }}"
                                class="{{ request()->routeIs('dep_head.department.course*') ?
                                'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ trans('sidebar_menu.semester_courses') }}
                            </a>
                            <a href="{{ route('surveys.results') }}"
                                class="{{ request()->routeIs('surveys.results') ?
                                'text-white bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' :
                                'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1' }}">
                                @svg('icons/right-arrow', 'text-gray-100 animate-pulse rounded-full border border-gray-700 bg-gray-800 group-hover:text-gray-100 mr-4 flex-shrink-0 h-5 w-5')
                                {{ ucfirst(__('sidebar_menu.semester_surveys')) }}
                            </a>
                        </div>
                    </div>
                    @endif
                @endcan
                @canany(['vice_rector', 'chancellor', 'syllabus_committee'])
                                    
                    <a href="{{ route('dep_head.department.courses') }}"
                        class="{{ request()->routeIs('personnel.teaching_load*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>                          
                        All Syllabuses
                    </a>

                    @cannot("syllabus_committee")
                    <a href="{{ route('personnel.teaching_load.index') }}"
                        class="{{ request()->routeIs('personnel.teaching_load*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>                          
                        {{ ucfirst(__('sidebar_menu.teaching_load')) }}
                    </a>
                    @endcan
                @endcan
                @canany(['dean_of_students', 'department_head', 'vice_rector', 'chancellor', 'finance'])
                    <a href="{{ route('registration.statistics') }}"
                        class="{{ request()->routeIs('registration.statistics*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                        {{ ucfirst(__('sidebar_menu.registration_statistics')) }}
                    </a>
                @endcan

                @can('student')
                    <ul role="list" class="px-2 gap-y-7 pt-6">
                        <li>
                            <div class="text-xs font-semibold leading-6 text-gray-100">Your progress</div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                @if (auth()->user()->person->status === 'ongoing' && auth()->user()->person->has_register_semester_courses)
                                <li>
                                    <a href="{{ route('student.progress') }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">S</span>
                                        <span class="truncate">Semester</span>
                                    </a>
                                </li>
                                @endif
                                {{-- @if (auth()->user()->person->status != 'ongoing')  --}}
                                <li>
                                    <a href="{{ route('finance.student.transcript', auth()->user()->person_id) }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">T</span>
                                    <span class="truncate">Transcript</span>
                                    </a>
                                </li>
                                {{-- @endif --}}
                            </ul>
                        </li>
                    </ul>
                @endcan

                @if(false)
                @can('lecturer')
                    <a href="{{ route('lecturer.survey.results') }}"
                        class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                        {{ ucfirst(__('sidebar_menu.survey_results')) }}
                    </a>
                @endcan
                @endif

                @can('head_of_curriculum')
                    <a href="https://curricula.shala.al/impersonate/curricula"target="_blank"
                        class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>                          
                        {{ ucfirst(__('sidebar_menu.curriculums')) }}
                    </a>
                @endcan

                @can('department_coordinator')
                    <a href="{{ route('dep_coordinator.students') }}"
                        class="{{ request()->routeIs('dep_head.department.students*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.students') }}
                    </a>
                    <a href="{{ route('dep_coordinator.courses') }}"
                        class="{{ request()->routeIs('dep_coordinator.courses*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.courses') }}
                    </a>
                @endcan

                @can('scholarship_office')
                    <a href="{{ route('scholarship_office.students') }}"
                        class="{{ request()->routeIs('scholarship_office.students*') ?
                        'text-white bg-primary-dark border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                        'text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                        @svg('icons/users', 'text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6')
                        {{ trans('sidebar_menu.students') }}
                    </a>
                @endcan


                @can('it_office')
                    <a href="{{ route('advisors') }}"
                        class="text-gray-100 bg-primary hover:bg-primary-dark hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-gray-100 group-hover:text-gray-100 mr-3 flex-shrink-0 h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>                          
                        {{ ucfirst(__('sidebar_menu.advisors')) }}
                    </a>
                @endcan


                <ul role="list" class="px-2 gap-y-7 pt-6">
                    <li>
                        <div class="text-xs font-semibold leading-6 text-gray-100">Other</div>
                        @php
                            $programLevel = auth()->user()->person->studyProgram?->type;
                            $locale = app()->getLocale();
                        @endphp
                        <ul role="list" class="-mx-2 mt-2 space-y-1">
                            <li>
                                    <a href="/content/student-handbook/StudentHandbook.pdf" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" 
                                    target="_blank">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">K</span>
                                        <span class="truncate">Student Handbook</span>
                                    </a>
                            </li>
                            <li>
                                <a href="https://wbu.edupage.org/timetable/" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold"
                                    target="_blank">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">G</span>
                                    <span class="truncate">Timetable</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('university.academic-calendar') }}" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">G</span>
                                    <span class="truncate">Academic Calendar</span>
                                </a>
                            </li>
                            @if ($isCardIntervalActive && auth()->user()->person->status === 'ongoing' && auth()->user()->person->currentClass == 1)
                                <li>
                                    <a href="{{ route('card.create', auth()->user()->person->number) }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">C</span>
                                        <span class="truncate">Student Card</span>
                                    </a>
                                </li>
                            @endif
                            @if(false)

                            <li>
                                @php
                                    $pdfPath = "content/academic_calendars/2024-2025/$programLevel/$locale.pdf";
                                @endphp
                                <a href="{{ asset($pdfPath) }}" 
                                class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" 
                                target="_blank">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">K</span>
                                    <span class="truncate">Kalendari Akademik</span>
                                </a>
                            </li>
                            <li>
                                @php
                                    $guidePath = "content/student_guide/guida_e_studentit.pdf";
                                @endphp
                                <a href="{{ asset($guidePath) }}" 
                                    class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold"
                                    target="_blank">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-[0.625rem] font-medium text-gray-100 group-hover:text-white">G</span>
                                    <span class="truncate">Guida Studentore</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                </ul>

                @if(false)
                @can('personnel')
                    @if (auth()->user()->person->hasActiveAppointment)
                    <ul role="list" class="px-2 gap-y-7 pt-8">
                        <li>
                            <div class="text-xs font-semibold leading-6 text-gray-100">Other</div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <a href="{{ route('uniDocs.index') }}" class="text-gray-100 hover:text-white hover:bg-primary-dark group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-primary-dark bg-primary-darker text-[0.625rem] font-medium text-gray-100 group-hover:text-white">D</span>
                                        <span class="truncate">WBU Documents</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    @endif
                @endcan
                @endif
            </nav>
        </div>
    </div>
</div>
