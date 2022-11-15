<button {{ $attributes->merge(['class' => 'bg-blue-500 hover:bg-blue-600 duration-300 text-sm text-white font-bold py-2 px-4 rounded-lg']) }}>
    {{ $slot }}
</button>
