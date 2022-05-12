<button {{ $attributes->merge(['class' => 'bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded']) }}>
    {{ $slot }}
</button>
