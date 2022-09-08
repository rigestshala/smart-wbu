<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body class="bg-gray-100 bg-zinc-100">
    @if( true || Auth::user() )
    <div class="flex relative md:max-h-screen md:overflow-hidden">
        <x-menu></x-menu>
        <div class="relative flex flex-col flex-grow w-full md:w-9/12 lg:w-9/12">

            <div class="md:shadow-md md:z-20">
                <!-- Top Menu -->
                <x-top></x-top>
            </div>

            <!-- Content -->
            <div class="flex flex-col md:overflow-y-scroll">

                 <!-- Breadcrumbs -->
                <x-breadcrumbs :title="$title"></x-breadcrumbs>

                <div class="px-8 md:pt-8 py-16">
                    {{-- <div class="flex justify-between items-center mb-8">
                        @if(isset($title))
                            <h2 class="text-2xl font-medium">{{ $title }}</h2>
                        @endif
            
                        @if(isset($action))
                            {{ $action }}
                        @endif
                    </div> --}}
                    <x-status></x-status>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    @else
        @yield('login')
    @endif

    @yield('scripts')
    
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
