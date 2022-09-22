@props(['options', 'placeholder', 'value' => null])

@php
    $attributeName = str_replace('[', '.', $attributes->get('name')); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
    $class = ($errors->has( $attributeName )) 
    ? "focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-red-500 bg-cyan-50" 
    : "focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300 bg-cyan-50"
@endphp
<div class="flex">
    <select
        {{ $attributes->merge([
        'class' => $class,
        ]) }}>

        @if( isset($placeholder) )
            <option selected disabled value>{{ $placeholder }}</option>
        @endif

        @php
            $value = old($attributeName) !== null ? old($attributeName) : $value
        @endphp

        @if($attributes->has('x-model'))
            @foreach($options as $option)
                <option value="{{ $option['key'] }}">
                    {{ $option['label'] }}
                </option>
            @endforeach
        @else
            @foreach($options as $option)
                <option @if ($value !== null && $value == $option['key']) selected="selected"
                        @endif value="{{ $option['key'] }}">
                    {{ $option['label'] }}
                </option>
            @endforeach
        @endif
    </select>
</div>

@if($errors->has( $attributeName ))
    <small class="font-bold text-xs text-red-500">
        {{$errors->first(  $attributeName  )}}
    </small>
@endif
