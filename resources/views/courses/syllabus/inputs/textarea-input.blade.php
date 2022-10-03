<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
    <div class="w-1/5 text-sm font-semibold mx-2 mt-3 text-gray-500">{{ $label }}</div>
    <div class="flex-1 flex flex-col md:flex-row w-4/5">
        <div class="flex-1 mx-2">
            <div class="p-1 bg-white flex">
                <template x-if="tab != 'additional_notes'">
                    <span class="text-red-500 font-bold pr-3">*</span>
                </template>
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
