@props([
    'elements' => [],
])

<div class="_rounded-lg overflow-hidden _shadow">
    <div class="">
            @foreach( $elements as $key => $tab )
                @php
                    $hasErrors = !empty( array_intersect( $errors->keys(), $tab['fields'] ?? [] ) );
                    // if($tab['label'] == 'Language Info'){
                    //     dd($errors->keys());
                    // }
                @endphp
                
                <div class="_border-b _border-gray-200 p-2 rounded-lg cursor-pointer select-none flex justify-between items-center"
                    :class="{'bg-zinc-50 text-red-800': tab === '{{ $key }}' }"
                    @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'">
                <div class="flex items-center">
                    @php $name = 'icons/' . $tab['icon']; @endphp
                    @svg($name, 'h-5 w-5')
                    <div class="pl-3">{{ $tab['label'] }}</div>
                </div>
                <div>
                    @if($hasErrors)
                        @svg('icons/error-circle', 'h-5 w-5 text-red-500')
                    @else
                        <template x-if="typeof errors !== 'undefined' && errors.{{ \Str::replace('-', '_', $key) }}">
                            @svg('icons/error-circle', 'h-5 w-5 text-red-500')
                        </template>
                    @endif
                </div>
                </div>
            @endforeach
    </div>
</div>
