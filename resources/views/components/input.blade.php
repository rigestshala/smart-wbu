@props(['value'])
@php
    $attributeName = str_replace('[', '.', $attributes->get('name')); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
@endphp

<div class="flex flex-col flex-grow">

    <input
        {{ $attributes
            ->filter(fn ($val, $key) => $key !== 'value')
            ->merge([
               'class' => "focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300",
               'value' => old( $attributeName ) ?: ($value ?? null),
            ]) }}>

    @if($errors->has( $attributeName ))
        <small class="font-bold text-xs text-red-500">
            {{$errors->first(  $attributeName  )}}
        </small>
    @endif
</div>
