<div class="mt-2 flex flex-col">
    <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6"></th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Code</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Section</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Language</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Year</th>
                        <th scope="col" class="py-3.5 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Lecturer</th>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Assistant</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Students</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Delete & Edit</span>
                        </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <template x-if="filteredCourses.length === 0 && query != ''">
                            <tr>
                                <td colspan="8"> 
                                    <div class="flex items-center p-4 m-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
                                        <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                          <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                                        </svg>
                                        <span class="sr-only">Info</span>
                                        <div>
                                          <span x-html="'No course appointed found with <strong><em>' + query + '</em></strong>'"></span>.
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-for="(course, key) in filteredCourses">
                            <tr>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900" x-text="key+1"></td>
                                <td class="whitespace-nowrap py-4 px-2 text-sm" x-text="course.code "></td>
                                <td class="whitespace-nowrap py-4 pl-5 pr-3 text-sm" x-text="course.section_order"></td>
                                <td class="whitespace-nowrap py-4 pl-5 pr-3 text-sm capitalize" x-text="course.version.language"></td>
                                <td class="whitespace-nowrap px-2 py-4 text-sm text-gray-500">
                                    <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800" x-text="course.version.start_year"></span>
                                </td>
                                <td class="whitespace-nowrap py-4 text-sm sm:pl-5">
                                    <span class="font-medium text-gray-900" x-text="course.name.length > 20 ? course.name.substring(0, 45) + '...' : course.name"></span>
                                    <em x-text="`(${course.comment})`" class="ml-2" x-show="course.comment"></em>
                                </td>
                            
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                    <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <template x-if="course.lecturer?.photo">
                                            <img x-bind:src="`https://smart.wbu.edu.al/storage/photos/personnel/thumb/${course.lecturer?.photo}`" class="h-10 w-8 rounded" alt="">    
                                        </template>
                                        <template x-if="!course.lecturer?.photo">
                                            @svg('icons/avatar', 'h-10 w-8 rounded bg-gray-200 text-gray-400')
                                        </template>
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900" x-text="course.lecturer?.first_name +' '+ course.lecturer?.last_name"></div>
                                        <div class="text-gray-500" x-text="course.lecturer?.email"></div>
                                    </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <template x-if="course.assistant?.photo">
                                                <img x-bind:src="`https://smart.wbu.edu.al/storage/photos/personnel/thumb/${course.assistant?.photo}`" class="h-10 w-8 rounded" alt="">    
                                            </template>
                                            <template x-if="!course.assistant?.photo">
                                                @svg('icons/avatar', 'h-10 w-8 rounded bg-gray-200 text-gray-400')
                                            </template>
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-medium text-gray-900" x-text="course.assistant ? course.assistant.first_name +' '+ course.assistant.last_name : '------- ----'"></div>
                                            <div class="text-gray-500" x-text="course.assistant ? course.assistant.email : '--------------'"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-2 py-4 text-sm text-gray-500">
                                    {{-- <span x-text="JSON.stringify(course.students_count)"></span> --}}
                                    <template x-if="course.students_count == 0">
                                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">0</span>
                                        {{-- <span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800" x-text="course.students_count"></span> --}}
                                    </template>
                                    <template x-if="course.students_count != 0">
                                        <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400" x-text="course.students_count">Green</span>
                                        {{-- <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800" x-text="course.students_count"></span> --}}
                                    </template>
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right font-medium sm:pr-6">
                                    <div class="flex items-baseline justify-end space-x-2">
                                            <template x-if="course.students_count == 0">
                                                <button x-on:click="showDeleteModal(course)" type="button" class="text-red-600 hover:text-primary">
                                                    @svg('icons/trash')
                                                </button> 
                                            </template>                                  
                                            <template x-if="course.students_count > 0">
                                                <button x-on:click="showAlertModal()" type="button" class="text-red-600 hover:text-primary">
                                                    @svg('icons/trash')
                                                </button> 
                                            </template> 

                                            <button x-on:click="openEditModal(course)" type="button" class="text-orange-600 hover:text-orange-900">
                                                @svg('icons/edit')
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <template x-if="$store.courseAppointments.length == 0">
                <div class="rounded-md bg-yellow-50 p-4 mt-2">
                    <div class="flex">
                    <div class="flex-shrink-0">
                        <!-- Heroicon name: solid/exclamation -->
                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Attention needed</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>This is a new semester and personnel courses need to be appointed.</p>
                        </div>
                    </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>