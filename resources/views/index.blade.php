@extends('components.master', ['title' => 'Students'])
@section('content')
<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold text-gray-900">Students Table</h1>
            <a href="{{ route('student.create') }}" type="button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create Student
            </a>
        </div>
    </div>
</header>

<div class="relative overflow-x-auto shadow-md sm:rounded-lg md:m-10">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    ID
                </th>
                <th scope="col" class="px-6 py-3">
                    Name/Father/Surname
                </th>
                <th scope="col" class="px-6 py-3">
                    Gender
                </th>
                <th scope="col" class="px-6 py-3">
                    Birthdate
                </th>
                <th scope="col" class="px-6 py-3">
                    Birthplace
                </th>
                <th scope="col" class="px-6 py-3">
                    Email
                </th>
                <th scope="col" class="px-6 py-3">
                    Phone
                </th>
                <th scope="col" class="px-6 py-3">
                    <span class="sr-only">Action</span>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr class="border-b dark:bg-gray-800 dark:border-gray-700 odd:bg-white even:bg-gray-50 odd:dark:bg-gray-800 even:dark:bg-gray-700">
                    <td class="px-6 py-4">
                        {{ $student->id }}
                     </td>
                    <td scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                       {{ $student->name }} {{ $student->father_name }} {{ $student->surname }}
                    </td>
                    <td class="px-6 py-4">
                       {{ $student->gender }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $student->birthdate }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $student->birth_place }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $student->email }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $student->phone }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex">
                            <a href="{{ route('student.details', $student->id) }}" type="button" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                                Details
                            </a>
                            <a href="#" type="button" class="ml-2 bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                                Delete
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-5">
        {{ $students->links() }}
    </div>
</div>
@endsection
