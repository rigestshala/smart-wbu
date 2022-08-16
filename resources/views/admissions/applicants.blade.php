<x-layout title="Applicants List">
    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">App.ID</th>
                <th scope="col" class="px-6 py-3">Name - Surname</th>
                <th scope="col" class="px-6 py-3">App. Date</th>
                <th scope="col" class="px-6 py-3">City - Country</th>
                <th scope="col" class="px-6 py-3">Average</th>
                <th scope="col" class="px-6 py-3">Program</th>
                <th scope="col" class="px-6 py-3">Status</th>
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($applicants as $applicant)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                onclick="window.location.href = '{{ route('applicant.show', $applicant->id) }}'">
                    <td class="px-6 py-1">{{ $applicant->id }}</td>
                    <td class="px-6 py-1">{{ $applicant->name }} {{ $applicant->surname }}</td>
                    <td class="px-6 py-1">{{ $applicant->created_at }}</td>
                    <td class="px-6 py-1">{{ $applicant->city }}</td>
                    <td class="px-6 py-1">{{ $applicant->average }}</td>
                    <td class="px-6 py-1">Program Type</td>
                    <td class="px-6 py-1"><span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800">Waiting</span></td>
                    <td class="px-6 py-1">@svg('icons/trash', 'h-5 w-5 text-red-500')</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="p-5">
            {{ $applicants->links() }}
        </div>
    </div>
</x-layout>