<button {{ $attributes->merge(['class' => 'bg-red-700 hover:bg-red-800 text-white text-sm font-bold py-2 px-4 rounded-lg']) }}>
    {{ $slot }}
</button>