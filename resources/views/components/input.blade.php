@props(['value'])
@php
    $attributeName = str_replace('[', '.', $attributes->get('name')); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
    $class = ($errors->has( $attributeName )) 
    ? "focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-red-500 bg-gradient-to-t from-cyan-50 to-blue-50" 
    : "focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300 bg-gradient-to-t from-cyan-50 to-blue-50";
@endphp

<div class="flex flex-col flex-grow">
    <input
        {{ $attributes
            ->filter(fn ($val, $key) => $key !== 'value')
            ->merge([
            'class' => $class,
            'value' => old( $attributeName ) ?: ($value ?? null),
            ]) 
        }}>
    @if($errors->has( $attributeName ))
        <small class="font-bold text-xs text-red-500">
            {{$errors->first(  $attributeName  )}}
        </small>
    @endif
</div>
