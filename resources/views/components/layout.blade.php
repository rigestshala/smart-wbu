@props(['hideMenu' => false, 'title'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">

    @vite('resources/assets/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fuse.js/dist/fuse.js"></script>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Text:ital@0;1&family=Source+Sans+3:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    <style>
        /* @media (min-width: 768px) {
            .body{
                padding-top: 56px;
            }
            .notice {
                background-color: rgb(252 211 77);
                z-index: 100;
                position: fixed;
                width: 100%;
                top: 0;
            }
        }
        @media (max-width: 768px) {
            .body{
                padding-top: 0;
            }
            .notice {
                background-color: rgb(252 211 77);
                z-index: 100;
                width: 100%;
                position: sticky;
                top: 0;
            }
        } */
    </style>
</head>
<body class="h-full sans body" x-data="{}" x-cloak>

    @if(false)
    <div class="bg-amber-300 p-4 flex justify-between notice">
        <div class="flex gap-4 items-center">
            <span class="font-bold">Notice!</span>
            <span>The course Add &amp; Drop period for Bachelor and Integrated Programs (Medicine, Dentistry, and Pharmacy) will take place between <strong>23-24 October</strong>.</span>
        </div>
    </div>
    @endif

    @if( true || Auth::user() )
        <div x-data="{mobileMenuOpen: false, profileDropdownOpen: false , langDropdownOpen: false}" style="padding-bottom: 80px">
            @if(!$hideMenu)
                <x-new-menu></x-new-menu>
            @endif
            <div class="@if(!$hideMenu) md:pl-64 @endif flex flex-col min-h-full" _style="padding-bottom: 80px">
                @if(!$hideMenu)
                    <x-new-top></x-new-top>
                @endif
                <main class="flex-1">
                    {{-- <x-breadcrumbs :title="$title"></x-breadcrumbs> --}}
                    <div class="py-4">
                        <x-status></x-status>
                        <div class="mx-auto px-4 sm:px-6 md:px-8">
                            <!-- This example requires Tailwind CSS v2.0+ -->
                            <div class="flex items-center justify-between">
                                @if(isset($title))
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg mb-1 font-semibold leading-7 text-gray-900 sm:text-lg sm:truncate">{{ $title }}</h3>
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
        @can('student')
            @if(auth()->user()->person?->has_course_registration_period && !auth()->user()->person?->has_register_semester_courses)
            <div x-data="{
                registrationModalOpen: false,
                storageKey: 'registration_modal_dismissed_{{ app('latestSemester')->id }}',
                init() {
                    this.registrationModalOpen = !localStorage.getItem(this.storageKey);
                },
                dismiss() {
                    localStorage.setItem(this.storageKey, '1');
                    this.registrationModalOpen = false;
                }
            }">
                <div x-show="registrationModalOpen" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="registration-modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div x-cloak x-show="registrationModalOpen"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div x-cloak x-show="registrationModalOpen"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                            <div>
                                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100">
                                    <svg class="h-6 w-6 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-5">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="registration-modal-title">
                                        {{ __('Course Registration') }}
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            {{ __('The course registration period is currently open. Please register your semester courses as soon as possible.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                                <a @click="dismiss()" href="{{ route('course.registration.index') }}" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:col-start-2 sm:text-sm">
                                    {{ __('Register Now') }}
                                </a>
                                <button @click="dismiss()" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                                    {{ __('Later') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endcan
    @else
        @yield('login')
    @endif

    @yield('scripts')
    @stack('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('bottom')

    @cannot(['student_affairs'])
	<script>
		window.fwSettings={
		'widget_id':205000000436
		};
		!function(){if("function"!=typeof window.FreshworksWidget){var n=function(){n.q.push(arguments)};n.q=[],window.FreshworksWidget=n}}()
	</script>
	<script type='text/javascript' src='https://euc-widget.freshworks.com/widgets/205000000436.js' async defer></script>
    @endcannot

    <script>
        window.onload = function() {
            const forms = document.querySelectorAll('form');
            const textareas = document.querySelectorAll('textarea');

            forms.forEach(form => {
                form.addEventListener('keypress', function(e) {
                    // Allow Enter key only in the currently focused textarea
                    const activeElement = document.activeElement;

                    if (e.keyCode === 13 && activeElement.tagName.toLowerCase() !== 'textarea') {
                        e.preventDefault(); // Prevent default action in other inputs
                    }
                });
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