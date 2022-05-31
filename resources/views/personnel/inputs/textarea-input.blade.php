<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
    <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">{{ $label }}: <span class="text-red-500">*</span></div>
    <div class="flex-1 flex flex-col md:flex-row">
        <div class="flex-1 mx-2">
            <div class="p-1 bg-white">
                <x-textarea
                    type="{{ $attributes->get('type') ?: 'text'}}"
                    name="{{ $key }}"
                    placeholder="{{ $placeholder ?? $label ?? null }}"
                    id="{{ $key }}"
                    :value="$value ?? null"></x-textarea>
            </div>
        </div>
    </div>
</div>
