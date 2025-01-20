<x-layout>
<div class="px-2 sm:px-0">
    <div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Teaching Load for {{ app('currentSemester')->name }} ({{ app('currentSemester')->academicYear?->name }})</h1>
        <p class="text-sm text-gray-700">A table of all lecturers with their semester teaching load.</p>
    </div>
    <div class="mt-4 sm:mt-0 sm:ml-16 flex gap-2">
        <button 
            type="button" 
            onclick="window.print()" 
            class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            Print
        </button>
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-gray-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 sm:w-auto">Export</button>
    </div>
    </div>
    <div class="mt-2 flex flex-col">
    <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
                <tr>
                <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-center text-sm font-semibold text-gray-900">Lecture</th>
                <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-center text-sm font-semibold text-gray-900">Seminar</th>
                <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-center text-sm font-semibold text-gray-900">Lab</th>
                <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-center text-sm font-semibold text-gray-900">Total</th>
                <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-center text-sm font-semibold text-gray-900">Courses</th>
                <th scope="col" class="relative whitespace-nowrap py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Edit</span>
                </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($personnel as $p)
                  <tr>
                    <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $p->fullname }}</td>
                    <td class="whitespace-nowrap px-2 py-2 text-center text-sm text-gray-500">{{ $p->totalLectureHours }} h/w</td>
                    <td class="whitespace-nowrap px-2 py-2 text-center text-sm text-gray-500">{{ $p->totalSeminarHours }} h/w</td>
                    <td class="whitespace-nowrap px-2 py-2 text-center text-sm text-gray-500">{{ $p->totalLabHours }} h/w</td>
                    <td class="whitespace-nowrap px-2 py-2 text-center text-sm font-medium text-gray-900">{{ $p->totalHours }} h/w</td>
                    <td class="whitespace-nowrap px-2 py-2 text-center text-sm text-gray-500">{{ $p->courses->count() }}</td>
                    <td class="relative whitespace-nowrap py-2 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        <a href="{{ route('personnel.teaching_load.show', $p->id) }}" class="text-indigo-600 hover:text-indigo-900">Details</a>
                    </td>
                  </tr>
                @endforeach
            </tbody>
            </table>
        </div>
        </div>
    </div>
    </div>
</div>     
</x-layout>