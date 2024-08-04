<x-layout>
<form action="{{ route('admissions.store', $application->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="sm:flex sm:items-center lg:w-4/5">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">Admission - Student info</h1>
          <p class="mb-1.5 mt-0.5 text-sm text-gray-700">Here you can send <strong>{{ $application->name }} {{ $application->surname }} </strong> to registration office. Make sure you click <strong>save</strong> button after filling all required fields.</p>
        </div>
        <div class="mb-2 sm:mt-0 sm:ml-16 sm:flex-none pr-8">
          <x-success-button type="submit">@svg('icons/bookmark', 'h4 w-4') Save All</x-success-button>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }" x-cloak class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                @php
                    $admission = new App\Models\Admission
                @endphp
                @foreach(['general_info', 'family', 'family_address', 'student_address', 'language_info', 'high_school', 'previous_university', 'admission_info', 'program_and_scholarship'] as $key)
                    <div class="mx-auto" x-show="tab == '{{ $key }}'">
                        @include("admissions.tabs.{$key}")
                    </div>
                @endforeach
            </div>
            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('admissions.components.right-sidebar')
            </div>
        </div>
    </div>
</form>
</x-layout>