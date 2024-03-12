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

</head>
<body class="h-full" x-data="{}" x-cloak>
    <span class="hidden">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</span>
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

        <!--
        Make sure you add some bottom padding to pages that include a sticky banner like this to prevent
        your content from being obscured when the user scrolls to the bottom of the page.
        -->
        @if (false)
        <div class="pointer-events-none fixed inset-x-0 bottom-0 sm:flex sm:justify-center sm:px-6 sm:pb-5 lg:px-8">
            <div class="pointer-events-auto ml-auto flex items-center justify-between gap-x-6 bg-gray-900 px-6 py-2.5 sm:rounded-xl sm:py-3 sm:pl-4 sm:pr-3.5">
            <p class="text-sm leading-6 text-white">
                <a href="#">
                <strong class="font-semibold">Course Registration</strong><svg viewBox="0 0 2 2" class="mx-2 inline h-0.5 w-0.5 fill-current" aria-hidden="true"><circle cx="1" cy="1" r="1" /></svg>Period ends in 2023-11-16 11:59:59 &nbsp;<span aria-hidden="true">&rarr;</span>
                </a>
            </p>
            <button type="button" class="-m-1.5 flex-none p-1.5">
                <span class="sr-only">Dismiss</span>
                <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                </svg>
            </button>
            </div>
        </div>
        @endif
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
        document.addEventListener('DOMContentLoaded', function() {
            const userImages = document.querySelectorAll('.user-image');

            userImages.forEach(function(userImage) {
                userImage.addEventListener('click', function() {
                    // Get the image source
                    const imageUrl = userImage.getAttribute('src');

                    // Show SweetAlert dialog with the image
                    Swal.fire({
                        imageUrl: imageUrl,
                        imageAlt: 'User Image',
                        showCloseButton: true,
                        focusConfirm: false
                    });
                });
            });
        });
    </script>
</body>
</html>
