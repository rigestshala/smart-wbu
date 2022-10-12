<x-layout title="Students">
    {{-- <div class="bg-blue-100 border border-blue-200 text-blue-700 px-4 py-3 mb-3 rounded-lg">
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
    --}}
<div class="">
    {{-- <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Users</h1>
        <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button>
      </div>
    </div> --}}
    <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student No.</th>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reg. Year</th>
                  <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Edit</span>
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                @foreach($students as $student)
                    <tr>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->number }}</td>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                            <div class="flex items-center">
                            <div class="h-10 w-10 flex-shrink-0">
                                <img class="rounded" src="https://bis.beder.edu.al/content/photos/students/thumb/{{ $student->photo }}" alt="">
                            </div>
                            <div class="ml-4">
                                <div class="font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</div>
                                <div class="text-gray-500">{{ $student->email }}</div>
                            </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <div class="text-gray-900">{{ $student->studyProgram->name }}</div>
                            <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">On going</span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->reg_date->year }}</td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <a href="{{ route('student.show', $student->id) }}" class="text-indigo-600 hover:text-indigo-900">Details</a>
                        </td>
                    </tr>
                @endforeach
              </tbody>
            </table>
            <div class="p-5">
                {{ $students->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
  
</x-layout>
