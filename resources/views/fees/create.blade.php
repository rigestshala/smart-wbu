<x-layout :title="$academic_year->name">
    <div class="w-full rounded-lg overflow-hidden shadow bg-white border">
        <div class="mt-2 pb-10">
            <form action="{{ route('fees.store', $academic_year->id) }}" method="POST">
                @csrf
                @foreach ($fees as $fee)
                    <div class="flex justify-between items-center px-4 py-1 border-b border-gray-150">
                        <label>{{ $fee->name }}</label>
                        <div>
                            {{-- <input type="number" name="fee" class="rounded py-0.5" value="{{ $fee->fee }}"> <span>€</span> --}}
                            <input type="text" name="fee" value="{{ $fee->fee }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded focus:ring-indigo-500 focus:border-indigo-500 p-0.5 w-2/3" placeholder="enter fee" required> <span>€</span>
                        </div>
                    </div>
                @endforeach
                <x-success-button>Save all</x-success-button>
            </form>
        </div>
    </div>
</x-layout>