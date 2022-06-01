<button {{ $attributes->merge(['class' => 'bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 px-4 rounded']) }}>
    {{ $slot }}
</button>
