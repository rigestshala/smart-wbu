<x-layout title="Students">
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">No.</th>
                <th scope="col" class="px-6 py-3">Photo</th>
                <th scope="col" class="px-6 py-3">Student No</th>
                <th scope="col" class="px-6 py-3">Student Name</th>
                <th scope="col" class="px-6 py-3">Attendance</th>
                <th scope="col" class="px-6 py-3">E-mail</th>
                <th scope="col" class="px-6 py-3">Reg. Date</th>
                <th scope="col" class="px-6 py-3">Program</th>
            </tr>
            </thead>
            <tbody x-data="{}">
            @foreach($course->students as $key => $courseStudent)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-500 hover:text-gray-100 transition-colors cursor-pointer"
                    @click="() => window.location = '{{ route('course.student.show', $courseStudent->student->id) }}'">
                    <td class="px-6 py-2">
                        {{ $key+1 }}
                    </td>
                    <td class="px-6 py-2">
                        {{ $courseStudent->student->photo }}
                    </td>
                    <td class="px-6 py-2">
                        {{ $courseStudent->student->number }}
                    </td>
                    <td class="px-6 py-2">
                        {{ $courseStudent->student->first_name }} {{ $courseStudent->student->last_name }}
                    </td>
                    <td class="px-6 py-2">
                        0.00%
                    </td>
                    <td class="px-6 py-2">
                        {{ $courseStudent->student->email }}
                    </td>
                    <td scope="row" class="px-6 py-2 font-medium">
                        {{ $courseStudent->student->reg_date->format('Y') }}
                    </td>
                    <td class="px-6 py-2">
                        {{ $courseStudent->student->studyProgram->name }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{-- <div class="p-5">
            {{ $students->links() }}
        </div> --}}
    </div>
</x-layout>