<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
        <script src="https://unpkg.com/flowbite@1.4.1/dist/datepicker.js"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    </head>
<body class="bg-gray-100">

    <div class="min-h-full">
        <nav class="bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                <img class="h-8 w-8" src="https://tailwindui.com/img/logos/workflow-mark-indigo-500.svg" alt="Workflow">
                </div>
                <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
                    <a href="#" class="bg-gray-900 text-white px-3 py-2 rounded-md text-sm font-medium" aria-current="page">Dashboard</a>
    
                    <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Team</a>
    
                    <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Projects</a>
    
                    <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Calendar</a>
    
                    <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Reports</a>
                </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                <button type="button" class="bg-gray-800 p-1 rounded-full text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white">
                    <span class="sr-only">View notifications</span>
                    <!-- Heroicon name: outline/bell -->
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </button>
    
                <!-- Profile dropdown -->
                <div x-data="{ open: false }" class="ml-3 relative">
                    <button @click="open = ! open" type="button" class="max-w-xs bg-gray-800 rounded-full flex items-center text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <span class="sr-only">Open user menu</span>
                        <img class="h-8 w-8 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    </button>
                    <div x-show="open" @click.outside="open = false" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem" tabindex="-1" id="user-menu-item-0">Your Profile</a>
    
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem" tabindex="-1" id="user-menu-item-1">Settings</a>
    
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem" tabindex="-1" id="user-menu-item-2">Sign out</a>
                    </div>
                </div>
                </div>
            </div>
            <div class="-mr-2 flex md:hidden">
                <!-- Mobile menu button -->
                <button type="button" class="bg-gray-800 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white" aria-controls="mobile-menu" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <!--
                    Heroicon name: outline/menu
    
                    Menu open: "hidden", Menu closed: "block"
                -->
                <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <!--
                    Heroicon name: outline/x
    
                    Menu open: "block", Menu closed: "hidden"
                -->
                <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                </button>
            </div>
            </div>
        </div>
    
        <!-- Mobile menu, show/hide based on menu state. -->
        <div class="md:hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
            <a href="#" class="bg-gray-900 text-white block px-3 py-2 rounded-md text-base font-medium" aria-current="page">Dashboard</a>
    
            <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Team</a>
    
            <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Projects</a>
    
            <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Calendar</a>
    
            <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Reports</a>
            </div>
            <div class="pt-4 pb-3 border-t border-gray-700">
            <div class="flex items-center px-5">
                <div class="flex-shrink-0">
                <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                </div>
                <div class="ml-3">
                <div class="text-base font-medium leading-none text-white">Tom Cook</div>
                <div class="text-sm font-medium leading-none text-gray-400">tom@example.com</div>
                </div>
                <button type="button" class="ml-auto bg-gray-800 flex-shrink-0 p-1 rounded-full text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white">
                <span class="sr-only">View notifications</span>
                <!-- Heroicon name: outline/bell -->
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                </button>
            </div>
            <div class="mt-3 px-2 space-y-1">
                <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Your Profile</a>
    
                <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Settings</a>
    
                <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Sign out</a>
            </div>
            </div>
        </div>
        </nav>
    
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            </div>
        </header>
        <main>
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="container mx-auto">
                <div class="p-5">
                    <div class="mt-2 px-5 bg-white rounded-lg py-10 shadow-lg bg-white">
                        <form action="/create-student" method="POST">
                            {{ csrf_field() }}
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Name</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white md:w-1/2">
                                            <input type="text" name="name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Name">
                                            @if($errors->has('name'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('name')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Surname</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white md:w-1/2">
                                            <input type="text" name="surname" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Surname">
                                            @if($errors->has('surname'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('surname')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Name</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white md:w-1/2">
                                            <input type="text" name="father_name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Father's Name">
                                            @if($errors->has('father_name'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('father_name')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Gender</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex md:w-1/2">
                                            <select id="gender" name="gender" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option>Male</option>
                                                <option>Female</option>
                                            </select>
                                            @if($errors->has('gender'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('gender')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-2 mb-2">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birthdate</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="w-full flex-1 mx-3">
                                        <div class="relative">
                                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                                            </div>
                                            <input datepicker type="text" name="birthdate" class="bg-gray-50 focus:ring-indigo-500 pl-10 md:w-1/2 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Select date">
                                            @if($errors->has('birthdate'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('birthdate')}}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white md:w-1/2">
                                            <input type="text" name="birth_place" id="birth_place" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Birth Place">
                                            @if($errors->has('birth_place'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('birth_place')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place Country</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex md:w-1/2">
                                            <select id="country_id" name="country_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select birth country</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div> 
                                        @if($errors->has('birth_country'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('birth_country')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">ID document type/Number</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex md:w-1/2">
                                            <select id="document_type" name="document_type" class="bg-gray-50 mr-2 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option>Passport</option>
                                                <option>Id Card</option>
                                            </select>
                                            <input type="text" name="personal_number" id="personal_number" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Number">
                                        </div>
                                        @if($errors->has('personal_number'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('personal_number')}}
                                            </small>
                                        @endif    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Marital Status</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 flex bg-white md:w-1/2">
                                            <select id="status" name="status" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select marital status</option>
                                                <option>Single</option>
                                                <option>Married</option>
                                            </select>
                                        </div> 
                                        @if($errors->has('status'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('status')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Blood Type</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 flex bg-white md:w-1/2">
                                            <select id="blood" name="blood" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select blood group</option>
                                                <option>A Rh-</option>
                                                <option>B Rh+</option>
                                                <option>B Rh-</option>
                                                <option>AB Rh+</option>
                                                <option>AB Rh-</option>
                                                <option>0 Rh+</option>
                                                <option>0 Rh-</option>
                                            </select>
                                        </div> 
                                        @if($errors->has('blood'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('blood')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Citizenship</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 flex bg-white md:w-1/2">
                                            <select id="citizenship" name="citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select citizenship</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}">
                                                        @if ($country->nationality == NULL)
                                                            {{ $country->name }} 
                                                        @else
                                                            {{ $country->nationality }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>    
                                        @if($errors->has('citizenship'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('citizenship')}}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Secondary Citizenship</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex md:w-1/2">
                                            <select id="second_citizenship" name="second_citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select second citizenship</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}">
                                                        @if ($country->nationality == NULL)
                                                            {{ $country->name }} 
                                                        @else
                                                            {{ $country->nationality }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>  
                                        @if($errors->has('second_citizenship'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('second_citizenship')}}
                                            </small>
                                        @endif  
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Personal E-mail</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white md:w-1/2">
                                            <input type="email" name="email" id="email" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Email">
                                            @if($errors->has('email'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('email')}}
                                                </small>
                                            @endif  
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Phone Number</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white md:w-1/2">
                                            <input type="tel" name="phone" id="phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Phone Number">
                                            @if($errors->has('phone'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('phone')}}
                                                </small>
                                            @endif  
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="float-right">
                                <button type="submit" class="bg-green-500 rounded px-3 py-2 hover:bg-green-600">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </main>
    </div>
</body>
</html>
