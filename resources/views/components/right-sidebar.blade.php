@props([
    'elements' => [],
    'withscroll' => false,
])

<div class="_rounded-lg overflow-hidden _shadow pb-5">
    <div class="mt-4 sm:mt-0">
        @foreach( $elements as $key => $tab )
            @php
                $hasErrors = !empty( array_intersect( $errors->keys(), $tab['fields'] ?? [] ) );
            @endphp
            
            <div class="_border-b _border-gray-200 p-2 rounded-lg cursor-pointer select-none flex justify-between items-center hover:text-red-800"
                :class="{'text-red-800 bg-gradient-to-r from-yellow-100 via-yellow-200 to-yellow-300 font-medium shadow': tab === '{{ $key }}' }"
                @if($withscroll)
                @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'; scrollToElementWithOffset('#{{ $key }}', 250);"
                @else
                @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'"
                @endif
                >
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
