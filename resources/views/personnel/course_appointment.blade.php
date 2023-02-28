<x-layout title="Course Appointment">
    {{ dd("Jemi te blade i vjeter") }}
    <div class="bg-gray-200 shadow px-4 py-5 sm:rounded-lg sm:p-6">
        <div class="mt-5 md:mt-0 md:col-span-2">
                <form action="{{ route('course.appointment.store') }}" method="POST" class="space-y-2">
                    @csrf
                    <div x-data="setupCourses()" x-cloak>
                        <div class="grid grid-cols-8 gap-2 lg:gap-4">
                            <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                                <div>
                                    {{-- <label class="block text-sm font-medium text-gray-700"> Course: <span x-text="selectedCourse.code"></span> </label> --}}
                                    <div class="mt-1 relative">
                                        <input type="hidden" name="course_id" x-bind:value="$store.selectedCourse?.id">
                                        <input 
                                            @click.away="() => searching = false;"
                                            @click="startSearch"
                                            x-bind:value="$store.selectedCourse?.code"
                                            x-model="search" id="combobox" type="text" 
                                            class="relative w-full bg-white border border-gray-300 rounded-md shadow-sm pl-3 pr-10 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                                            autocomplete="off" placeholder="Select Course"
                                        >
                                        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                            @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                                        </button>

                                        <ul
                                            x-show="$store.selectedCourse?.code !== search && searching" 
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 scale-90"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-90"
                                            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
                                            <template x-if="!filteredCourses.length">
                                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No courses found!</li>
                                            </template>
                                            <template x-for="course in filteredCourses">
                                                <li @click="selectCourse(course)"
                                                    x-bind:class="$store.selectedCourse?.id == course.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9': 'hover:cursor-pointer hover:bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'" id="listbox-option-0" role="option">
                                                    <div class="flex items-center">
                                                        <span class="bg-green-400 flex-shrink-0 inline-block h-2 w-2 rounded-full" aria-hidden="true"></span>
                                                            <span x-bind:class="$store.selectedCourse?.id == course.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="course.code">
                                                        </span>
                                                    </div>
                                                    <span x-show="$store.selectedCourse?.id == course.id" class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4">
                                                        @svg('icons/check-solid', 'h5 w-5')
                                                    </span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                                <select id="course_version" name="course_version_id" autocomplete="off" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    x-model="selectedCourseVersionId">
                                    <template x-if="!selectedCourseVersion">
                                        <option selected disabled>No course selected yet</option>
                                    </template>
                                    <template x-for="courseVersion in filteredCourseVersions">
                                        <option x-bind:value="courseVersion.id" x-text="courseVersion.start_year"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="col-span-8 sm:col-span-8 lg:col-span-4">
                                <input  type="text" disabled name="course_name" x-bind:value="selectedCourseVersion?.name" 
                                        x-bind:placeholder="$store.selectedCourse ? 'Course Name' : 'No course selected yet'" id="course_name" autocomplete="off" 
                                        x-bind:class="$store.selectedCourse ? 'mt-1 focus:ring-indigo-500 focus:border-indigo-500 hover:cursor-not-allowed block w-full shadow-sm sm:text-sm border-gray-300 rounded-md' : 
                                        'mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md'">
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="grid grid-cols-8 gap-2 sm:gap-4">
                            <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                                <div x-data="setupLecturers()" x-cloak>
                                    <div class="mt-1 relative">
                                        <input type="hidden" name="lecturer_id" x-bind:value="$store.selectedLecturer?.id">
                                        <input 
                                            @click.away="() => searching = false;"
                                            @click="startSearch"
                                            x-model="search" id="combobox" type="text" placeholder="Select Lecturer"
                                            autocomplete="off"
                                            class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                                        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                            @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                                        </button>
                                
                                        <ul x-show="searching" 
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 scale-90"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-90"
                                            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-56 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
                                            <template x-if="!filteredLecturers.length">
                                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No lecturers found!</li>
                                            </template>
                                            <template x-for="lecturer in filteredLecturers">
                                                <li @click="selectLecturer(lecturer)" 
                                                    x-bind:class="$store.selectedLecturer?.id == lecturer.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9' : 'hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'"
                                                    id="listbox-option-0" role="option">
                                                    <div class="flex items-center">
                                                        <template x-if="lecturer.photo">
                                                            <img x-bind:src="`https://bis.beder.edu.al/content/photos/personnel/orig/${lecturer.photo}`" alt="" class="flex-shrink-0 h-6 w-6 rounded-full">
                                                        </template>
                                                        <template x-if="!lecturer.photo">
                                                            @svg('icons/avatar', 'bg-gray-200 text-gray-400 flex-shrink-0 h-6 w-6 rounded-full')
                                                        </template>
                                                        <span x-bind:class="$store.selectedLecturer?.id == lecturer.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="lecturer.first_name+' '+lecturer.last_name"></span>
                                                    </div>
                                                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="$store.selectedLecturer?.id == lecturer.id">
                                                        @svg('icons/check-solid', 'h5 w-5')
                                                    </span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                                <div x-data="setupAssistants()" x-cloak>
                                    <div class="mt-1 relative">
                                        <input type="hidden" name="assistant_id" x-bind:value="selectedAssistant?.id">
                                        <input 
                                            @click.away="() => searching = false;"
                                            @click="startSearch"
                                            autocomplete="off"
                                            x-model="search" id="combobox" type="text" placeholder="Select Assistant"
                                            class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                                        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                            @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                                        </button>
                                
                                        <ul x-show="searching" 
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 scale-90"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-90"
                                            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-56 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
                                            <template x-if="!filteredAssistants.length">
                                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No assistants found!</li>
                                            </template>
                                            <template x-for="assistant in filteredAssistants">
                                                <li @click="selectAssistant(assistant)" 
                                                    x-bind:class="selectedAssistant?.id == assistant.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9' : 'hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'"
                                                    id="listbox-option-0" role="option">
                                                    <div class="flex items-center">
                                                        <template x-if="assistant.photo">
                                                            <img x-bind:src="`https://bis.beder.edu.al/content/photos/personnel/orig/${assistant.photo}`" alt="" class="flex-shrink-0 h-6 w-6 rounded-full">
                                                        </template>
                                                        <template x-if="!assistant.photo">
                                                            @svg('icons/avatar', 'bg-gray-200 text-gray-400 flex-shrink-0 h-6 w-6 rounded-full')
                                                        </template>
                                                        <span x-bind:class="selectedAssistant?.id == assistant.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="assistant.first_name+' '+assistant.last_name"></span>
                                                    </div>
                                                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="selectedAssistant?.id == assistant.id">
                                                        @svg('icons/check-solid', 'h5 w-5')
                                                    </span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-8 sm:col-span-8 lg:col-span-2 mt-1">
                                {{-- <span x-text="JSON.stringify($store.canSubmit())"></span> --}}
                                <button type="submit" x-bind:disabled="!$store.canSubmit()"
                                :class="{'bg-gray-200': !$store.canSubmit()}"
                                    class="w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400"
                                    >Add Appointment</button>
                            </div>
                        </div>
                    </div>
                </form>
        </div>
    </div>


    <div x-data="loadCourseAppointments()" x-cloak class="mt-6">
        <h1 class="text-base font-semibold text-gray-900 mb-1">Appointed Courses</h1>
        <form class="flex items-center mb-3">
            <label for="simple-search" class="sr-only">Search</label>
            <div class="relative w-full">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                </div>
                {{-- <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search appointment" required> --}}
            </div>
        </form>
       
        <div class="mt-2 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6"></th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Code</th>
                            {{-- <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th> --}}
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Section</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Year</th>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Lecturer</th>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Assistant</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                <span class="sr-only">Delete & Edit</span>
                            </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @if ($semesterCourses)
                                @foreach ($semesterCourses as $key => $course )
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">{{ $key+1 }}</td>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">{{ $course->code }}</td>
                                
                                    {{-- <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td> --}}
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">{{ $course->section_order }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">{{ $course->courseVersion->start_year }}</span>
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                            <div class="font-medium text-gray-900">{{ $course->name }}</div>
                                    </td>
                                
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                        <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            @if ($course->lecturer?->photo)
                                                <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ $course->lecturer->photo }}" class="h-10 w-8 rounded" alt="">    
                                            @else
                                                @svg('icons/avatar', 'h-10 w-8 rounded bg-gray-200 text-gray-400')
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-medium text-gray-900">{{ $course->lecturer?->fullname }}</div>
                                            <div class="text-gray-500">{{ $course->lecturer?->email }}</div>
                                        </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                        <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            @if ($course->assistant?->photo)
                                                <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ $course->assistant->photo }}" class="h-10 w-8 rounded" alt="">    
                                            @else
                                                @svg('icons/avatar', 'h-10 w-8 rounded bg-gray-200 text-gray-400')
                                            @endif  
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-medium text-gray-900">{{ $course->assistant ? $course->assistant->fullname : "------- ----" }}</div>
                                            <div class="text-gray-500">{{ $course->assistant ? $course->assistant->email : "--------------" }}</div>
                                        </div>
                                        </div>
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right font-medium sm:pr-6">
                                        <div class="flex justify-end space-x-2">
                                            <form method="POST" action="{{ route('course.appointment.destroy', $course->id) }}" id="delete-form">
                                                @csrf
                                                @method('delete')

                                                <div x-data="{ course_id: {{ $course->id }} }">
                                                    <input type="hidden" x-model="course_id" name="course_id" x-bind:value="course_id">
                                                    <button x-on:click="showDeleteModal()" type="button" class="text-red-600 hover:text-red-900">
                                                        @svg('icons/trash')
                                                    </button>
                                                </div>
                                            </form>
                                            
                                            <a href="#" class="text-orange-600 hover:text-orange-900">
                                                @svg('icons/edit')
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    
                </div>
                @if ($semesterCourses->isEmpty())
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
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquid pariatur, ipsum similique veniam quo totam eius aperiam dolorum.</p>
                            </div>
                        </div>
                        </div>
                    </div>
                @endif
                </div>
            
            </div>
        </div>
    </div>

@section('scripts')
    <script>
        String.prototype.normalAndLowerCase = function(){
            return this.toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '');
        }
        document.addEventListener('alpine:init', () => {
            Alpine.store('selectedCourse', new Object())
            Alpine.store('selectedLecturer', new Object())
            Alpine.store('canSubmit', () => {
                return Alpine.store('selectedCourse')?.id && Alpine.store('selectedLecturer')?.id;
            })
        })

        function setupCourses(){
            return {
                init(){
                    console.log(this.courses)
                  this.$watch('$store.selectedCourse', (courseDefinition) => {
                    this.selectedCourseVersionId = courseDefinition?.id
                  }) 
                },
                search: '',
                searching: false,
                courses: {{ Js::from($courses) }},
                courseVersions: {{ Js::from($courseVersions) }},
                selectedCourseVersionId: null,
                get selectedCourseVersion(){
                    return this.courseVersions.find(c => c.id == this.selectedCourseVersionId)
                },
                get filteredCourses(){
                    if(this.search == '') return this.courses;
                    else if(this.$store.selectedCourse !== null && this.search == this.selectCourse.code ) return this.courses;
        
                    return this.courses.filter(c => {
                        code = c.code.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        return code.indexOf(search) != -1
                    })
                },
                get selectedCourseName(){
                    return this.selectedCourseVersion?.name
                },
                get filteredCourseVersions(){
                    return this.courseVersions.filter(c => {
                        return c.code == this.$store.selectedCourse.code;
                    })
                },
                selectCourse(course){
                    this.$store.selectedCourse = course;
                    this.searching = false;
                    this.search = course.code;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectCourse) this.search = '';
                },
            }
        }
        function setupLecturers(){
            return { 
                search: '',
                error:'',
                searching: false,
                lecturers: {{ Js::from($lecturers) }},
                get filteredLecturers(){
                    if(this.search == '') return this.lecturers;
                    else if(this.$store.selectedLecturer !== null && this.search == this.selectLecturer.first_name && this.search == this.selectLecturer.last_name ) return this.lecturers;
        
                    return this.lecturers.filter(l => {
                        first_name = l.first_name.normalAndLowerCase()
                        last_name = l.last_name.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        fullname = first_name +" "+ last_name
                        return fullname.indexOf(search) != -1
                    })
                },
                selectLecturer(lecturer){
                    this.$store.selectedLecturer = lecturer;
                    this.searching = false;
                    this.search = lecturer.first_name+ " "+lecturer.last_name;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectLecturer) this.search = '';
                }
            }
        }
        function setupAssistants(){
            return { 
                search: '',
                error:'',
                searching: false,
                selectedAssistant: null,
                assistants: {{  Js::from($lecturers) }},
                get filteredAssistants(){
                    if(this.search == '') return this.assistants;
                    else if(this.selectedAssistant !== null && this.search == this.selectAssistant.fullname ) return this.assistants;
        
                    return this.assistants.filter(l => {
                        first_name = l.first_name.normalAndLowerCase()
                        last_name = l.last_name.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        fullname = first_name +" "+ last_name
                        return fullname.indexOf(search) != -1
                    })
                },
                selectAssistant(assistant){
                    this.selectedAssistant = assistant;
                    this.searching = false;
                    this.search = assistant.first_name+ " "+assistant.last_name;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectAssistant) this.search = '';
                }
            }
        }
        function loadCourseAppointments(){
            return{
                course_id: null,
                showDeleteModal(){ 
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById("delete-form").setAttribute('action',"/course_appointment/"+this.course_id+"/");
                            document.getElementById("delete-form").submit();
                        }
                    })
                }
            }
        }
    </script>
@endsection
</x-layout>