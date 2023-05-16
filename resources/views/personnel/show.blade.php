<x-layout>
<form action="{{ route('personnel.update', $personnel->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-lg font-semibold leading-6 text-gray-900">{{ $personnel->fullname }}</h1>
          <p class="my-1 text-sm text-gray-700">Here you can update personnel info. Make sure you click <strong>save</strong> save button after making changes.</p>
        </div>
        <div class="mt-4 mb-4 sm:mb-0 sm:ml-16 sm:mt-0 sm:flex-none">
            <x-primary-button type="submit">Save changes</x-primary-button>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general' }" x-cloak
             class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                @foreach(['general', 'education', 'training', 'language', 'appointments', 'publications', 'contact', 'documents', 'photo'] as $key)
                    <div class="mx-auto" x-show="tab == '{{ $key }}'">
                        @include("personnel.tabs.{$key}")
                    </div>
                @endforeach
            </div>
            <div class="sidebar w-full lg:w-1/5 sm:mb-4">
                @include('personnel.components.right-sidebar')
            </div>
        </div>
    </div>
</form>
</x-layout>
