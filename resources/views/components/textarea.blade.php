@php
    $attributeName = str_replace('[', '.', $attributes->get('name')); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
@endphp

<div class="flex flex-col flex-grow">
    <textarea rows="4" cols="50"
        {{ $attributes->merge([
           'class' => "focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md text-sm border-gray-300",
           'rows' => "3",
           'cols' => "50",
        ]) }}>{{ old( $attributeName ) ?: ($value ?? null) }} </textarea>

    @if($errors->has( $attributeName ))
        <small class="font-bold text-xs text-red-500">
            {{$errors->first(  $attributeName  )}}
        </small>
    @endif
</div>
