@props(['title'])

<div class="rounded-lg overflow-hidden shadow bg-white border">
    <div class="mt-2 pb-10">
        @if (isset($title))   
            <div class="table-title border-b">
                <h4 class="font-bold px-4 py-3 mb-1 text-gray-600 text-base">{{ $title }}</h4>
            </div>
        @endif
        {{ $slot }}
    </div>
</div>

