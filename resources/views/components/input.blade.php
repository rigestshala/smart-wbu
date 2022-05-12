<div class="flex flex-col flex-grow">
    <input
        {{ $attributes->merge([
           'class' => "focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300",
           'value' => old($attributes->get('name')) ?: ($value ?? null),
        ]) }}>

    @if($errors->has($attributes->get('name')))
        <small class="font-bold text-red-500">
            {{$errors->first( $attributes->get('name') )}}
        </small>
    @endif
</div>
