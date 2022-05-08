<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body class="bg-gray-100">
    @if( true || Auth::user() )
    <div class="flex mb-12 relative">
        <x-menu></x-menu>
        <div class="relative flex flex-col flex-grow w-full md:w-9/12 lg:w-9/12">
            <!-- Top Menu -->
            <x-top></x-top>

            <!-- Breadcrumbs -->
            <x-breadcrumbs :title="$title"></x-breadcrumbs>
            <!-- Content -->
            <div class="flex flex-col px-8 mt-16 md:mt-8">
                @if(isset($title))
                    <h2 class="text-2xl font-medium mb-10">{{ $title }}</h2>
                @endif

                @if (session('status'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert"
                        x-data="{open: true}" x-init="setTimeout( ()=> open = false, 3000)" x-show="open">
                        <strong class="font-bold">{{ session('status') }}</strong>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" @click="() => open = false">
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

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
