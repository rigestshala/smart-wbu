@extends('components.master', ['title' => 'Student'])

@section('content')
<div class="flex flex-col lg:flex-row">
    <div 
        x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }"
        class="flex flex-col-reverse lg:flex-row w-full gap-5">

        <div class="table-container w-full lg:w-4/5">
            <form action="{{ route('student.update', $student->id) }}" method="POST">
                @csrf
                @method('PATCH')

                @foreach(['general_info', 'family', 'family_address', 'student_address'] as $key)
                    <div class="mx-auto" x-show="tab == '{{ $key }}'">
                        @include("students.tabs.{$key}")
                    </div>
                @endforeach

                <div class="float-right py-4 pr-3">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
                </div>
            </form>
        </div>

        <div class="sidebar w-full lg:w-1/5 lg:ml-4">
            <div class="rounded-lg overflow-hidden shadow">
                @include('students.components.right-sidebar')
            </div>
        </div>
    </div>
</div>    
@endsection
