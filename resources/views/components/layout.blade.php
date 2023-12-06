@props(['hideMenu' => false, 'title'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    {{-- <link href="{{ vite('css/app.css') }}" rel="stylesheet"> --}}
    @vite('resources/assets/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fuse.js/dist/fuse.js"></script>

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

</head>
<body class="h-full" x-data="{}" x-cloak>
@if( true || Auth::user() )
    <div x-data="{mobileMenuOpen: false, profileDropdownOpen: false , langDropdownOpen: false}">
        @if(!$hideMenu)
            <x-new-menu></x-new-menu>
        @endif
        <div class="@if(!$hideMenu) md:pl-64 @endif flex flex-col min-h-full">
            @if(!$hideMenu)
                <x-new-top></x-new-top>
            @endif
            <main class="flex-1">
                {{-- <x-breadcrumbs :title="$title"></x-breadcrumbs> --}}
                <div class="py-5">
                    <x-status></x-status>
                    <div class="mx-auto px-4 sm:px-6 md:px-8">
                        <!-- This example requires Tailwind CSS v2.0+ -->
                        <div class="flex items-center justify-between">
                            @if(isset($title))
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-semibold leading-7 text-gray-900 sm:text-2xl sm:truncate">{{ $title }}</h3>
                                </div>
                            @endif
                            @if(isset($action))
                                <div class="flex">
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
@stack('scripts')
<script src="{{ asset('js/app.js') }}"></script>
@stack('bottom')

<script>
    window.onload = function() {
        const forms = document.querySelectorAll('form');
    
        forms.forEach(form => {
            addEventListener ('keypress', function (e) {
                if (e.keyCode === 13) {
                    console.log('handled');
                e.preventDefault ();
                }
            })
        });
    }
</script>

</body>
</html>
