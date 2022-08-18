<x-layout title="Admissions List">
    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">Admission ID</th>
                <th scope="col" class="px-6 py-3">Name - Surname</th>
                <th scope="col" class="px-6 py-3">Accepted Date</th>
                <th scope="col" class="px-6 py-3">Program Type</th>
                <th scope="col" class="px-6 py-3">Program</th>
                <th scope="col" class="px-6 py-3">Registration Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach($admissions as $admission)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                onclick="window.location.href = '{{ route('admissions.show', $admission->id) }}'">
                    <td class="px-6 py-1">{{ $admission->id }}</td>
                    <td class="px-6 py-1">{{ $admission->name }} {{ $admission->surname }}</td>
                    <td class="px-6 py-1"></td>
                    <td class="px-6 py-1">{{ $admission->study_program->type }}</td>
                    <td class="px-6 py-1">{{ $admission->study_program->name }}</td>
                    <td class="px-6 py-1"> <span class="bg-green-100 text-green-800 text-sm font-medium mr-2 px-3 py-0.5 rounded-full dark:bg-green-200 dark:text-green-900">{{ $admission->status  }}</span> </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="p-5">
            {{ $admissions->links() }}
        </div>
    </div>
</x-layout>