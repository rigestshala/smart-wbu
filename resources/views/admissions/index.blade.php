<x-layout title="Admissions">
    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">Name</th>
                <th scope="col" class="px-6 py-3">Surname</th>
                <th scope="col" class="px-6 py-3">City</th>
                <th scope="col" class="px-6 py-3">School</th>
                <th scope="col" class="px-6 py-3">Average</th>
                <th scope="col" class="px-6 py-3">Phone</th>
                <th scope="col" class="px-6 py-3">Email</th>
                <th scope="col" class="px-6 py-3">Visit</th>
            </tr>
            </thead>
            <tbody>
            @foreach($admissions as $admission)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                @click="() => window.location = '{{ route('admission.show', $admission->id) }}'">
                    <td class="px-6 py-1">{{ $admission->name }}</td>
                    <td class="px-6 py-1">{{ $admission->surname }}</td>
                    <td class="px-6 py-1">{{ $admission->city }}</td>
                    <td class="px-6 py-1">{{ $admission->school }}</td>
                    <td class="px-6 py-1">{{ $admission->average }}</td>
                    <td class="px-6 py-1">{{ $admission->phone }}</td>
                    <td class="px-6 py-1">{{ $admission->email }}</td>
                    <td class="px-6 py-1">{{ $admission->visit }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="p-5">
            {{ $admissions->links() }}
        </div>
    </div>
</x-layout>