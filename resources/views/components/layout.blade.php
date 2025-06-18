@props(['hideMenu' => false, 'title'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    {{-- <link href="{{ vite('css/app.css') }}" rel="stylesheet"> --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite('resources/assets/css/app.css')
    {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}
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
        @canany(['academic_advisor', 'student'])
            {{-- @if (auth()->user()->is_student && !auth()->user()->person->has_register_semester_courses) --}}
            @if (false)
            <div class="fixed bottom-0 inset-x-0 pb-2 sm:pb-4">
                <div class="max-w-xl ml-auto px-2 sm:px-6">
                <div class="p-2 rounded-lg bg-indigo-600 shadow-lg sm:p-3">
                    <div class="flex items-center justify-between flex-wrap">
                        <div class="w-0 flex-1 flex items-center">
                            <span class="flex p-2 rounded-lg bg-indigo-800">
                            <!-- Heroicon name: outline/speakerphone -->
                            <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                            </span>
                            <p class="ml-3 font-medium text-white truncate">
                            <span class="md:hidden"> 
                                Course reg. period ends in 
                                <span class="md:hidden bg-blue-100 text-blue-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-blue-400 border border-blue-400">
                                    <svg class="w-2.5 h-2.5 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                                    </svg>
                                    16-11-2024 11:59:59
                                </span>
                            </span>
                            <span class="hidden md:inline">Info! Course registration period ends in</span>
                            <span class="hidden md:inline-flex bg-blue-100 text-blue-800 text-xs font-medium items-center px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-blue-400 border border-blue-400">
                                <svg class="w-2.5 h-2.5 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                                </svg>
                                16-11-2024 11:59:59
                            </span>
                            </p>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            @endif
        @endcanany
    @else
        @yield('login')
    @endif

    @yield('scripts')
    @stack('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('bottom')

    <script>
        window.onload = function() {

            /*
           @if (auth()->user()->isStudent)
                @if (session()->has('show_additionals_exams_alert') && auth()->user()->person->studyProgram->type === 'bachelor' && auth()->user()->person->status === 'ongoing')
                    @if (auth()->user()->person->birthplace_country_id == 3)
                        Swal.fire({
                            title: 'Njoftim i Rëndësishëm!',
                            html: 'Ju njoftojmë se aplikimet për provimet shtesë për studentët Bachelor, të cilët kanë lëndë të mbartura me <b>D-</b> ose <b>F</b>, janë në datat <b>12 qershor</b>, pranë Zyrës së Sekretarisë Mësimore.<br><br>Ju mund të aplikoni deri në <b>3 lëndë</b> dhe duhet të paraqiteni fizikisht pranë zyrës për të plotësuar formularin, pasi aplikimi nëpërmjet emailit nuk pranohet.<br><br>Provimet do të zhvillohen në datë <b>13 qershor</b> dhe kanë një pagesë <b>50 euro për lëndë</b>.<br><br>Studentët që janë në prag diplomimi, kanë deri në 3 lëndë të mbartura dhe nuk e kanë shfrytëzuar më parë mundësinë e provimeve shtesë, nuk kryejnë pagesë për këtë aplikim.',
                            icon: 'info',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            fetch("{{ route('clear.bachelor.alert') }}", { method: "POST", headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
                        });
                    @else
                        Swal.fire({
                            title: 'Important Notification!',
                            html: 'We would like to inform you that the applications for additional exams for Bachelor students, who have failed courses with <b>D-</b> or <b>F</b>, are on <b>June 12th</b>, at the Registrar\'s Office.<br><br>You can sign for up to <b>3 courses</b> and be physically present at the office to fill the form, as the application via email is not accepted.<br><br>The exams will take place on <b>June 13th</b>, with a fee of <b>50 euros per course</b>.<br><br>Students who are on the verge of graduation, have up to 3 failed courses, and did not enter additional exams before, do not have to pay for this application.',
                            icon: 'info',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            fetch("{{ route('clear.bachelor.alert') }}", { method: "POST", headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
                        });
                    @endif
                @endif
            @endif 
            */


            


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
