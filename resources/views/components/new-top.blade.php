<div class="sticky top-0 z-10 flex-shrink-0 flex h-16 bg-white shadow">
    <button type="button" x-on:click="mobileMenuOpen=true" class="px-4 border-r border-gray-200 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 md:hidden">
        <span class="sr-only">Open sidebar</span>
        <!-- Heroicon name: outline/menu-alt-2 -->
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
        </svg>
    </button>
    <div class="flex-1 px-4 flex justify-between">
        <div class="flex-1 flex">
            {{-- <form class="w-full flex md:ml-0" action="#" method="GET">
            <label for="search-field" class="sr-only">Search</label>
            <div class="relative w-full text-gray-400 focus-within:text-gray-600">
                <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none">
                <!-- Heroicon name: solid/search -->
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
                </div>
                <input id="search-field" class="block w-full h-full pl-8 pr-3 py-2 border-transparent text-gray-900 placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-0 focus:border-transparent sm:text-sm" placeholder="Search" type="search" name="search">
            </div>
            </form> --}}
        </div>
        <div class="flex items-center gap-x-4 lg:gap-x-6">
            <div class="relative">
                <button type="button" x-on:click="langDropdownOpen=!langDropdownOpen" class="py-1.5 text-gray-400 hover:text-gray-500">
                    <span class="sr-only">Change language</span>
                    @if (app()->getLocale() === 'sq')
                        @svg('icons/albanian-flag', 'h-6 w-7 rounded-md')
                    @else
                        @svg('icons/uk-flag', 'h-6 w-7 rounded-md')
                    @endif
                </button>
                <div x-show="langDropdownOpen" x-cloak x-on:click.away="langDropdownOpen=false"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95" 
                    class="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                    <!-- Active: "bg-gray-50", Not Active: "" -->
                    
                    <a href="{{ route('change.language', ['language' => 'sq']) }}" class="block px-3 py-1 flex items-center text-sm hover:bg-gray-100 leading-6 text-gray-900" role="menuitem" tabindex="-1" id="user-menu-item-0">
                        @svg('icons/albanian-flag', 'mr-3 h-5 w-6 rounded-md')
                        Shqip
                    </a>
                    <a href="{{ route('change.language', ['language' => 'en']) }}" class="block px-3 py-1 flex items-center text-sm hover:bg-gray-100 leading-6 text-gray-900" role="menuitem" tabindex="-1" id="user-menu-item-1">
                        @svg('icons/uk-flag', 'mr-3 h-5 w-6 rounded-md')
                        English
                    </a>
                </div>
            </div>
            
            <!-- Separator -->
            <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-900/10" aria-hidden="true"></div>
            <!-- Profile dropdown -->
            <div class="relative">
                <div>
                    <button type="button" x-on:click="profileDropdownOpen=!profileDropdownOpen" class="-m-1.5 flex items-center p-1.5" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <span class="sr-only">Open user menu</span>
                        @can('personnel') 
                            @if (Auth::user()->person->photo)
                            <img class="h-8 w-8 rounded-full bg-gray-50" src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" alt="photo">
                            @else
                                @svg('icons/avatar', 'h-8 w-8 rounded-full text-gray-100 bg-blue-300')
                            @endif
                            <span class="hidden lg:flex lg:items-center">
                                <span class="ml-4 text-sm font-semibold leading-6 text-gray-900" aria-hidden="true">{{ Auth::user()->person->fullname }}</span>
                                <svg class="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        @endcan
                        @can('student')
                            @if (Auth::user()->person->photo)
                                <img class="h-8 w-8 rounded-full bg-gray-50" src="https://bis.beder.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" alt="photo">
                            @else
                                @svg('icons/avatar', 'h-8 w-8 rounded-full text-gray-100 bg-blue-300')
                            @endif
                            <span class="hidden lg:flex lg:items-center">
                                <span class="ml-4 text-sm font-semibold leading-6 text-gray-900" aria-hidden="true">{{ Auth::user()->person->fullname }}</span>
                                <svg class="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </span>
                        @endcan
                    </button>
                    {{-- <button type="button" x-on:click="profileDropdownOpen=!profileDropdownOpen" class="max-w-xs bg-white flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <span class="sr-only">Open user menu</span>
                        @can('personnel') 
                            @if (Auth::user()->person->photo)
                                <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ Auth::user()->person->photo }}" class="h-8 w-8 rounded-full" alt="photo">
                            @else
                                @svg('icons/avatar', 'h-8 w-8 rounded-full text-gray-100 bg-blue-300')
                            @endif
                        @endcan
                        @can('student')
                            @if (Auth::user()->person->photo)
                                <img src="https://bis.beder.edu.al/content/photos/students/orig/{{ Auth::user()->person->photo }}" class="h-8 w-8 rounded-full" alt="photo">
                            @else
                                @svg('icons/avatar', 'h-8 w-8 rounded-full text-gray-100 bg-blue-300')
                            @endif
                        @endcan
                    </button> --}}
                </div>
                <div x-show="profileDropdownOpen" x-cloak x-on:click.away="profileDropdownOpen=false"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95"
                    class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                    {{-- <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 active:bg-gray-100" role="menuitem" tabindex="-1" id="user-menu-item-0">Your Profile</a>
    
                    <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 active:bg-gray-100" role="menuitem" tabindex="-1" id="user-menu-item-1">Settings</a> --}}
    
                    <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 active:bg-gray-100" role="menuitem" tabindex="-1" id="user-menu-item-2"
                        onclick="event.preventDefault();
                                      document.getElementById('logout-form').submit();">
                      {{ __('Log out') }}
                    </a>
  
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
  </div>