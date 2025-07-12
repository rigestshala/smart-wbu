<div class="flex flex-col">
  <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
      <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
        <table class="min-w-full divide-y divide-gray-300">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-3 text-left text-sm font-semibold text-gray-900">
                <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Total: {{ $students->total() }}</span>
              </th>
              <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
              <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
              <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
              <th scope="col" class="px-3 text-left text-sm font-semibold text-gray-900">
                <div @click="sortWays()" class="flex items-baseline rounded hover:cursor-pointer">
                  <span>R.Year</span>  
                  <span class="bg-gray-200 rounded ml-1">
                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': sort.reg_year === 'asc', 'rotate-0': sort.reg_year === 'desc'}" class="inline w-5 h-5 transition-transform rounded duration-200 transform"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                  </span>
                </div>
              </th>
              <th>
                {{-- <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">results: {{ $students->total() }}</span> --}}
                {{-- <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">results: {{ $students->total() }}</span> --}}
              </th>
            </tr>
          </thead>
          <div id="students">
          <tbody class="divide-y divide-gray-200 bg-white">
            @foreach($students as $student)
                <tr>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                      <a href="{{ route('finance.student.show', $student) }}" class="text-blue-600 hover:underline">{{ $student->number }}</a> 
                    </td>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                      <div class="flex items-center">
                        <div class="h-10 w-10 flex-shrink-0">
                          @if ($student->photo)
                            <img class="rounded user-image hover:cursor-pointer" src="{{ asset('storage/photos/students/mid/' . $student->photo) }}" alt="photo">
                          @else
                            @svg('icons/avatar', 'h-12 w-10 rounded text-gray-50 bg-blue-200')
                          @endif
                        </div>
                        <div class="ml-4">
                            <div class="font-medium text-gray-900">
                              {{ $student->first_name }} {{ $student->last_name }}
                              @if ($student->created_at < \Carbon\Carbon::now() && $student->created_at > \Carbon\Carbon::now()->subDays(2))
                                <span class="bg-green-100 text-green-800 text-xs font-medium ml-2 px-2 py-0.5 rounded border border-green-400">New</span>
                              @endif
                            </div>
                            <div class="text-gray-500">{{ $student->email }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        <div class="text-gray-900">
                          {{ Str::limit($student->studyProgram->name, 45, '...') }}
                        </div>
                        <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        <span class="
                            @if($student->status === 'ongoing') bg-green-100 text-green-800 
                            @elseif ($student->status === 'graduated') bg-yellow-100 text-yellow-800
                            @elseif ($student->status === 'terminated') bg-red-100 text-red-800
                            @elseif ($student->status === 'exchange') bg-blue-100 text-blue-800
                            @endif 
                            inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                            {{ $student->status }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->reg_date->year }}</td>
                    @can('finance')
                    <td class="relative whitespace-nowrap py-4 text-right text-sm font-medium">
                      <div class="flex items-center justify-end">
                        @if ($student->status === 'ongoing' )
                          <label x-data="{ checked: {{ Js::from($student->currentSemesterPayment?->payment_status) }} }" class="relative inline-flex items-center mr-5 cursor-pointer">
                            <input type="checkbox" x-model="checked" @change="changeFinanceStatus($event, {{ $student->id }})" :data-student-id="{{ $student->id }}" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer _dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 _dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all _dark:border-gray-600 peer-checked:bg-green-600"></div>
                          </label>
                        @endif
                        {{-- <a href="{{ route('finance.student.show', $student) }}" class="text-indigo-600 hover:text-indigo-900">Details</a> --}}
                      </div>
                    </td>
                    @endcan
                </tr>
            @endforeach
          </tbody>
        </table>
        @if ($students->total() == 0)
         <div class="flex px-4 py-10 text-sm text-yellow-700 bg-yellow-100 rounded-lg _dark:bg-yellow-200 _dark:text-yellow-800" role="alert">
          <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
          <span class="sr-only">Info</span>
          <div>
            <span class="font-medium">Warning alert!</span> No students found with this combination of query. Change a few things up and try again.
          </div>
        </div>
        @endif
        @if($students->total() > 20)
        <div class="p-5">
            {{ $students->links() }}
        </div>
        @endif
      </div>
    </div>
  </div>
</div>