<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
    <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">{{ $label }}</div>
    <div class="flex-1 flex flex-col md:flex-row w-3/4">
        <div class="flex-1 ml-1 mr-2">
            <div class="p-1 bg-white flex">
                @if ( (new \App\Models\AdmissionApplication)->isFieldRequired($key)) 
                    <span class="text-red-500 font-bold mr-2">*</span>
                @else
                    <span class="text-red-500 font-bold mr-2">&nbsp;&nbsp;</span>
                @endif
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
