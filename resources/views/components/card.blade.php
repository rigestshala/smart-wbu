@props(['title'])

<div class="rounded-lg overflow-hidden shadow bg-white border">
    <div class="pb-10">
        @if (isset($title))   
            {{-- <div class="border-b">
                <h4 class="text-base font-semibold leading-6 text-gray-900 px-4 py-2 mb-1">{{ $title }}</h4>
            </div> --}}
            <div class="bg-white px-4 py-4 border-b border-gray-200 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $title }}</h3>
            </div>
        @endif
        <div class="px-4 sm:px-6">
            {{ $slot }}   
        </div>
    </div>
</div>

