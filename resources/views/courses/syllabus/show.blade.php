<x-layout>
<div x-data="load()" x-cloak>
    <form action="{{ route('course.syllabus.store', $course->id) }}" method="POST" id="form">
        @csrf
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold leading-6 text-gray-900">{{ $course->code }} Syllabus</h1>
                <template x-if="!syllabusLocked">
                    <div>
                        <p class="mt-1 text-sm text-gray-700">Ky seksion mund të ripërditësohet deri në fund të semestrit pavarsisht finalizimit të notave</p>
                        <p class="mb-2 text-sm text-gray-700">Ju lutemi të kryeni ndryshimet në të gjitha seksionet përpara se të shtypni butonin <span class="italic font-bold">Finalize</span> .</p>
                    </div>
                </template>
                <template x-if="syllabusLocked">
                    <p class="mb-1 text-sm text-gray-700">Ky seksion eshte finalizuar dhe nuk mund te kryen ndryshime.</p>
                </template>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <template x-if="!syllabusLocked">
                    <div class="space-x-1">
                        <x-success-button type="submit">Save draft</x-success-button>
                        <x-primary-button type="button" x-on:click="showFinalizeModal()">Finalize</x-primary-button>
                    </div>
                </template>    
            </div>
        </div>

        <div  class="flex flex-col lg:flex-row">
            <div class="flex flex-col-reverse lg:flex-row w-full gap-5">
                <div class="table-container w-full lg:w-4/5">
                    @foreach(['general_info', 'materials', 'description', 'objectives', 'core_concepts', 'outline_albanian', 'outline_english', 'outcome_albanian', 'outcome_english', 'additional_notes',] as $key)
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
                        console.log(this.syllabusLocked);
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