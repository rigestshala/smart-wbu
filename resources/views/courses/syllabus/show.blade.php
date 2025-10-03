<x-layout>
<script  src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>

<div x-data="load()" x-cloak>
    <form action="{{ route('course.syllabus.store', $course->id) }}" method="POST" id="form">
        @csrf
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold leading-6 text-gray-900">{{ $course->code }}-{{ $course->section_order }} {{ __('courses/syllabus.syllabus') }}</h1>
                <template x-if="!syllabusLocked">
                    <div>
                        <p class="mb-2 text-sm text-gray-700">{{ __('This section may be updated until the end of the semester regardless of finalization of grades.') }}</p>
                        {{-- <p class="mb-2 text-sm text-gray-700">Ju lutemi të kryeni ndryshimet në të gjitha seksionet përpara se të shtypni butonin <span class="italic font-bold">Finalize</span> .</p> --}}
                    </div>
                </template>
                <template x-if="syllabusLocked">
                    <p class="mb-2 text-sm text-gray-700">{{ __('This section is finalized and no changes can be made.') }}</p>
                </template>
            </div>
            <div class="mt-4 mb-1 sm:ml-16 sm:mt-0 sm:flex-none">
                <template x-if="syllabusLocked">
                    <div x-data="{ isOpen: false }" class="text-right">
                        <div class="relative inline-block">
                            <div>
                                <button @click="isOpen = !isOpen" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                    Export PDF
                                    <svg x-show="!isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                    <svg x-show="isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M12.707 8.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>

                            @php
                                $program = $course->students->first()?->studyProgram;
                            @endphp

                            <!-- Dropdown menu -->
                            <div x-show="isOpen" @click.away="isOpen = false" class="absolute right-0 z-10 mt-2 w-28 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                                <div class="py-1" role="none">
                                    <a href="{{ route('print.courseSyllabus', ['lang' => 'sq', 'studyProgram' => $program?->id, 'course' => $course->id]) }}" 
                                        target="_blank" 
                                        class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" 
                                        role="menuitem" 
                                        tabindex="-1" 
                                        id="menu-item-0">
                                        Shqip
                                    </a>
                                    <a href="{{ route('print.courseSyllabus', ['lang' => 'en', 'studyProgram' => $program?->id, 'course' => $course->id]) }}" 
                                        target="_blank" 
                                        class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" 
                                        role="menuitem" 
                                        tabindex="-1" 
                                        id="menu-item-1">
                                        English
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>    
                <template x-if="!syllabusLocked">
                    <div class="space-x-1 mb-2">
                        <button type="submit" class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ __('buttons.save_changes') }}</button>          
                        <button type="button" x-on:click="showFinalizeModal()" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 _dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ __('buttons.finalize') }}</button>          
                    </div>
                </template>    
            </div>
        </div>
        <div class="flex flex-col lg:flex-row">
            <div class="flex flex-col-reverse lg:flex-row w-full gap-2">
                <div class="table-container w-full lg:w-4/5 space-y-4">
                    @foreach(['general_info', 'materials', 'description', 'objectives', 'core_concepts', 'outline_albanian', 'outline_english', 'outcomes', 'additional_notes',] as $key)
                        <div class="mx-auto mt-16" id="{{$key}}" x-intersect="() => {console.log('a'); tab = '{{ $key }}';}"  x-show="true || tab == '{{ $key }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">
                            @include("courses.syllabus.tabs.{$key}")
                        </div>
                    @endforeach
                </div>
                <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                    @include('courses.syllabus.components.right-sidebar')
                </div>
            </div>
        </div>
    </form>

    
    @section('scripts')
        <script>
            function load(){
                return { 
                    tab: window.location.hash ? window.location.hash.substring(1) : 'general_info',
                    course_id: {{ Js::from($course->id) }},
                    syllabusLocked: {{ Js::from($course->syllabusLocked) }},
                    showFinalizeModal(){ 
                        Swal.fire({
                            title: 'Finalize and lock syllabus?',
                            html: "<span style='font-weight:500'>If you finalize</span>, <span style='color:red; font-weight: 500;'>you won't be able to update it again.</span><br></br> Please, make sure you have completed all required fields before you click finalize.",
                            icon: 'warning',
                            showCancelButton: true,
                            showCloseButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Finalize!',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("form").setAttribute('action',"/course/"+this.course_id+"/syllabus/finalize/");
                                document.getElementById("form").submit();
                            }
                        });
                    },
                    init()
                    {
                        if(this.syllabusLocked){
                            this.$nextTick(() => {
                                const inputs = document.getElementById('form').querySelectorAll('input');
                                const textareas = document.getElementById('form').querySelectorAll('textarea');
        
                                inputs.forEach(input => {
                                    input.setAttribute("disabled", '');
                                    input.setAttribute("class", "bg-gray-200 cursor-not-allowed block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6");
                                });
                                textareas.forEach(textarea => {
                                    textarea.setAttribute("disabled", '');
                                    textarea.setAttribute("class", "bg-gray-200 cursor-not-allowed flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300");
                                });
                            })                            
                        }
                    }
                }
            }
        </script>
    @endsection
</div>
</x-layout>
