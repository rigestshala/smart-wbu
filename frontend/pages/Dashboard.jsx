import {getAuthUser} from '@/api/user';

function classNames(...classes) {
    return classes.filter(Boolean).join(' ')
}

export default function Dashboard(){

    const {data: user, isLoading} = getAuthUser();

    const tabs = [
        { name: 'Personal', href: '#', current: false },
        { name: 'HR Appointment', href: '#', current: false },
        { name: 'Library', href: '#', current: true },
      ]

    if(isLoading) return 'loading...';

    return (
        <>
        <div className="h-full flex">
            <div className="flex flex-col min-w-0 flex-1 overflow-hidden">
                <div className="flex-1 relative z-0 flex overflow-hidden">
                <main className="flex-1 relative z-0 focus:outline-none xl:order-last">
                    <article>
                    {/* <!-- Profile header --> */}
                    <div>
                        
                        <div>
                        <div className="bg-gradient-to-r from-slate-300 to-slate-200 h-32 w-full rounded-t-lg object-cover lg:h-48"></div>
                        </div>
                        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                            <div className="flex">
                                if has photo
                                <div className="h-24 w-24 transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36 bg-cover bg-center"
                                    style={{ backgroundImage: `url(https://smart.wbu.edu.al/content/photos/${ user.person_type === 'App\\Models\\Personnel' ? 'personnel' : 'students' }/orig/${user.person.photo})` }}>
                                </div>
                                else 


                            {/* @if (Auth::user()->person->photo)
                                <img @click="modalOpen =!modalOpen" className="h-24 w-24 transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://smart.wbu.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" alt="photo">
                            @else
                                @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                            @endif */}
                            </div>
                            <div className="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                            <div className="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                                {/* <h1 className="text-2xl font-bold text-gray-900 truncate">{{ ucfirst(__('home.welcome')) }}, {{ Auth::user()->person->fullname }}</h1> */}
                            </div>
                            <div className="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                                <button type="button" className="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="-ml-1 mr-2 h-5 w-5 text-gray-400">
                                    <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                </svg>                         
                                {/* {{-- @svg('icons/user', '-ml-1 mr-2 h-5 w-5 text-gray-400') --}} */}
                                <span>My profile</span>
                                </button>
                                <button type="button" className="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                                    {/* <!-- Heroicon name: solid/phone --> */}
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="-ml-1 mr-2 h-5 w-5 text-gray-400">
                                    <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Password</span>
                                </button>
                            </div>
                            </div>
                        </div>
                        <div className="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                            {/* <h1 className="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1> */}
                        </div>
                        </div>
                    </div>
            
                    {/* <!-- Tabs -->
                    <div className="mt-6 sm:mt-2 2xl:mt-5">
                        <div className="border-b border-gray-200">
                        <div className="mx-auto px-4 sm:px-6">
                            <nav className="-mb-px flex space-x-8" aria-label="Tabs">
                            <a href="#" x-on:click="selected = 'personal'"
                                x-bind:className="selected === 'personal' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                                aria-current="page"> 
                                Personal 
                            </a>
                            <a href="#" x-on:click="selected = 'appointment'"
                                x-bind:className="selected === 'appointment' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                                aria-current="page"> 
                                HR Appointment
                            </a>

                            <a href="#" x-on:click="selected = 'library'"
                                x-bind:className="selected === 'library' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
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
                        <div className="mt-6 mx-auto px-4 sm:px-6">
                            <dl className="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">ID Number</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ Auth::user()->person->id_personal_number }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Email</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ Auth::user()->person->email }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Birthplace</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ Auth::user()->person->country->name }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Birthdate</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse(Auth::user()->person->birthdate)->format('d M Y') }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Internal Phone No</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ Auth::user()->person->internal_phone }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Employment Type</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ Str::ucfirst(Auth::user()->person->string_employment_type) }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                    <div x-show="selected === 'appointment'" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-90"
                        x-transition:enter-end="opacity-100 scale-100">
                        @foreach (Auth::user()->person->appointments()->active()->whereNull('deleted_at')->orderByDesc('id')->get() as $appointment)
                        <div className="mt-6 mx-auto px-4 sm:px-6 lg:px-8 pb-8 rounded-lg border-b border-gray-10">
                            <dl className="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-3">
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Role</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->roleType) }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Position</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->role->name) }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Unit</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->schoolUnit->name) }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Type</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->appointment_type) }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Start date / End date</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ ucfirst($appointment->start_date->format('d M Y')) }} - {{ ucfirst($appointment->end_date->format('d M Y')) }}</dd>
                                </div>
                
                                <div className="sm:col-span-1">
                                <dt className="text-sm font-medium text-gray-500">Is main?</dt>
                                <dd className="mt-1 text-sm text-gray-900">{{ $appointment->is_main ? 'Yes' : 'No' }}</dd>
                                </div>
                            </dl>
                        </div>
                        @endforeach
                    </div>
            
                    <div x-show="selected === 'library'" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-90"
                        x-transition:enter-end="opacity-100 scale-100">
                        <div className="mt-6 mx-auto px-4 sm:px-6">
                            <div className="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-gray-800 dark:text-green-400" role="alert">
                                <span className="font-medium">You currently have not taken any books from the library.</span> 
                            </div>
                        </div>
                    </div>
                        */}
                    </article>
                </main>
                </div>
            </div>
        </div>
        <div>
            <div className="sm:hidden">
            <label htmlFor="tabs" className="sr-only">
                Select a tab
            </label>
            {/* Use an "onChange" listener to redirect the user to the selected tab URL. */}
            <select
                id="tabs"
                name="tabs"
                className="block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm"
                defaultValue={tabs.find((tab) => tab.current).name}
            >
                {tabs.map((tab) => (
                <option key={tab.name}>{tab.name}</option>
                ))}
            </select>
            </div>
            <div className="hidden sm:block">
            <div className="border-b border-gray-200">
                <nav className="-mb-px flex space-x-8" aria-label="Tabs">
                {tabs.map((tab) => (
                    <a
                    key={tab.name}
                    href={tab.href}
                    className={classNames(
                        tab.current
                        ? 'border-indigo-500 text-indigo-600'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                        'whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium'
                    )}
                    aria-current={tab.current ? 'page' : undefined}
                    >
                    {tab.name}
                    </a>
                ))}
                </nav>
            </div>
            </div>
        </div>
        </>
        );
    }
    {/*
    <!-- Modal -->
    <div x-show="modalOpen" className="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
        <div className="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-cloak @click="modalOpen = false" x-show="modalOpen" 
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0"
            className="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
        </div>
        <span className="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div x-cloak x-show="modalOpen" 
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            className="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div>
                <img src="https://smart.wbu.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" alt="photo">
            </div>
        </div>
        </div>
    </div>
    </div> */}
{/* @can('student')
<div x-data="{ modalOpen: false, selected: 'personal' }" x-cloak>
<div className="h-full">
    <div className="flex flex-col min-w-0 flex-1 overflow-hidden">
    <div className="flex-1 relative z-0 flex overflow-hidden">
        <main className="flex-1 relative z-0 overflow-y-auto focus:outline-none xl:order-last">
        <article>
            <!-- Profile header -->
            <div>
            <div>
                {{-- <img className="h-32 w-full rounded-t-lg object-cover lg:h-48" src="{{ asset('gray-bg.jpg') }}" alt=""> --}}
                <div className="bg-gradient-to-r from-slate-300 to-slate-200 h-32 w-full rounded-t-lg object-cover lg:h-48"></div>
            </div>
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                <div className="flex">
                  @if (Auth::user()->person->photo)
                    <img @click="modalOpen =!modalOpen" className="h-24 w-24 transition-shadow duration-300 ease-in-out hover:shadow-lg hover:shadow-black/30 hover:cursor-pointer rounded-full ring-4 ring-white sm:h-36 sm:w-36" src="https://smart.wbu.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="">
                  @else
                    @svg('icons/avatar', 'h-24 w-24 rounded-full ring-4 ring-white sm:h-36 sm:w-36 text-gray-100 bg-blue-200')
                  @endif
                </div>
                <div className="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                    <div className="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                    <h1 className="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                    </div>
                    <div className="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                      <button type="button" className="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="-ml-1 mr-2 h-5 w-5 text-gray-400">
                          <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                        </svg>                         
                        {{-- @svg('icons/user', '-ml-1 mr-2 h-5 w-5 text-gray-400') --}}
                        <span>My profile</span>
                      </button>
                    <button type="button" className="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <!-- Heroicon name: solid/phone -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="-ml-1 mr-2 h-5 w-5 text-gray-400">
                          <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                        </svg>
                        <span>Password</span>
                    </button>
                    </div>
                </div>
                </div>
                <div className="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                    <h1 className="text-2xl font-bold text-gray-900 truncate">{{ Auth::user()->person->fullname }}</h1>
                </div>
            </div>
            </div>

            @if (!Auth::user()->active && Auth::user()->suspendedMessage)
            <div className="flex p-4 mt-6 sm:mb-2 2xl:-mb-2 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800" role="alert">
              <svg aria-hidden="true" className="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
              <span className="sr-only">Info</span>
              <div>
                <span className="font-medium">Message from Finance Office: </span>"{{ ucfirst(Auth::user()->suspendedMessage->text) }}"
              </div>
            </div>
            @endif

            <!-- Tabs -->
            <div className="mt-6 sm:mt-2 2xl:mt-5">
            <div className="border-b border-gray-200">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav className="-mb-px flex space-x-8" aria-label="Tabs">
                    <a href="#" x-on:click="selected = 'personal'"
                        x-bind:className="selected === 'personal' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page"> 
                        Personal 
                    </a>
                    <a href="#" x-on:click="selected = 'academic'"
                        x-bind:className="selected === 'academic' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page"> 
                        Academic
                    </a>

                    <a href="#" x-on:click="selected = 'library'"
                        x-bind:className="selected === 'library' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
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
                <div className="mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <dl className="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                        <div className="sm:col-span-1">
                        <dt className="text-sm font-medium text-gray-500">Student ID</dt>
                        <dd className="mt-1 text-sm text-gray-900">{{ Auth::user()->person->number }}</dd>
                        </div>
        
                        <div className="sm:col-span-1">
                        <dt className="text-sm font-medium text-gray-500">Email</dt>
                        <dd className="mt-1 text-sm text-gray-900">{{ Auth::user()->person->email }}</dd>
                        </div>
        
                        <div className="sm:col-span-1">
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
            <img src="https://smart.wbu.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="">
        </div>
    </div>
    </div>
</div>
</div> */}