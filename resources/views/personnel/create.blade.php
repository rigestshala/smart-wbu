<x-layout title="Add Personnel">
    <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general' }"
             class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('personnel.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @php
                        $personnel = new App\Models\Personnel
                    @endphp
                    @foreach(['general', 'education', 'training', 'language', 'appointments', 'publications', 'contact', 'documents', 'photo'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @include("personnel.tabs.{$key}")
                        </div>
                    @endforeach
                    <div class="float-right py-4 pr-3">
                        <x-primary-button type="submit">Create Profile</x-primary-button>
                    </div>
                </form>
            </div>
            <div class="sidebar w-full lg:w-1/5 mb-4">
                @include('personnel.components.right-sidebar')
            </div>
        </div>
    </div>
</x-layout>
