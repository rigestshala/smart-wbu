@props(['placeholder', 'label', 'key', 'options', 'value'])
@php
    $attributeName = str_replace('[', '.', $key); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
@endphp
<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1.5 pl-1.5 pr-1">
    <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">{{ $label }}</div>
    <div class="flex-1 flex flex-col md:flex-row w-3/4 mr-3 ml-2">
            @if ( (new \App\Models\AdmissionApplication)->isFieldRequired($attributeName)) 
                  <span class="text-red-500 font-bold mr-2">*</span>
            @else
                <span class="text-red-500 font-bold mr-2">&nbsp;&nbsp;</span>
            @endif
            <div class="w-full">
                <x-select
                        :id="$key"
                        :name="$key"
                        :placeholder="$placeholder ?? $label ?? null"
                        :options="$options ?? []"
                        :value="$value ?? null"></x-select>
            </div>
    </div>
</div>
