@props([
    'elements' => []
])
<div class="rounded-lg overflow-hidden shadow">
    <div class="">
            @foreach( $elements as $key => $item )
                <div class="border-b border-gray-200 p-2 rounded-lg cursor-pointer flex items-center"
                    :class="{ 'bg-white text-orange-500': tab === '{{ $key }}' }"
                    @click.prevent="tab = '{{ $key }}'; window.location.hash = '{{ $key }}'">

                    @php $name = 'icons/' . $item['icon']; @endphp
                    @svg($name, 'h-6 w-6')
                    <div class="pl-3">{{ $item['label'] }}</div>
                
                </div>
            @endforeach
    </div>
</div>