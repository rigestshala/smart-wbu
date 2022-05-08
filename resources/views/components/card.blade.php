@props(['title'])

<div class="rounded-lg overflow-hidden shadow bg-white border">
    <div class="mt-2 pb-10">
        <div class="table-title border-b">
            <h4 class="font-bold px-4 py-3 mb-1 text-gray-800 text-xl">{{ $title }}</h4>
        </div>
        {{ $slot }}
    </div>
</div>
