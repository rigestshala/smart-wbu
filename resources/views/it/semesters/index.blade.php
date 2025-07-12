<x-layout title="Semesters">

    @include('it.semesters.form_header')

<div x-data="{ academicYears: {{ Js::from($academicYearSemesters) }}, expandedYear: 0 }">
    <div class="mt-8 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full">
              <thead class="bg-white">
                <tr>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Week count</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Start date - bachelor</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">End date - bachelor</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Start date - master</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">End date - master</th>
                </tr>
              </thead>
              <template x-for="(year, index) in Object.values(academicYears).reverse()">
                <tbody class="bg-white">
                  <tr class="border-t-2 border-white">
                      <th @click="expandedYear === index ? expandedYear = 0 : expandedYear = index" colspan="7" scope="colgroup" class="bg-gray-200 hover:cursor-pointer hover:bg-gray-300 px-4 py-2 text-left text-sm font-semibold text-gray-900 sm:px-6" x-text="year.name"></th>
                  </tr>
                  <template x-if="year.semesters.length == 0">
                    <tr>
                      <td colspan="7">
                        <div class="flex p-4 my-4 mx-2 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
                          <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                          <span class="sr-only">Info</span>
                          <div>
                            <span class="font-medium">Warning alert!</span> This is a new academic year and there are no semesters added to it. Please add a semester for <span class="font-medium" x-text="year.name"></span> academic year.
                          </div>
                        </div>
                      </td> 
                    </tr>
                  </template>
                  <template x-for="semester in year.semesters">
                      <tr x-show="expandedYear === index" class="border-t border-gray-300">
                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" x-text="semester.name"></td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                              <span x-bind:class="{'bg-green-100 text-green-800 inline-flex rounded-full px-2 text-xs font-semibold leading-5' : semester.type === 'normal',
                                                  'bg-yellow-100 text-yellow-800 inline-flex rounded-full px-2 text-xs font-semibold leading-5': semester.type === 'summer',
                                                  'bg-red-100 text-red-800 inline-flex rounded-full px-2 text-xs font-semibold leading-5': semester.type === 'other'}" 
                                                  x-text="semester.type">
                              </span>
                          </td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-gray-500" x-text="semester.week_count"></td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-base text-gray-500" x-text="semester.start_date_bachelor"></td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-base text-gray-500" x-text="semester.end_date_bachelor"></td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-base text-gray-500" x-text="semester.start_date_master"></td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-base text-gray-500" x-text="semester.end_date_master"></td>
                      </tr>
                    </template>
                </tbody>
              </template>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>