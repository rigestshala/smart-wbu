@extends('components.master', ['title' => 'Register Student'])
@section('content')
<div class="flex flex-col lg:flex-row">
    <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }"
        class="flex flex-col-reverse lg:flex-row w-full gap-5">
        <div class="table-container w-full lg:w-4/5">
            <form action="{{ route('student.store') }}" method="POST">
                @csrf    
                @foreach(['general_info', 'family', 'family_address', 'student_address'] as $key)
                    <div class="mx-auto" x-show="tab == '{{ $key }}'">
                        @php
                            $student = new App\Models\Student
                        @endphp
                        @include("students.tabs.{$key}")
                    </div>
                @endforeach
                <div class="float-right py-4 pr-3">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Register</button>
                </div>
            </form>
        </div>
        <div class="sidebar w-full lg:w-1/5 mb-4">
            <div class="rounded-lg overflow-hidden shadow">
                <div class="">
                        @php
                            $tabs = [
                                'general_info' => 'General Info',
                                'family' => 'Family',
                                'family_address' => 'Family Address',
                                'student_address' => 'Student Address',
                                'language_info' => 'Language Info',
                                'high_school' => 'High School',
                                'previous_university' => 'Previous University',
                                'documents' => 'Documents',
                                'registration_info' => 'Registration Info',
                            ]
                        @endphp
    
                        @foreach( $tabs as $key => $label )
                            <div class="border-b border-gray-200 p-2 rounded-lg cursor-pointer"
                                :class="{ 'bg-yellow-300 text-red-500': tab === '{{ $key }}' }"
                                @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'">{{ $label }}</div>
                        @endforeach
                </div>
            </div>  
        </div>
    </div>
</div>
@endsection
