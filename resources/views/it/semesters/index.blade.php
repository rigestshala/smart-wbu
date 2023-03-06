<x-layout title="Semesters">
   <!-- This example requires Tailwind CSS v2.0+ -->
<div class="">

    @include('it.semesters.form_header')
  
    {{-- <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Semesters</h1>
        <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add semester</button>
      </div>
    </div> --}}
    <div class="mt-8 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full">
              <thead class="bg-white">
                <tr>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Week Count</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Start Date</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">End Date</th>
                </tr>
              </thead>
              <tbody class="bg-white">
                
                @foreach ($academicYearSemesters as $key => $academicYear)
                    <tr class="border-t border-gray-200">
                      {{-- <div id="day-{{$key+1}}"
                        @click="alert($event.target.parentNode.id)"
                                <p class="uppercase font-Lato">
                                    Day {{$key+1}}
                                </p>
                      </div> --}}
                        <th colspan="5" scope="colgroup" class="bg-gray-200 px-4 py-2 text-left text-sm font-semibold text-gray-900 sm:px-6">{{ $academicYear->name }}</th>
                    </tr>
                    
                    @if ((!$academicYear->semesters->isNotEmpty()))
                      <tr>
                        <td colspan="5">
                          <div class="flex p-4 my-4 mx-2 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-800" role="alert">
                            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            <span class="sr-only">Info</span>
                            <div>
                              <span class="font-medium">Warning alert!</span> This is a new academic year and there are no semesters added to it. Please add a semester for <span class="font-medium">{{ $academicYear->name }}</span> academic year.
                            </div>
                          </div>
                        </td> 
                      </tr>
                    @endif
                    @foreach ($academicYear->semesters as $semester)
                        <tr class="border-t border-gray-300">
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $semester->name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span class="
                                    @if($semester->type === 'normal') bg-green-100 text-green-800 
                                    @elseif ($semester->type === 'summer') bg-yellow-100 text-yellow-800
                                    @elseif ($semester->type === 'other') bg-red-100 text-red-800
                                    @endif 
                                    inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                                    {{ $semester->type }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-gray-500">{{ $semester->week_count }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-base text-gray-500">{{ $semester->start_date }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-base text-gray-500">{{ $semester->end_date }}</td>
                            {{-- <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">{{ $semester->start_date }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">{{ $semester->end_date }}</span>
                            </td> --}}
                        </tr>
                    @endforeach
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
</div>
  
</x-layout>