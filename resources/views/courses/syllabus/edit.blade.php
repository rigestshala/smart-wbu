<x-layout title="{{ $course->code }} Syllabus">
    <div class="flex p-4 mb-4 w-full lg:w-3/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
        <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <span class="sr-only">Info</span>
        <div>
          <span class="font-medium">
                Ky seksion mund të ripërditësohet deri në fund të semestrit pavarsisht finalizimit të notave <br>
                Ju lutemi të kryeni ndryshimet në të gjitha seksionet përpara se të shtypni butonin <span class="italic font-bold">Update</span> .
            </span>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row">
        <div
            x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }"
            class="flex flex-col-reverse lg:flex-row w-full gap-5">

            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('syllabus.store', $course->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    @foreach(['general_info', 'materials', 'description', 'objectives', 'core_concepts', 'outline_albanian', 'outline_english', 'outcome_albanian', 'outcome_english', 'additional_notes',] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @include("courses.syllabus.tabs.{$key}")
                        </div>
                    @endforeach

                    <div class="float-right flex space-x-2 py-4 pr-3">
                        <x-success-button type="submit">Save</x-success-button>
                        <a href="#" class="duration-300 font-bold py-2 px-4 rounded-lg bg-blue-500 text-gray-50">Finalize</a>
                    </div>
                </form>
            </div>

            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('courses.syllabus.components.right-sidebar')
            </div>
        </div>
    </div>
</x-layout>