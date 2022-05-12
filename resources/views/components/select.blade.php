@props(['options','value', 'placeholder'])

<select
    {{ $attributes->merge([
       'class' => "bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300",
    ]) }}>

    @if( isset($placeholder) )
        <option selected disabled value>{{ $placeholder }}</option>
    @endif
    @foreach($options as $option)
        <option @if ($value !== null && $value == $option['key']) selected="selected" @endif value="{{ $option['key'] }}">
            {{ $option['label'] }}
        </option>
    @endforeach
</select>
@if($errors->has( $attributes->get('name') ))
    <small class="font-bold text-red-500">
        {{$errors->first( $attributes->get('name') )}}
    </small>
@endif
