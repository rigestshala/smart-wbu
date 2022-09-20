@props(['key', 'label', 'value'])
@php
    $requestt = new \App\Models\AdmissionApplication;
    // dd($requestt->isFieldRequired($key));
@endphp
<div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
    <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">{{ $label }} @if ($requestt->isFieldRequired($key)) <span class="text-red-500 float-right">*</span> @endif</div>
    <div class="flex-1 flex flex-col md:flex-row w-3/4">
        <div class="flex-1 mx-2">
            <div class="p-1 bg-white">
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
