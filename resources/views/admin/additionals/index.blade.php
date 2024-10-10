@extends('components.admin_layout')
@section('section')
<!-- This example requires Tailwind CSS v2.0+ -->
<div class="max-w-7xl mx-auto mt-10 px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Additional Exams for {{ $semester->name }} - {{ $prevSemester->name }} </h1>
        <p class="mt-0 text-sm text-gray-700">A table of placeholder stock market data that does not make any sense.</p>
      </div>
      <div class="mt-2 sm:mt-0 sm:ml-16 sm:flex-none">
        <a href="{{ route('additionals.create') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Create new additional</a>
      </div>
    </div>
    @if(session('status'))
      <div class="relative block w-full p-4 mb-4 mt-2 text-base leading-5 text-white bg-green-500 rounded-lg opacity-100 font-semibold">
        {{ session('status')['message'] }}
      </div>
    @endif
    <div class="mt-2 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Nr</th>
                  <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Name</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Student No</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Student Name</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Level</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Points / 100</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Grade Letter</th>
                  <th scope="col" class="relative whitespace-nowrap py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Edit</span>
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($additionals as $additional)
                    <tr>
                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $additional->course->code }}</td>
                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $additional->course->truncated_name }}</td>
                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">{{ $additional->student->number }} {{ $additional->student->id }}</td>
                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $additional->student->full_name }}</td>
                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ ucfirst($additional->student->studyProgram->type) }}</td>
                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">{{ $additional->grade_point }}</td>
                        <td class="whitespace-nowrap px-2 py-2 text-sm font-semibold text-gray-900">{{ $additional->grade_letter }}</td>
                        <td class="relative whitespace-nowrap py-2 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                          <form action="{{ route('additionals.delete', $additional->id) }}" method="POST">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="text-red-500 hover:text-red-600">Delete</button>
                        </form>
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
@endsection