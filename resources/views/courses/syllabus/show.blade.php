<x-layout title="{{ $course->code }} Syllabus">
    <div x-data="load()" x-cloak>
        <template x-if="!syllabusLocked">
            <div class="flex p-4 mb-4 w-full lg:w-3/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">
                        Ky seksion mund të ripërditësohet deri në fund të semestrit pavarsisht finalizimit të notave <br>
                        Ju lutemi të kryeni ndryshimet në të gjitha seksionet përpara se të shtypni butonin <span class="italic font-bold">Finalize</span> .
                    </span>
                </div>
            </div>
        </template>
       
        <template x-if="syllabusLocked">
            <div class="flex p-4 mb-4 w-full lg:w-3/5 text-xs sm:text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-yellow-200 dark:text-yellow-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">
                        Ky seksion eshte finalizuar dhe nuk mund te kryen ndryshime.
                    </span>
                </div>
            </div>
        </template>
   
        <div  class="flex flex-col lg:flex-row">
            <div class="flex flex-col-reverse lg:flex-row w-full gap-5">
                <div class="table-container w-full lg:w-4/5">
                    <form action="{{ route('course.syllabus.store', $course->id) }}" method="POST" id="form">
                        @csrf
                        @foreach(['general_info', 'materials', 'description', 'objectives', 'core_concepts', 'outline_albanian', 'outline_english', 'outcome_albanian', 'outcome_english', 'additional_notes',] as $key)
                            <div class="mx-auto" x-show="tab == '{{ $key }}'">
                                @include("courses.syllabus.tabs.{$key}")
                            </div>
                        @endforeach
    
                        <div class="float-right flex py-4">
                            <template x-if="!syllabusLocked">
                                <div>
                                    {{-- <a href="{{ route('print.courseSyllabus', [$course->id, 'al']) }}" target="blank" class="duration-300  font-bold py-2.5 px-4 rounded-lg bg-blue-500 hover:bg-blue-600 text-gray-50">Pdf</a> --}}
                                    <x-success-button type="submit">Save draft</x-success-button>
                                    <a href="#" x-on:click="showFinalizeModal()" class="duration-300  font-bold py-2.5 px-4 rounded-lg bg-blue-500 hover:bg-blue-600 text-gray-50">Finalize</a>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>
    
                <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                    @include('courses.syllabus.components.right-sidebar')
                </div>
            </div>
        </div>
    
        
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
                                document.getElementById("form").setAttribute('action',"/course/syllabus/finalize/"+this.course_id+"/");
                                document.getElementById("form").submit();
                            }
                            })
                        },
                        init()
                        {
                            if(this.syllabusLocked){
                                this.$nextTick(() => {
                                    const inputs = document.getElementById('form').querySelectorAll('input');
                                    const textareas = document.getElementById('form').querySelectorAll('textarea');
            
                                    inputs.forEach(input => {
                                        input.setAttribute("disabled", '');
                                        input.setAttribute("class", "bg-gray-200 cursor-not-allowed border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2");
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