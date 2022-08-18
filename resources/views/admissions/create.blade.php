<x-layout title="Admission - Student info">
    <div class="flex flex-col lg:flex-row">
        <div
            x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }"
            class="flex flex-col-reverse lg:flex-row w-full gap-5">
    
            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('admissions.store', $application->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @php
                        $admission = new App\Models\Admission
                    @endphp
                    @foreach(['general_info', 'family', 'family_address', 'student_address', 'language_info', 'high_school', 'previous_university', 'scholarship', 'admission_info'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @include("admissions.tabs.{$key}")
                        </div>
                    @endforeach

                    <div class="float-right py-4 pr-3">
                        <x-success-button type="submit">SAVE ALL</x-success-button>
                    </div>
                </form>
            </div>

            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('admissions.components.right-sidebar')
            </div>
        </div>
    </div>

</x-layout>