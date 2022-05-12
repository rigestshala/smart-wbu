<button {{ $attributes->merge(['class' => 'bg-zinc-400 hover:bg-zinc-500 text-white font-bold py-2 px-4 rounded']) }}>
    {{ $slot }}
</button>
