<x-layout title="Admissions">
    <div class="bg-blue-100 border border-blue-200 text-blue-700 px-4 py-3 mb-3 rounded-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 xl:grid-cols-7 lg:space-x-2 xl:space-x-4">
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
                    <option value="US">Admitted</option>
                    <option value="CA">Registered</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400 shrink-0 mt-2 xl:mt-0">Acd. Year</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="US">2022</option>
                    <option value="US">2021</option>
                    <option value="CA">2020</option>
                    <option value="US">2019</option>
                    <option value="CA">2018</option>
                </select>
            </div>
            <div class="xl:col-span-2 flex items-center space-x-2 mt-2 xl:mt-0">
                <label for="countries" class="block text-sm font-medium text-gray-900 dark:text-gray-400">Program</label>
                <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                    <option selected>All</option>
                    <option value="US">United StatesUnited StatesUnited StatesUnited States</option>
                    <option value="CA">Canada</option>
                </select>
            </div>
            <div class="col-span-2">
                <div class="flex items-center space-x-2 xl:w-4/6 xl:float-right mt-2 xl:mt-0">
                    <label for="search" class="block text-sm font-medium text-gray-900 dark:text-gray-300">Search</label>
                    <input type="text" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-300 focus:border-indigo-500 block w-full p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500">
                </div>
            </div>
        </div>
    </div>
    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">Admission ID</th>
                <th scope="col" class="px-6 py-3">Name - Surname</th>
                <th scope="col" class="px-6 py-3">Accepted Date</th>
                <th scope="col" class="px-6 py-3">Program Type</th>
                <th scope="col" class="px-6 py-3">Program</th>
                @if (in_array('bis_admission', Auth::user()->roles))
                    <th scope="col" class="px-6 py-3">Registration Status</th>
                @elseif (in_array('bis_student_affairs', Auth::user()->roles))
                    <th scope="col" class="px-6 py-3">Registration Status</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @foreach($admissions as $admission)
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer">
                    <td class="px-6 py-1">{{ $admission->id }}</td>
                    <td class="px-6 py-1">{{ $admission->first_name }} {{ $admission->last_name }}</td>
                    <td class="px-6 py-1">{{ $admission->created_at->format('d.m.Y') }}</td>
                    <td class="px-6 py-1">{{ ucwords($admission->study_program->type) }}</td>
                    <td class="px-6 py-1">{{ $admission->study_program->name_en }}</td>
                    @if (in_array('bis_admission', Auth::user()->roles))
                        <td class="px-6 py-1"> <span class="@if ($admission->status == 'registered') bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif text-sm font-medium mr-2 px-3 py-0.5 rounded-full">{{ $admission->status == 'waiting' ? 'Admitted' : ucwords($admission->status) }}</span> </td>
                    @elseif (in_array('bis_student_affairs', Auth::user()->roles))
                        <td class="px-6 py-1"> 
                            <div class="flex items-center">
                                <span class="@if ($admission->status == 'waiting') bg-blue-100 text-blue-800 @else bg-green-100 text-green-800 @endif text-sm font-medium mr-2 px-3 py-0.5 rounded-full">{{ ucwords($admission->status)  }} </span> 
                                @if ($admission->status == 'waiting') 
                                    <button class="bg-lime-500 hover:bg-lime-600 px-2 py-0.5 rounded text-gray-50 font-semibold" onclick="window.location.href = '{{ route('student.register', $admission->id) }}'">Register</button> 
                                @endif
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="p-5">
            {{ $admissions->links() }}
        </div>
    </div>
</x-layout>