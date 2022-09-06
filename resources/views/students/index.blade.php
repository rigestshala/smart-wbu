<x-layout title="Students">
    <div class="bg-blue-100 border border-blue-200 text-blue-700 px-4 py-3 mb-3 rounded-lg">
        <div class="grid grid-cols-7 space-x-4">
            <div class="flex items-center space-x-2">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400">Cycle</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-300 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="US">Bachelor</option>
                    <option value="CA">Master</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400">Status</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="US">Normal</option>
                    <option value="CA">Terminated</option>
                    <option value="US">Exchange</option>
                    <option value="CA">Graduated</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400 shrink-0">Reg. Year</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="US">2022</option>
                    <option value="US">2021</option>
                    <option value="CA">2020</option>
                    <option value="US">2019</option>
                    <option value="CA">2018</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400">Class</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="0">0</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400">Program</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="US">United StatesUnited StatesUnited StatesUnited States</option>
                    <option value="CA">Canada</option>
                </select>
            </div>
            <div class="col-span-2">
                <div class="flex items-center space-x-2 w-4/6 float-right">
                    <label for="search" class="block text-sm font-medium text-gray-900 dark:text-gray-300">Search</label>
                    <input type="text" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                </div>
            </div>
        </div>
    </div>
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">Student No</th>
                <th scope="col" class="px-6 py-3">Student Name</th>
                <th scope="col" class="px-6 py-3">Program</th>
                <th scope="col" class="px-6 py-3">Reg. Date</th>
                <th scope="col" class="px-6 py-3">Status</th>
            </tr>
            </thead>
            <tbody x-data="{}">
            @foreach($students as $student)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                    @click="() => window.location = '{{ route('student.show', $student->id) }}'">
                    <td class="px-6 py-1">
                        {{ $student->number }}
                    </td>
                    <td scope="row" class="px-6 py-1 font-medium">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </td>
                    <td class="px-6 py-1">
                        {{ $student->studyProgram->name }}
                    </td>
                    <td class="px-6 py-1">
                        {{ $student->reg_date->year }}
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
