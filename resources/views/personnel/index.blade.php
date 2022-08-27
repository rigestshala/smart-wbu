<x-layout title="Personnel Management">
    {{-- <x-slot:action>
        <x-primary-button x-data="{}"
                          class="flex gap-2"
                          @click="window.location = '{{ route('personnel.create') }}'">
            @svg('icons/user-plus', 'h-6 w-6') Add Personnel
        </x-primary-button>
    </x-slot:action> --}}
    <div class="flex justify-end mb-4">
        <x-primary-button x-data="{}"
                          class="flex gap-2"
                          @click="window.location = '{{ route('personnel.create') }}'">
            @svg('icons/user-plus', 'h-6 w-6') Add Personnel
        </x-primary-button>
    </div>
    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">Title</th>
                <th scope="col" class="px-6 py-3">Name</th>
                <th scope="col" class="px-6 py-3">E-mail</th>
                <th scope="col" class="px-6 py-3">Employment Type</th>
                <th scope="col" class="px-6 py-3">Gender</th>
                <th scope="col" class="px-6 py-3">Internal Phone</th>
                <th scope="col" class="px-6 py-3">Office No</th>
            </tr>
            </thead>
            <tbody>
            @foreach($personnel as $p)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                    onclick="window.location.href = '{{ route('personnel.show', $p->id) }}'">
                    <td class="px-6 py-1">{{ $p->title }}</td>
                    <td class="px-6 py-1">{{ $p->first_name }} {{ $p->last_name }}</td>
                    <td class="px-6 py-1">{{ $p->email }}</td>
                    <td class="px-6 py-1">{{ $p->employment_type ? 'Full Time' : 'Part Time'}}</td>
                    <td class="px-6 py-1">{{ $p->gender ? 'Female' : 'Male' }}</td>
                    <td class="px-6 py-1">{{ $p->internal_phone }}</td>
                    <td class="px-6 py-1">{{ $p->office_number }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="p-5">
            {{ $personnel->links() }}
        </div>
    </div>
</x-layout>
