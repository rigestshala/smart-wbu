<button {{ $attributes->merge([ 'class'=> "inline-flex items-center gap-1 px-3 py-2 border border-transparent shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400"]) }}>
    {{ $slot }}
</button>
