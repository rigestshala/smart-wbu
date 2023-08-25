<x-layout>
    <form action="{{ route('student.store', $admission->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
    
        <div class="sm:flex sm:items-center lg:w-4/5">
            <div class="sm:flex-auto">
              <h1 class="text-xl font-semibold text-gray-900">Register {{ $student->fullname }}</h1>
              <p class="mb-1.5 mt-0.5 text-sm text-gray-700">Here you can register this student. Make sure you click <strong>save</strong> button after making changes.</p>
            </div>
            <div class="mb-2 sm:mt-0 sm:ml-16 sm:flex-none pr-8">
              <x-primary-button type="submit">@svg('icons/bookmark', 'h4 w-4') Save All</x-primary-button>
            </div>
        </div>
        <div class="flex flex-col lg:flex-row">
            <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info', errors: {{ Js::from($errors->keys()) }} }" x-cloak
                class="flex flex-col-reverse lg:flex-row w-full gap-5">
                <div class="table-container w-full lg:w-4/5">
                    @php
                        $tabs = ['general_info', 'family', 'family_address', 'student_address', 'language_info', 'high_school', 'previous_university', 'documents', 'photo', 'scholarship', 'registration_info'];
                    @endphp
                    @foreach($tabs as $tab)
                        <div class="mx-auto" x-show="tab == '{{ $tab }}'">
                            @include("students.tabs.{$tab}")
                        </div>
                    @endforeach
                </div>
                <div class="sidebar w-full lg:w-1/5 mb-4">
                    @include('students.components.right-sidebar')
                </div>
            </div>
        </div>
    </form>
</x-layout>
