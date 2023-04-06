<x-layout title="Register Student">
    <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info', errors: {{ Js::from($errors->keys()) }} }" x-cloak
             class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('student.store', $admission->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @foreach(['general_info', 'family', 'family_address', 'student_address', 'language_info', 'high_school', 'previous_university', 'documents', 'photo', 'registration_info'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @php
                                // $student = $stu;//new App\Models\Student
                            @endphp
                            @include("students.tabs.{$key}")
                        </div>
                    @endforeach
                    <div class="float-right py-4 pr-3">
                        <x-primary-button type="submit">Register</x-primary-button>
                    </div>
                </form>
            </div>
            <div class="sidebar w-full lg:w-1/5 mb-4">
                @include('students.components.right-sidebar')
            </div>
        </div>
    </div>
</x-layout>
