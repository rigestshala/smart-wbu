<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    
    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"> 

    {{-- TODO: Replace the plugins from the cdn. They override the warmGray/stone gray from the tailwind config.    --}}
    {{-- <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script> --}}
    <script src="https://unpkg.com/flowbite@1.4.1/dist/datepicker.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>
<body>
    @if( true || Auth::user() )
    <div class="flex mb-12 relative">
        @include('components.menu')
        <div class="flex flex-col flex-grow w-full md:w-9/12 lg:w-9/12">
            <!-- Top Menu -->
            @include('components.top')
            <!-- Content -->
            <div class="flex flex-col px-8 xs:mt-12 mt-24 [83px]">
                @if(isset($title))
                    <h2 class="text-2xl font-medium mb-10">{{ $title }}</h2>
                @endif

                @if (session('status'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">{{ session('status') }}</strong>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            @svg('icons/cross', 'h-6 w-6 text-green-500')
                        </span>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @else
        @yield('login')
    @endif
</body>
</html>
