<x-layout :title="$academic_year->name">
    @if (!isset($students[$academic_year->id]))
        <div class="flex justify-end mb-3">
            <a href="{{ route('fees.edit', $academic_year->id) }}" type="button" class="bg-blue-500 hover:bg-blue-600 duration-300 text-white font-bold py-2 px-4 rounded-lg">Update fees</a>
        </div>
    @endif
    <div class="w-full rounded-lg overflow-hidden shadow bg-white border">
        <div class="mt-2 pb-10">
            @foreach ($fees as $fee)
                <ul class="flex justify-between items-center px-4 py-1 border-b border-gray-150">
                    <li class="text-gray-700 font-semibold">{{ $fee->studyProgram->name }}</li>
                    <li><span class="border-b border-gray-500 bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded dark:bg-yellow-200 dark:text-yellow-900">{{ $fee->fee }} €</span></li>
                </ul>
            @endforeach
        </div>
    </div>
</x-layout>