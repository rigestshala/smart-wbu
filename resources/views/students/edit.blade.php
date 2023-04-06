<x-layout title="Student">
    <div class="flex flex-col lg:flex-row">
        <div
            x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }" x-cloak
            class="flex flex-col-reverse lg:flex-row w-full gap-5">

            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('student.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    @foreach(['general_info', 'family', 'family_address', 'student_address', 'language_info', 'high_school', 'previous_university', 'documents', 'photo', 'registration_info'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @include("students.tabs.{$key}")
                        </div>
                    @endforeach

                    <div class="float-right py-4 pr-3">
                        <x-primary-button type="submit">Save Changes</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('students.components.right-sidebar')
            </div>
        </div>
    </div>
</x-layout>
