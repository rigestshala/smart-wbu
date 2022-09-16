@props(['options', 'placeholder', 'value' => null])

@php
    $attributeName = str_replace('[', '.', $attributes->get('name')); // Replace [ with .
    $attributeName = str_replace(']', '', $attributeName); // Remove ]
@endphp

<select
    {{ $attributes->merge([
       'class' => "bg-gray-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 rounded-md text-sm border-gray-300",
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

@if($errors->has( $attributeName ))
    <small class="font-bold text-xs text-red-500">
        {{$errors->first(  $attributeName  )}}
    </small>
@endif
