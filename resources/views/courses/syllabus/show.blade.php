<x-layout>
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
                    <button type="button" class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Export Pdf</button>
                </template>    
                <template x-if="!syllabusLocked">
                    <div class="space-x-1 mb-2">
                        <button type="submit" class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ __('buttons.save_changes') }}</button>          
                        <button type="button" x-on:click="showFinalizeModal()" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ __('buttons.finalize') }}</button>          
                    </div>
                </template>    
            </div>
        </div>
        <div class="flex flex-col lg:flex-row">
            <div class="flex flex-col-reverse lg:flex-row w-full gap-2">
                <div class="table-container w-full lg:w-4/5">
                    @foreach(['general_info', 'materials', 'description', 'objectives', 'core_concepts', 'outline_albanian', 'outline_english', 'outcomes', 'additional_notes',] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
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