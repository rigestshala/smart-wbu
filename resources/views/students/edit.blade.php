<x-layout>
<form action="{{ route('student.update', $student->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="sm:flex sm:items-center lg:w-4/5">
        <div class="sm:flex-auto">
          <a href="{{ route('student.show', $student->id) }}" class="text-xl font-semibold text-blue-600 hover:underline hover:text-blue-500">{{ $student->fullname }}</a>
          <p class="mb-1.5 mt-0.5 text-sm text-gray-700">Here you can update student info. Make sure you click <strong>save</strong> button after making changes.</p>
        </div>
        <div class="mb-2 sm:mt-0 sm:ml-16 sm:flex-none pr-7">
            @can('update', $student)
              <x-primary-button type="submit">@svg('icons/bookmark', 'h4 w-4') Save Changes</x-primary-button>
            @else
              <x-primary-button class="cursor-not-allowed !opacity-50"
               disabled>@svg('icons/bookmark', 'h4 w-4') Save Changes</x-primary-button>
            @endcan
        </div>
    </div>
    <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }" x-cloak class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                @foreach(['general_info', 'family', 'family_address', 'student_address', 'language_info', 'high_school', 'previous_university', 'documents', 'photo', 'registration_info'] as $key)
                    <div class="mx-auto" x-show="tab == '{{ $key }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">
                        @include("students.tabs.{$key}")
                    </div>
                @endforeach
            </div>
            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('students.components.right-sidebar')
            </div>
        </div>
    </div>
</form>
</x-layout>
