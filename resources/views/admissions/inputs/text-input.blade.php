@props(['key', 'label', 'value'])
@php
    $attributeName = str_replace('[', '.', $key); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
@endphp
<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1.5 px-2">
    <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">{{ $label }}</div>
    <div class="flex-1 flex flex-col md:flex-row w-3/4">
        <div class="flex-1 mx-2">
            <div class="bg-white">
                <div class="flex">
                    @if ( (new \App\Models\AdmissionApplication)->isFieldRequired($attributeName)) 
                        <span class="text-red-500 font-bold mr-2">*</span>
                    @else
                        <span class="text-red-500 font-bold mr-2">&nbsp;&nbsp;</span>
                    @endif
                    <x-input
                        {{ $attributes->merge([
                            'id' => $key,
                            'name' => $key,
                            'type' => 'text',
                            'placeholder' => ($placeholder ?? $label ?? null),
                            'value' => $value,
                        ]) }}></x-input>
                </div>
            </div>
        </div>
    </div>
</div>
