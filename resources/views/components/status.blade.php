@if (session('status'))
@push('bottom')
    <script defer>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: {{ Js::from(session('status')['type'] ?? 'success') }},
            title: {{ session('status')['title'] ? Js::from(session('status')['title']) : '' }},
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#e6ffe6',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
    </script>
    {{-- <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert"
        x-data="{open: true}" x-cloak x-init="setTimeout( ()=> open = false, 500)" x-show="open">
        <strong class="font-bold">{{ session('status') }}</strong>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" @click="() => open = false">
            @svg('icons/cross', 'h-6 w-6 text-green-500')
        </span>
    </div> --}}
@endpush
@elseif($errors)
    {{-- <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert"
         x-data="{open: true}" x-init="setTimeout( ()=> open = false, 3000)" x-show="open">
        <strong class="font-bold">{{ $errors }}</strong>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" @click="() => open = false">
            @svg('icons/cross', 'h-6 w-6 text-red-500')
        </span>
    </div> --}}
@endif

