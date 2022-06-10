@props([
    'elements' => [],
])

<div class="_rounded-lg overflow-hidden _shadow">
    <div class="">
            @foreach( $elements as $key => $item )
                @php
                    $hasErrors = !empty( array_intersect( $errors->keys(), $item['fields'] ?? [] ) );
                @endphp
                <div class="_border-b _border-gray-200 p-2 rounded-lg cursor-pointer select-none flex items-center
                {{  $hasErrors ? 'bg-red-700' : ''}}"
                    :class="{ '{{ $hasErrors ? 'bg-red-600 text-gray-50' : 'bg-zinc-50 text-red-800' }}': tab === '{{ $key }}' }"
                    @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'">

                    @php $name = 'icons/' . $item['icon']; @endphp
                    @svg($name, 'h-6 w-6')
                    <div class="pl-3">{{ $item['label'] }}</div>

                </div>
            @endforeach
    </div>
</div>
