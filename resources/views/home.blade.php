<x-layout>
  {{-- {{ Js::from( app('courseRegistration') ) }} --}}
@can('personnel')
<div x-data="{ modalOpen: false, selected: 'personal' }" x-cloak>
  <div class="h-full flex">
      <div class="flex flex-col min-w-0 flex-1 overflow-hidden">
        <div class="flex-1 relative z-0 flex overflow-hidden">
          <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none xl:order-last">
            <article>
              <!-- Profile header -->
              <div>
                <div>
                  <img class="h-32 w-full rounded-t-lg object-cover lg:h-48" src="{{ asset('gray-bg.jpg') }}" alt="">
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                  <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                    <div class="flex">
                      @if (Auth::user()->person->photo)
                        <img class="h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" alt="">
                      @else
                        @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                      @endif
                      </div>
                    <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                      <div class="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ ucfirst(__('home.welcome')) }}, {{ Auth::user()->person->fullname }}</h1>
                      </div>
                      <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <!-- Heroicon name: solid/mail -->
                          <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                          </svg>
                          <span>Message</span>
                        </button>
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <!-- Heroicon name: solid/phone -->
                          <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                          </svg>
                          <span>Call</span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                  </div>
                </div>
              </div>
    
              <!-- Tabs -->
              <div class="mt-6 sm:mt-2 2xl:mt-5">
                <div class="border-b border-gray-200">
                  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                      <a href="#" x-on:click="selected = 'personal'"
                          x-bind:class="selected === 'personal' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                          'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                          aria-current="page"> 
                          Personal 
                      </a>
                      <a href="#" x-on:click="selected = 'appointment'"
                          x-bind:class="selected === 'appointment' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                          'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                          aria-current="page"> 
                          HR Appointment
                      </a>

                      <a href="#" x-on:click="selected = 'library'"
                          x-bind:class="selected === 'library' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                          'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                          aria-current="page"> 
                          Library
                      </a>
                    </nav>
                  </div>
                </div>
              </div>
    
              <!-- Description list -->
              <div x-show="selected === 'personal'" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">ID Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->id_personal_number }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->email }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Birthplace</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->country->name }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Birthdate</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse(Auth::user()->person->birthdate)->format('d M Y') }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Internal Phone No</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->internal_phone }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Employment Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Str::ucfirst(Auth::user()->person->string_employment_type) }}</dd>
                        </div>
                    </dl>
                </div>
              </div>
              <div x-show="selected === 'appointment'" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                {{-- @php
                  $appointment = Auth::user()->person->appointments->last();
                @endphp --}}
                
                <div class="mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Role</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->id_personal_number }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->email }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Birthplace</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->country->name }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Birthdate</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse(Auth::user()->person->birthdate)->format('d M Y') }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Internal Phone No</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->internal_phone }}</dd>
                        </div>
        
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Employment Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ Str::ucfirst(Auth::user()->person->string_employment_type) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
    
              <!-- Team member list -->
              {{-- <div class="mt-8 max-w-5xl mx-auto px-4 pb-12 sm:px-6 lg:px-8">
                <h2 class="text-sm font-medium text-gray-500">Team members</h2>
                <div class="mt-1 grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div class="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-pink-500">
                    <div class="flex-shrink-0">
                      <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    </div>
                    <div class="flex-1 min-w-0">
                      <a href="#" class="focus:outline-none">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        <p class="text-sm font-medium text-gray-900">Leslie Alexander</p>
                        <p class="text-sm text-gray-500 truncate">Co-Founder / CEO</p>
                      </a>
                    </div>
                  </div>
    
                  <div class="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-pink-500">
                    <div class="flex-shrink-0">
                      <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    </div>
                    <div class="flex-1 min-w-0">
                      <a href="#" class="focus:outline-none">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        <p class="text-sm font-medium text-gray-900">Michael Foster</p>
                        <p class="text-sm text-gray-500 truncate">Co-Founder / CTO</p>
                      </a>
                    </div>
                  </div>
    
                  <div class="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-pink-500">
                    <div class="flex-shrink-0">
                      <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    </div>
                    <div class="flex-1 min-w-0">
                      <a href="#" class="focus:outline-none">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        <p class="text-sm font-medium text-gray-900">Dries Vincent</p>
                        <p class="text-sm text-gray-500 truncate">Manager, Business Relations</p>
                      </a>
                    </div>
                  </div>
    
                  <div class="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-pink-500">
                    <div class="flex-shrink-0">
                      <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    </div>
                    <div class="flex-1 min-w-0">
                      <a href="#" class="focus:outline-none">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        <p class="text-sm font-medium text-gray-900">Lindsay Walton</p>
                        <p class="text-sm text-gray-500 truncate">Front-end Developer</p>
                      </a>
                    </div>
                  </div>
                </div>
              </div> --}}
            </article>
          </main>
        </div>
      </div>
  </div>
</div>
@endcan
@can('student')
<div x-data="{ modalOpen: false, selected: 'personal' }" x-cloak>
    <div class="h-full">
        <div class="flex flex-col min-w-0 flex-1 overflow-hidden">
        <div class="flex-1 relative z-0 flex overflow-hidden">
            <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none xl:order-last">
            <article>
                <!-- Profile header -->
                <div>
                <div>
                    <img class="h-32 w-full rounded-t-lg object-cover lg:h-48" src="{{ asset('gray-bg.jpg') }}" alt="">
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                    <div class="flex">
                        <img @click="modalOpen =!modalOpen" class="h-24 w-24 rounded-full hover:cursor-pointer ring-4 ring-white sm:h-36 sm:w-36" src="https://bis.beder.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="">
                    </div>
                    <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                        <div class="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                        </div>
                        <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                            <!-- Heroicon name: solid/mail -->
                            <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                            <span>Message</span>
                        </button>
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                            <!-- Heroicon name: solid/phone -->
                            <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                            </svg>
                            <span>Call</span>
                        </button>
                        </div>
                    </div>
                    </div>
                    <div class="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                    </div>
                </div>
                </div>
    
                <!-- Tabs -->
                <div class="mt-6 sm:mt-2 2xl:mt-5">
                <div class="border-b border-gray-200">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <a href="#" x-on:click="selected = 'personal'"
                            x-bind:class="selected === 'personal' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                            'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                            aria-current="page"> 
                            Personal 
                        </a>
                        <a href="#" x-on:click="selected = 'academic'"
                            x-bind:class="selected === 'academic' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                            'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                            aria-current="page"> 
                            Academic
                        </a>

                        <a href="#" x-on:click="selected = 'library'"
                            x-bind:class="selected === 'library' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                            'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                            aria-current="page"> 
                            Library
                        </a>
                    </nav>
                    </div>
                </div>
                </div>
    
                <!-- Description list -->
                <div x-show="selected === 'personal'" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100">
                    <div class="mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Student ID</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->number }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->email }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Gender</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Str::ucfirst(Auth::user()->person->string_gender) }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Birthdate</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse(Auth::user()->person->birthdate)->format('d M Y') }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Citizenship</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->nationality->name }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Identification Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->id_personal_number }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>


                <div x-show="selected === 'academic'" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100">
                    <div class="mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Program of Study</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->studyProgram->name }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Program Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Str::ucfirst(Auth::user()->person->studyProgram->type) }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Department</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->studyProgram->department->name }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Faculty</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Auth::user()->person->studyProgram->department->faculty->name }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Enrollment Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse(Auth::user()->person->reg_date)->format('d M Y') }}</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">General Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Str::ucfirst(Auth::user()->person->status) }}</dd>
                            </div>

                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Semester Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">Registered</dd>
                            </div>
            
                            <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Finance Status</dt>
                            <dd class="mt-1 text-sm text-gray-900">OK</dd>
                            </div>

                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Academic Advisor</dt>
                                <dd class="mt-1 text-sm text-gray-900">@if (Auth::user()->person->advisor)  {{ Auth::user()->person->advisor->personnel->first_name }} {{ Auth::user()->person->advisor->personnel->last_name }}, {{ Auth::user()->person->advisor->personnel->title }}@endif</dd>
                            </div>
                        </dl>
                    </div>
                </div>
                <div x-show="selected === 'library'" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100">
                    <div class="mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400" role="alert">
                            <span class="font-medium">You currently have not taken any books from the library.</span> 
                          </div>
                    </div>
                </div>
            </article>
            </main>
        </div>
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-cloak @click="modalOpen = false" x-show="modalOpen" 
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div x-cloak x-show="modalOpen" 
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="">
                <img class="" src="https://bis.beder.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="">
            </div>
        </div>
        </div>
    </div>
</div>
@endcan
</x-layout>