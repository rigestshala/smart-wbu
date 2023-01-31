<x-layout title="Course Appointment">
    <div class="bg-gray-200 shadow px-4 py-5 sm:rounded-lg sm:p-6">
          <div class="mt-5 md:mt-0 md:col-span-2">
                <form action="#" method="POST" class="space-y-2">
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
                                            x-bind:value="selectedCourse?.code"
                                            x-model="search" id="combobox" type="text" 
                                            class="relative w-full bg-white border border-gray-300 rounded-md shadow-sm pl-3 pr-10 py-2 text-left cursor-default focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                                            aria-haspopup="listbox" aria-expanded="true" aria-labelledby="listbox-label" placeholder="Select Course"
                                        >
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
                                            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
                                            <template x-if="!filteredCourses.length">
                                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No courses found!</li>
                                            </template>
                                            <template x-for="course in filteredCourses">
                                                <li @click="selectCourse(course)"
                                                    x-bind:class="selectedCourse?.id == course.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9': 'hover:cursor-pointer hover:bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'" id="listbox-option-0" role="option">
                                                    <div class="flex items-center">
                                                        <span class="bg-green-400 flex-shrink-0 inline-block h-2 w-2 rounded-full" aria-hidden="true"></span>
                                                            <span x-bind:class="selectedCourse?.id == course.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="course.code">
                                                        </span>
                                                    </div>
                                                    <span x-show="selectedCourse?.id == course.id" class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4">
                                                        @svg('icons/check-solid', 'h5 w-5')
                                                    </span>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                                <select id="country" name="country" autocomplete="country-name" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <template x-if="!selectedCourse">
                                        <option selected>No course selected yet</option>
                                    </template>
                                    <template x-for="courseVersion in filteredCourseVersions">
                                        <option x-text="courseVersion.start_year"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="col-span-8 sm:col-span-8 lg:col-span-4">
                                <input  type="text" disabled name="course_name" x-bind:value="selectedCourse.name" 
                                        x-bind:placeholder="selectedCourse ? 'Course Name' : 'No course selected yet'" id="course_name" autocomplete="course_name" 
                                        x-bind:class="selectedCourse ? 'mt-1 focus:ring-indigo-500 focus:border-indigo-500 hover:cursor-not-allowed block w-full shadow-sm sm:text-sm border-gray-300 rounded-md' : 
                                        'mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md'">
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="grid grid-cols-8 gap-2 sm:gap-4">
                            <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                                <div x-data="setupLecturers()" x-cloak>
                                    <div class="mt-1 relative">
                                        <input type="hidden" name="lecturer_id" x-bind:value="selectedLecturer?.id">
                                        <input 
                                            @click.away="() => searching = false;"
                                            @click="startSearch"
                                            x-model="search" id="combobox" type="text" placeholder="Select Lecturer"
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
                                                    x-bind:class="selectedLecturer?.id == lecturer.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9' : 'hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'"
                                                    id="listbox-option-0" role="option">
                                                    <div class="flex items-center">
                                                        <template x-if="lecturer.photo">
                                                            <img x-bind:src="`https://bis.beder.edu.al/content/photos/personnel/orig/${lecturer.photo}`" alt="" class="flex-shrink-0 h-6 w-6 rounded-full">
                                                        </template>
                                                        <template x-if="!lecturer.photo">
                                                            @svg('icons/avatar', 'bg-gray-200 text-gray-400 flex-shrink-0 h-6 w-6 rounded-full')
                                                        </template>
                                                        <span x-bind:class="selectedLecturer?.id == lecturer.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="lecturer.first_name+' '+lecturer.last_name"></span>
                                                    </div>
                                                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="selectedLecturer?.id == lecturer.id">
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
                                <button type="submit" class="w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400">Add Appointment</button>
                            </div>
                        </div>
                    </div>
                </form>
        </div>
    </div>



    <!-- This example requires Tailwind CSS v2.0+ -->
    <div class="">
        {{-- <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">Users</h1>
            <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button>
        </div>
        </div> --}}
        <div class="mt-8 flex flex-col">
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
                       
                    @else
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
                                    @if ($course->lecturer->photo)
                                        <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ $course->lecturer->photo }}" class="h-10 w-8 rounded" alt="">    
                                    @else
                                        @svg('icons/avatar', 'h-10 w-8 rounded bg-gray-200 text-gray-400')
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="font-medium text-gray-900">{{ $course->lecturer->fullname }}</div>
                                    <div class="text-gray-500">{{ $course->lecturer->email }}</div>
                                </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    @if ($course->assistant)
                                        @if ($course->assistant->photo)
                                            <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ $course->assistant->photo }}" class="h-10 w-8 rounded" alt="">    
                                        @else
                                            @svg('icons/avatar', 'h-10 w-8 rounded bg-gray-200 text-gray-400')
                                        @endif    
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
                                    <a href="#" class="text-red-600 hover:text-red-900">
                                        @svg('icons/trash')
                                    </a>
                                    <a href="#" class="text-orange-600 hover:text-orange-900">
                                        @svg('icons/edit')
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                    
    
                    <!-- More people... -->
                </tbody>
                </table>
            </div>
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
        })

        function setupCourses(){
            return { 
                selectedCourse: '',
                search: '',
                searching: false,
                courses: {{ Js::from($courses) }},
                courseVersions: {{ Js::from($courseVersions) }},
                get filteredCourses(){
                    if(this.search == '') return this.courses;
                    else if(this.$store.selectedCourse !== null && this.search == this.selectCourse.code ) return this.courses;
        
                    return this.courses.filter(c => {
                        code = c.code.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        return code.indexOf(search) != -1
                    })
                },
                get filteredCourseVersions(){
                    return this.courseVersions.filter(c => {
                        return c.code == this.selectedCourse.code;
                    })
                },
                selectCourse(course){
                    this.selectedCourse = course;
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
                selectedLecturer: null,
                lecturers: {{ Js::from($lecturers) }},
                get filteredLecturers(){
                    if(this.search == '') return this.lecturers;
                    else if(this.selectedLecturer !== null && this.search == this.selectLecturer.first_name && this.search == this.selectLecturer.last_name ) return this.lecturers;
        
                    return this.lecturers.filter(l => {
                        first_name = l.first_name.normalAndLowerCase()
                        last_name = l.last_name.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        fullname = first_name +" "+ last_name
                        return fullname.indexOf(search) != -1
                    })
                },
                selectLecturer(lecturer){
                    this.selectedLecturer = lecturer;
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
                assistants: {{ Js::from($lecturers) }},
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
    </script>
@endsection
</x-layout>