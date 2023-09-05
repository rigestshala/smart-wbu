import {useState} from 'react';

export default function SideMenu({}) {

    const [isOpen, setIsOpen] = useState(false);

    return (
        <div x-show="mobileMenuOpen" className="fixed inset-0 flex z-40 md:hidden" role="dialog" aria-modal="true" x-cloak>
           <div x-show="mobileMenuOpen"
               x-transition:enter="transition-opacity ease-linear duration-300"
               x-transition:enter-start="opacity-0"
               x-transition:enter-end="opacity-100"
               x-transition:leave="transition-opacity ease-linear duration-300"
               x-transition:leave-start="opacity-100"
               x-transition:leave-end="opacity-0"
               className="fixed inset-0 bg-gray-600 bg-opacity-75" aria-hidden="true">
           </div>
       
           <div x-show="mobileMenuOpen"
               x-transition:enter="transition ease-in-out duration-300 transform"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in-out duration-300 transform"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               x-on:click.away="mobileMenuOpen=false" className="relative flex-1 flex flex-col max-w-xs w-full pt-5 pb-4 bg-slate-900">
       
               <div x-show="mobileMenuOpen"
                   x-transition:enter="ease-in-out duration-300"
                   x-transition:enter-start="opacity-0"
                   x-transition:enter-end="opacity-100"
                   x-transition:leave="ease-in-out duration-300"
                   x-transition:leave-start="opacity-100"
                   x-transition:leave-end="opacity-0"
                   className="absolute top-0 right-0 -mr-12 pt-2">
                   <button x-on:click="mobileMenuOpen=false" type="button" className="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                       <span className="sr-only">Close sidebar</span>
                       @svg('icons/cross', 'h-6 w-6 text-white')
                   </button>
               </div>
       
               <div className="flex-shrink-0 flex items-center px-4">
                   @svg('icons/logo-h', 'h-8 w-auto text-gray-50')
               </div>
               <div className="mt-5 flex-1 h-0 overflow-y-auto">
                   <nav className="px-2 space-y-1">
                       <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                       <a href="{{ route('home') }}"
                           className="{{ request()->routeIs('home') ?
                           'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                           'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                           @svg('icons/home', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                           Dashboard
                       </a>
       
       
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
                           }" x-init="stayOpen()" className="block" x-cloak>
                               <div className="text-gray-300 bg-slate-900 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                                   <button x-on:click="open=!open" className="flex flex-grow items-center justify-between py-2">
                                       <div className="flex items-center">
                                           @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                                           <div className="font-semibold text-base">Students</div>
                                       </div>
                                       <span className="bg-slate-700 rounded-md">
                                           <svg fill="currentColor" viewBox="0 0 20 20" :className="{'rotate-180': open, 'rotate-0': !open}" className="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                       </span>
                                   </button>
                               </div>
                               <div x-show="open" x-collapse.duration.500ms>
                                   <div className="">
                                       <a href="{{ route('admissions.index') }}" className="{{ request()->routeIs('admissions*') ?
                                           'text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                           'text-gray-300 bg-slate-900 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                           @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                           Registrations
                                       </a>
                                       <a href="{{ route('student.index') }}"
                                       className="{{ request()->routeIs('student*') ?
                                           'text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                           'text-gray-300 bg-slate-900 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                           @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                           Students
                                       </a>
                                   </div>
                               </div>
                           </div>
                       @endcan
                       @can('admission')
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
                           }" x-init="stayOpen()" className="block" x-cloak>
                               <div className="text-gray-300 bg-slate-900 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                                   <button x-on:click="open=!open" className="flex flex-grow items-center justify-between py-2">
                                       <div className="flex items-center">
                                           @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                                           <div className="font-semibold text-base">Students</div>
                                       </div>
                                       <span className="bg-slate-700 rounded-md">
                                           <svg fill="currentColor" viewBox="0 0 20 20" :className="{'rotate-180': open, 'rotate-0': !open}" className="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                       </span>
                                   </button>
                               </div>
                               <div x-show="open" x-collapse.duration.500ms>
                                   <div className="">
                                       <a href="{{ route('applications.index') }}" className="{{ request()->routeIs('applications*') ?
                                           'text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                           'text-gray-300 bg-slate-900 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                           @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                           Applicants
                                       </a>
                                       <a href="{{ route('admissions.index') }}" className="{{ request()->routeIs('admissions*') ?
                                           'text-gray-300 bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg':
                                           'text-gray-300 bg-slate-900 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm ml-1 font-medium rounded-lg' }}">
                                           @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                           Admission List
                                       </a>
                                   </div>
                               </div>
                           </div>
                       @endcan
       
                       @can('_finance')
                           <a href="{{ url('finance/students?query=&filters=status:ongoing') }}"
                               className="{{ request()->routeIs('finance.students*') ?
                               'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                               'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                               @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                               Students
                           </a>
                       @endcan
                       
                        @can('_finance')
                           @if (\Auth::user()->person->courses->isNotEmpty())
                               <a href="{{ route('course.index') }}"
                                   className="{{ request()->routeIs('course*') ?
                                   'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                                   'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                                   @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                                   Courses
                               </a>
                           @endif
                       @endcan
                       @can('student')
                           <a href="{{ route('student.courses') }}"
                               className="{{ request()->routeIs('student.courses*') ?
                               'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                               'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                               @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                               Courses
                           </a>
                       @endcan
       
                       @can('_finance')
                       <a href="{{ route('personnel.index') }}"
                           className="{{ request()->routeIs('personnel*') ?
                           'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                           'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                           @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                           Personnel
                       </a>
                       <a href="{{ route('semester.index') }}"
                           className="{{ request()->routeIs('personnel*') ?
                           'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                           'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" className="text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6">
                               <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                           </svg>
                           Semesters
                       </a>
       
                       <a href="{{ route('programs') }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                           @svg('icons/newspaper' , 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                           Curricula
                       </a>
       
                       <a href="{{ route('advisors') }}" className="{{ request()->routeIs('advisors*') ?
                           'text-gray-300 bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg':
                           'text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg'}}">
                           @svg('icons/academic-cap', 'text-gray-400 group-hover:text-gray-300 mr-4 flex-shrink-0 h-6 w-6')
                           Advisors
                       </a>
       
                       <a href="{{ route('fees.academicYears') }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                           @svg('icons/money' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                           Fees
                       </a>
                       <a href="{{ route('course.appointment') }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                           @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                           Course Appointments
                       </a>
       
                       @if (!empty(app('courseRegistration')) && app('courseRegistration') == ['registration'])
                       <a href="{{ route('course.registration.index') }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                           @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                           Course Appointments
                       </a>
                       @endif
                       @if (!empty(app('courseRegistration')) && app('courseRegistration') == ['add_drop'])
                       <a href="{{ route('course.addDrop.index') }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                           @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                           Add and Drop
                       </a>
                       @endif
                       @endcan
       
                       @can('department_head')
                           <a href="{{ route('dep_head.grades.finalization') }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Grades Finalization
                           </a>
                           @php
                               $authPerson = Auth::user()->person;
       
                               $depHeadRoleId = \DB::table('personnel_roles')->select('id')
                                   ->where('bis_role_key', 'bis_department_head')
                                   ->first()?->id;
       
                               $appointment = \App\Models\PersonnelAppointment::active()
                                   ->where('personnel_id', $authPerson->id)
                                   ->where('personnel_role_id', $depHeadRoleId)
                                   ->first();
       
                               $firstProgram = $appointment->schoolUnit->department->studyPrograms->first()?->id;
                           @endphp 
                           @if ($appointment)
                           <a href="{{ route('dep_head.curriculums', $firstProgram) }}" className="text-gray-300 bg-slate-900 hover:text-white group flex items-center px-2 py-2 text-base font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Curriculums
                           </a>
                           @endif
                       @endcan
                   </nav>
               </div>
           </div>
       
           <div className="flex-shrink-0 w-14" aria-hidden="true">
               <!-- Dummy element to force sidebar to shrink to fit close icon -->
           </div>
       </div>
       
       
       
       
       
       
       <!-- Static sidebar for desktop -->
       <div className="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0">
           <!-- Sidebar component, swap this element with another sidebar if you like -->
           <div className="flex-1 flex flex-col min-h-0 bg-slate-900">
               <a href="{{ route('student.index') }}" className="flex items-center h-16 flex-shrink-0 px-4 bg-slate-800">
                   @svg('icons/logo-h', 'h-8 w-auto text-gray-50')
               </a>
               <div className="flex-1 flex flex-col overflow-y-auto">
                   <nav className="flex-1 px-2 py-4 space-y-1">
                       <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                       <a href="{{ route('home') }}"
                           className="{{ request()->routeIs('home') ?
                               'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                               'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}"
                           >
                           @svg('icons/home', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                           Dashboard
                       </a>
       
                       @canany(['student_affairs', 'finance'])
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
                       x-init="stayOpen()" className="block" x-cloak>
                           <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                               <button x-on:click="open=!open" className="flex flex-grow items-center justify-between py-2">
                                   <div className="flex items-center">
                                       @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                       <div className="font-semibold">Students</div>
                                   </div>
                                   <span className="bg-slate-700 rounded-md">
                                       <svg fill="currentColor" viewBox="0 0 20 20" :className="{'rotate-180': open, 'rotate-0': !open}" className="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                   </span>
                               </button>
                           </div>
                           <div x-show="open" x-collapse.duration.500ms>
                               <div className="">
                                   <a href="{{ route('admissions.index') }}"
                                       className="{{ request()->routeIs('admissions*') ?
                                       ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                       'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       Registrations
                                   </a>
                                   <a href="{{ route('student.index') }}"
                                       className="{{ request()->routeIs('student*') ?
                                       ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                       'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       Students
                                   </a>
                               </div>
                           </div>
                       </div>
                       @endcanany
       
                       @can('admission')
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
                       x-init="stayOpen()" className="block" x-cloak>
                           <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                               <button x-on:click="open=!open" className="flex flex-grow items-center justify-between py-2">
                                   <div className="flex items-center">
                                       @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                       <div className="font-semibold">Students</div>
                                   </div>
                                   <span className="bg-slate-700 rounded-md">
                                       <svg fill="currentColor" viewBox="0 0 20 20" :className="{'rotate-180': open, 'rotate-0': !open}" className="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                   </span>
                               </button>
                           </div>
                           <div x-show="open" x-collapse.duration.500ms>
                               <div className="">
                                   <a href="{{ route('applications.index') }}"
                                       className="{{ (request()->routeIs('applications.index') || request()->routeIs('admission.create')) ?
                                       ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                       'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       Applicants
                                   </a>
                                   <a href="{{ route('admissions.index') }}"
                                       className="{{ request()->routeIs('admissions*') ?
                                       ' text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                                       'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       Admission List
                                   </a>
                               </div>
                           </div>
                       </div>
                       @endcan
       
                       {{-- @can('admission')
                       <div x-data="{open:false}" className="block" x-cloak>
                           <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                               <button x-on:click="open=!open" className="flex flex-grow items-center justify-between py-2">
                                   <div className="flex items-center">
                                       @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                       <div className="font-semibold">Students</div>
                                   </div>
                                   <span className="bg-slate-700 rounded-md">
                                       <svg fill="currentColor" viewBox="0 0 20 20" :className="{'rotate-180': open, 'rotate-0': !open}" className="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                   </span>
                               </button>
                           </div>
                           <div x-show="open" x-collapse.duration.500ms>
                               <div className="">
                                   <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       <a href="{{ route('applications.index') }}">Applicants</a>
                                   </div>
                                   <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       <a href="{{ route('admissions.index') }}">Admission List</a>
                                   </div>
                               </div>
                           </div>
                       </div>
                       @endcan --}}
       
                       @can('_finance')
                           <a href="{{ url('finance/students?query=&filters=status:ongoing') }} "
                               className="{{ request()->routeIs('finance.students*') ?
                               'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                               'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                               @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Students
                           </a>
                       @endcan
                       @can('_finance')
                           @if (\Auth::user()->person->courses->isNotEmpty())
                               <a href="{{ route('course.index') }}"
                                   className="{{ request()->routeIs('course*') ?
                                   'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                                   'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                                   @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                   Courses
                               </a>
                           @endif
                       @endcan
                       @can('student')
                           <a href="{{ route('student.courses') }}"
                               className="{{ request()->routeIs('student.courses*') ?
                               'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg' :
                               'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg' }}">
                               @svg('icons/book-open', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Courses
                           </a>
                       @endcan
       
                        @can('_finance')
                           <a href="{{ route('personnel.index') }}"
                               className="{{ request()->routeIs('personnel*') ?
                               'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                               'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                               @svg('icons/users', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Personnel
                           </a>
                       @endcan
       
                       @can('_finance')
                           <a href="{{ route('semester.index') }}"
                               className="{{ request()->routeIs('personnel*') ?
                               'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                               'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" className="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6">
                                   <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                                 </svg>
                               Semesters
                           </a>
                       @endcan
       
                       @can('_finance')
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
                           x-init="stayOpen()" className="block" x-cloak>
                               <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 text-sm font-medium rounded-lg">
                                   <button x-on:click="open=!open"  className="flex flex-grow items-center justify-between py-2">
                                       <div className="flex items-center">
                                           @svg('icons/academic-cap', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                           <div className="font-semibold">Academic Advisor</div>
                                       </div>
                                       <span className="bg-slate-700 rounded-md">
                                           <svg fill="currentColor" viewBox="0 0 20 20" :className="{'rotate-180': open, 'rotate-0': !open}" className="inline w-5 h-5 transition-transform rounded p-0.5 duration-200 transform md:-mt-1"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                       </span>
                                   </button>
                               </div>
                           <div x-show="open" x-collapse.duration.500ms>
                               <div className="">
                                   <div className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2.5 text-sm font-medium rounded-lg my-1">
                                       @svg('icons/right-arrow', 'text-gray-400 animate-pulse group-hover:text-gray-300 mr-4 flex-shrink-0 h-5 w-5')
                                       <a href="{{ route('advisor.students') }}">Students</a>
                                   </div>
                               </div>
                           </div>
                       </div>
                       @endcan
       
                       @can('_finance')
                           <a href="{{ route('programs') }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               <!-- Heroicon name: outline/calendar -->
                               @svg('icons/newspaper' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Curricula
                           </a>
                       @endcan
       
                       @can('_finance')
                           <a href="{{ route('advisors') }}" className="{{ request()->routeIs('advisors*') ?
                               'text-white bg-slate-900 bg-slate-800 border border-transparent hover:cursor-pointer group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' :
                               'text-gray-300 bg-slate-900 hover:bg-slate-800 hover:cursor-pointer hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg my-1' }}">
                               @svg('icons/academic-cap', 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                           Advisors
                           </a>
                       @endcan
       
                        @can('_finance')
                           <a href="{{ route('fees.academicYears') }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               @svg('icons/money' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Fees
                           </a>
                       @endcan
                        @can('_finance')
                           <a href="{{ route('course.appointment') }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Course Appointments
                           </a>
                       @endcan
                       @can('student')
                       {{-- @if (!empty(app('courseRegistration')) && app('courseRegistration')[0] === 'registration') --}}
                       @if (true)
                           <a href="{{ route('course.registration.index') }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Course Registrations
                           </a>
                           @endif
                       @endcan
                       @can('student')
                           {{-- @if (!empty(app('courseRegistration')) && app('courseRegistration')[0] === 'add_drop') --}}
                           @if (true)
                               <a href="{{ route('course.addDrop.index') }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                                   @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                                   Add and Drop
                               </a>
                           @endif
                       @endcan
                       @can('_finance')
                           <a href="{{ route('grades.finalization', app('currentSemester')->id) }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Grades Finalization
                           </a>
                       @endcan
                       @can('department_head')
                           <a href="{{ route('dep_head.grades.finalization') }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Grades Finalization
                           </a>
                           @php
                               $authPerson = Auth::user()->person;
       
                               $depHeadRoleId = \DB::table('personnel_roles')->select('id')
                                   ->where('bis_role_key', 'bis_department_head')
                                   ->first()?->id;
       
                               $appointment = \App\Models\PersonnelAppointment::active()
                                   ->where('personnel_id', $authPerson->id)
                                   ->where('personnel_role_id', $depHeadRoleId)
                                   ->first();
       
                               $firstProgram = $appointment->schoolUnit->department->studyPrograms->first()?->id;
                           @endphp 
                           @if ($appointment)
                           <a href="{{ route('dep_head.curriculums', $firstProgram) }}" className="text-gray-300 bg-slate-900 hover:bg-slate-800 hover:text-white group flex items-center px-2 py-2 text-sm font-medium rounded-lg">
                               @svg('icons/book-open' , 'text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6')
                               Curriculums
                           </a>
                           @endif
                       @endcan
                   </nav>
               </div>
           </div>
       </div>
       
    )
}