@php
    $externalUse = Request::segment(2) == 'curriculums';
    $guestUser = auth()->guest();
@endphp

<x-layout :hideMenu="$externalUse && $guestUser">
<!-- This example requires Tailwind CSS v2.0+ -->
<div class="@if($externalUse && $guestUser) w-2/3 justify-center mx-auto @endif">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-base font-semibold leading-7 text-gray-900 sm:text-2xl sm:truncate mb-2">{{ $courseVersion->code }} - {{ $courseVersion->name }}</h1>
        {{-- <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p> --}}
      </div>
      {{-- <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button>
      </div> --}}
    </div>
    <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">{{ ucfirst(__('course.code')) }}</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ ucfirst(__('course.name')) }}</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ ucfirst(__('course.semester')) }}</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ ucfirst(__('course.lecturer')) }}</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($courses as $course)
                <tr>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                        {{-- <a href="{{ route('course.version.show', ['lang' => app()->getLocale(), 'studyProgram' => $studyProgram,'course' => $course]) }}" class="text-blue-700 font-medium hover:underline">{{ $course->code }}</a>  --}}
                        <p class="text-gray-700 font-medium">{{ $course->code }}</p>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->semester->academicYear->name }} / {{ $course->semester->name }}</td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->lecturer->fullname }}, {{ $course->lecturer->title }}</td>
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
