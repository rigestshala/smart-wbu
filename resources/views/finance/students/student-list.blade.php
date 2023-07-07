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
              <th scope="col" class="px-3 text-left text-sm font-semibold text-gray-900">
                <div @click="sortWays()" class="flex items-baseline rounded hover:cursor-pointer">
                  <span>R.Year</span>  
                  <span class="bg-gray-200 rounded ml-1">
                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': sort.reg_year === 'asc', 'rotate-0': sort.reg_year === 'desc'}" class="inline w-5 h-5 transition-transform rounded duration-200 transform"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                  </span>
                </div>
              </th>
              <th scope="col" class="relative pl-3 pr-4 sm:pr-6">
                  <label x-show="filters.status === 'ongoing'" class="relative inline-flex items-center mt-2 ml-2 cursor-pointer">
                      <input type="checkbox" x-model="selectAll" @click="toggleAllStudents" class="sr-only peer">
                      <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-orange-300 dark:peer-focus:ring-orange-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500"></div>
                  </label>
              </th>
            </tr>
          </thead>
          <div id="students">
          <tbody class="divide-y divide-gray-200 bg-white">
            @foreach($students as $student)
                <tr>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                      <button @click="openRightSidebar=true; 
                              selectedStudent = {{ Js::from($student->load('nationality')) }}; 
                              selectedStudentNationality = {{ Js::from($student->nationality) }}; 
                              selectedStudentAdvisor = {{ Js::from($student->advisor?->personnel) }};
                              selectedStudentAccountStatus = {{ Js::from($student->user?->active) }};"
                              class="text-blue-700 hover:underline">
                              {{ $student->number }}
                      </button> 
                    </td>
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
                      <td class="relative whitespace-nowrap py-4 pl-4 pr-4 text-right text-sm font-medium sm:pr-6">
                        @if ($student->status === 'ongoing' )
                          <label x-data="{ checked: {{ Js::from($student->financeStatus?->status) }} }" class="relative inline-flex items-center mr-5 cursor-pointer">
                            <input type="checkbox" x-model="checked" @change="changeFinanceStatus($event, {{ $student->id }})" :data-student-id="{{ $student->id }}" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                          </label>
                        @else
                          <button @click="openRightSidebar=true; 
                                  selectedStudent = {{ Js::from($student->load('nationality')) }}; 
                                  selectedStudentNationality = {{ Js::from($student->nationality) }}; 
                                  selectedStudentAdvisor = {{ Js::from($student->advisor->personnel) }};"
                                  class="text-indigo-600 hover:text-indigo-900">
                                  Details
                          </button>
                        @endif
                      </td>
                    </tr>
            @endforeach
          </tbody>
        </table>
        @if ($students->total() == 0)
         <div class="flex px-4 py-10 text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-yellow-200 dark:text-yellow-800" role="alert">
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