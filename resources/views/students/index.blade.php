<x-layout title="Students">
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">ID</th>
                <th scope="col" class="px-6 py-3">Student Name</th>
                <th scope="col" class="px-6 py-3">Email</th>
                <th scope="col" class="px-6 py-3">Phone</th>
                <th scope="col" class="px-6 py-3">Status</th>
            </tr>
            </thead>
            <tbody x-data="{}">
            @foreach($students as $student)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                    @click="() => window.location = '{{ route('student.show', $student->id) }}'">
                    <td class="px-6 py-1">
                        {{ $student->id }}
                    </td>
                    <td scope="row" class="px-6 py-1 font-medium">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </td>
                    <td class="px-6 py-1">
                        {{ $student->personal_email }}
                    </td>
                    <td class="px-6 py-1">
                        {{ $student->phone }}
                    </td>
                    <td class="px-6 py-1">
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800">Graduated</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="p-5">
            {{ $students->links() }}
        </div>
    </div>
</x-layout>
