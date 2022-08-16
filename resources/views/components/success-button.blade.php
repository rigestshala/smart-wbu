<button {{ $attributes->merge(['class' => 'bg-lime-500 hover:bg-lime-600 duration-300 text-white font-bold py-2 px-4 rounded-lg']) }}>
    {{ $slot }}
</button>
