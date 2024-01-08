@props(['title'])

<div class="rounded-lg overflow-hidden shadow bg-white border">
    <div class="mt-2 pb-10">
        @if (isset($title))   
            <div class="border-b">
                <h4 class="text-base font-semibold leading-6 text-gray-900 px-4 py-2 mb-1">{{ $title }}</h4>
            </div>
        @endif
        {{ $slot }}
    </div>
</div>

