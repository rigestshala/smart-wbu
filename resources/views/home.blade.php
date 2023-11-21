<x-layout>
  {{-- {{ Js::from( app('courseRegistration') ) }} --}}
@can('personnel')
<div x-data="{ modalOpen: false, selected: 'personal' }" x-cloak>
  <div class="h-full flex">
      <div class="flex flex-col min-w-0 flex-1 overflow-hidden">
        <div class="flex-1 relative z-0 flex overflow-hidden">
          <main class="flex-1 relative z-0 focus:outline-none xl:order-last">
            <article>
              <!-- Profile header -->
              <div>
                
                <div>
                  {{-- <img class="h-32 w-full rounded-t-lg object-cover lg:h-48" src="{{ asset('gray-bg.jpg') }}" alt=""> --}}
                  <div class="bg-gradient-to-r from-slate-300 to-slate-200 h-32 w-full rounded-t-lg object-cover lg:h-48"></div>
                  {{-- <svg class="absolute h-96 sm:-inset-20 opacity-50 text-red-800 origin-bottom-left lg:origin-left scale-150" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="isolation:isolate" viewBox="0 0 252.6 58" width="100%" height="58px"> <g fill="currentColor"> <!-- Pjesa e djathtë e logos (B) --> <path d=" M 42.95 0.239 C 38.584 0.924 34.353 2.295 30.3 4.307 C 29.004 4.962 28.81 5.022 28.587 4.828 C 27.29 3.681 24.772 3.934 21.867 5.484 C 19.304 6.869 16.593 8.896 13.21 11.965 C 11.408 13.604 8.055 17.09 7.4 17.999 L 7.117 18.402 L 9.247 18.416 C 11.586 18.431 14.343 18.789 16.95 19.4 L 18.589 19.802 L 20.079 18.506 C 22.12 16.718 25.979 12.725 27.156 11.16 C 28.482 9.387 29.183 7.942 29.272 6.75 C 29.332 6.184 29.287 5.692 29.183 5.499 C 28.974 5.111 29.093 5.052 31.164 4.485 C 33.906 3.755 35.47 3.845 36.588 4.813 C 37.377 5.484 37.571 6.005 37.467 7.212 C 37.377 8.464 36.469 10.341 35.038 12.248 C 33.861 13.813 29.496 18.238 27.201 20.189 L 25.607 21.53 L 26.858 22.231 C 30.434 24.242 32.148 26.82 32.148 30.217 C 32.163 38.158 21.36 47.664 10.588 49.199 C 9.694 49.318 8.651 49.437 8.249 49.452 L 7.519 49.497 L 8.428 50.704 C 11.169 54.339 15.296 56.753 20.377 57.706 C 22.582 58.124 27.425 58.094 29.987 57.632 C 33.742 56.976 36.99 55.874 40.864 53.967 C 46.466 51.21 52.024 46.845 55.734 42.256 C 59.31 37.831 62.543 31.662 64.092 26.328 C 65.672 20.905 65.97 15.6 64.927 11.518 C 63.645 6.512 60.427 2.876 55.793 1.222 C 53.186 0.299 51.845 0.075 48.09 0.016 C 45.349 -0.029 44.41 0.016 42.95 0.239 Z " fill="currentColor"></path> <!-- Pjesa e majtë qendrore e logos (B) --> <path d=" M 6.446 20.175 C 5.88 20.234 5.791 20.294 5.224 21.232 C 4.882 21.784 4.33 22.797 3.988 23.467 C 3.407 24.659 2.051 27.848 2.051 28.042 C 2.051 28.295 5.701 27.207 8.025 26.254 C 10.946 25.062 14.298 23.244 16.19 21.814 C 16.98 21.232 16.995 21.203 16.637 21.083 C 14.835 20.398 9.351 19.906 6.446 20.175 Z " fill="currentColor"></path> <!-- Pjesa e majtë dhe poshtme e logos (B) --> <path d=" M 17.382 22.067 C 13.806 24.793 7.385 27.803 2.691 28.921 C 1.693 29.174 1.619 29.219 1.41 29.725 C 1.067 30.604 0.591 32.809 0.337 34.746 C -0.154 38.382 -0.095 44.654 0.427 45.176 C 0.516 45.265 1.261 45.31 2.17 45.295 C 7.921 45.161 13.643 42.628 17.919 38.322 C 23.893 32.273 24.653 25.24 19.647 22.305 C 18.232 21.486 18.142 21.471 17.382 22.067 Z " fill="currentColor"></path> </g> </svg> --}}
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                  <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                    <div class="flex">
                      @if (Auth::user()->person->photo)
                        <img @click="modalOpen =!modalOpen" class="h-24 w-24 object-cover object-top transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" alt="photo">
                      @else
                        @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                      @endif
                      </div>
                    <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                      <div class="hidden 2xl:block mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ ucfirst(__('home.welcome')) }}, {{ Auth::user()->person->fullname }}</h1>
                      </div>
                      <div class="2xl:hidden mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ ucfirst(__('home.welcome')) }}, {{ Auth::user()->person->first_name }}</h1>
                      </div>
                      <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                          </svg>                         
                          {{-- @svg('icons/user', '-ml-1 mr-2 h-5 w-5 text-gray-400') --}}
                          <span>My profile</span>
                        </button>
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                            <!-- Heroicon name: solid/phone -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                              <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                            </svg>
                            <span>Password</span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->first_name }}</h1>
                  </div>
                </div>
              </div>
    
              <!-- Tabs -->
              <div class="mt-6 sm:mt-2 2xl:mt-5">
                <div class="border-b border-gray-200">
                  <div class="mx-auto px-4 sm:px-6">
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
                <div class="mt-6 mx-auto px-4 sm:px-6">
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
                @foreach (Auth::user()->person->appointments()->active()->whereNull('deleted_at')->orderByDesc('id')->get() as $appointment)
                  <div class="mt-6 mx-auto px-4 sm:px-6 lg:px-8 pb-8 rounded-lg border-b border-gray-10">
                      <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-3">
                          <div class="sm:col-span-1">
                          <dt class="text-sm font-medium text-gray-500">Role</dt>
                          <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->roleType) }}</dd>
                          </div>
          
                          <div class="sm:col-span-1">
                          <dt class="text-sm font-medium text-gray-500">Position</dt>
                          <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->role->name) }}</dd>
                          </div>
          
                          <div class="sm:col-span-1">
                          <dt class="text-sm font-medium text-gray-500">Unit</dt>
                          <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->schoolUnit->name) }}</dd>
                          </div>
          
                          <div class="sm:col-span-1">
                          <dt class="text-sm font-medium text-gray-500">Type</dt>
                          <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->appointment_type) }}</dd>
                          </div>
          
                          <div class="sm:col-span-1">
                          <dt class="text-sm font-medium text-gray-500">Start date / End date</dt>
                          <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->start_date->format('d M Y')) }} - {{ ucfirst($appointment->end_date->format('d M Y')) }}</dd>
                          </div>
          
                          <div class="sm:col-span-1">
                          <dt class="text-sm font-medium text-gray-500">Is main?</dt>
                          <dd class="mt-1 text-sm text-gray-900">{{ $appointment->is_main ? 'Yes' : 'No' }}</dd>
                          </div>
                      </dl>
                  </div>
                @endforeach
              </div>
    
              <div x-show="selected === 'library'" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 mx-auto px-4 sm:px-6">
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
          <div>
              <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" alt="photo">
          </div>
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
                    {{-- <img class="h-32 w-full rounded-t-lg object-cover lg:h-48" src="{{ asset('gray-bg.jpg') }}" alt=""> --}}
                    <div class="bg-gradient-to-r from-slate-300 to-slate-200 h-32 w-full rounded-t-lg object-cover lg:h-48"></div>
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                    <div class="flex">
                      @if (Auth::user()->person->photo)
                        <img @click="modalOpen =!modalOpen" class="h-24 w-24 transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://bis.beder.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="">
                      @else
                        @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                      @endif
                    </div>
                    <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                        <div class="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                        </div>
                        <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                          <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                              <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                            </svg>                         
                            {{-- @svg('icons/user', '-ml-1 mr-2 h-5 w-5 text-gray-400') --}}
                            <span>My profile</span>
                          </button>
                        <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                            <!-- Heroicon name: solid/phone -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5 text-gray-400">
                              <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                            </svg>
                            <span>Password</span>
                        </button>
                        </div>
                    </div>
                    </div>
                    <div class="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                    </div>
                </div>
                </div>

                @if (!Auth::user()->active && Auth::user()->suspendedMessage)
                <div class="flex p-4 mt-6 sm:mb-2 2xl:-mb-2 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800" role="alert">
                  <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                  <span class="sr-only">Info</span>
                  <div>
                    <span class="font-medium">Message from Finance Office: </span>"{{ ucfirst(Auth::user()->suspendedMessage->text) }}"
                  </div>
                </div>
                @endif
    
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
            <div>
                <img src="https://bis.beder.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="">
            </div>
        </div>
        </div>
    </div>
</div>
@endcan
</x-layout>