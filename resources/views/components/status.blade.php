@if (session('status'))
@push('fund')
<script defer>
    Swal.fire({
        position: 'top-end',
        icon: {{ Js::from(session('status')['type'] ?? 'success') }},
        title: {{ Js::from(session('status')['message']) }},
        showConfirmButton: false,
        timer: 1500
      })
</script>
    {{-- <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert"
         x-data="{open: true}" x-init="setTimeout( ()=> open = false, 3000)" x-show="open">
        <strong class="font-bold"></strong>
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
