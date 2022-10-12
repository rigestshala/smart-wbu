<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body class="h-full">
    {{-- @if( true || Auth::user() )
    <div class="flex relative md:max-h-screen md:overflow-hidden">
        <x-menu></x-menu>
        <div class="relative flex flex-col flex-grow w-full md:w-9/12 lg:w-9/12">

            <div class="md:shadow-md md:z-20">
                <!-- Top Menu -->
                <x-top></x-top>
            </div>

            <!-- Content -->
            <div class="flex flex-col md:overflow-y-scroll" style="min-height: calc(100vh - 4rem);">

                 <!-- Breadcrumbs -->
                <x-breadcrumbs :title="$title"></x-breadcrumbs>

                <div class="px-8 md:pt-8 py-16"> --}}
                    {{-- <div class="flex justify-between items-center mb-8">
                        @if(isset($title))
                            <h2 class="text-2xl font-medium">{{ $title }}</h2>
                        @endif
            
                        @if(isset($action))
                            {{ $action }}
                        @endif
                    </div> --}}
                    {{-- <x-status></x-status>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    @else
        @yield('login')
    @endif

    @yield('scripts') --}}

    
   
    
    








    @if( true || Auth::user() )
    <div x-data="{mobileMenuOpen: false, profileDropdownOpen: false}">
       <x-new-menu></x-new-menu>
        <div class="md:pl-64 flex flex-col min-h-full">
            <x-new-top></x-new-top>
      
            <main class="flex-1">
                {{-- <x-breadcrumbs :title="$title"></x-breadcrumbs> --}}
                <div class="py-5">
                    <x-status></x-status>
                    <div class="mx-auto px-4 sm:px-6 md:px-8 mb-2">
                       <!-- This example requires Tailwind CSS v2.0+ -->
                        <div class="md:flex md:items-center md:justify-between">
                            @if(isset($title))
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-xl font-semibold leading-7 text-gray-900 sm:text-2xl sm:truncate">{{ $title }}</h2>
                                </div>
                            @endif
                            @if(isset($action))
                                <div class="mt-4 flex md:mt-0 md:ml-4">
                                    {{ $action }}
                                </div>
                            @endif
                        </div>
  
                        {{-- @if(isset($title))
                            <h2 class="text-2xl font-semibold text-gray-900">{{ $title }}</h2>
                        @endif
                        @if(isset($action))
                            {{ $action }}
                        @endif --}}
                    </div>
                    <div class="mx-auto px-4 sm:px-6 md:px-8">
                        <!-- Replace with your content -->
                        {{$slot}}
                        <!-- /End replace -->
                    </div>
                </div>
            </main>
        </div>
    </div>
    @else
        @yield('login')
    @endif

    @yield('scripts')
    <script src="{{ asset('js/app.js') }}"></script> 
    @stack('fund')
</body>
</html>
