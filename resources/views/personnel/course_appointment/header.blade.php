@if ($errors->any())
<div x-data="{
    open:{{ $errors->any() }},
    errors: {{ Js::from($errors->all()) }}
    }" x-cloak>
    <div x-show="open" class="rounded-lg bg-red-200 p-4 mb-2">
        <div class="flex">
            <div class="flex-shrink-0">
                <button @click="open=false">
                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">There were {{ $errors->count() }} errors with your submission</h3>
                <div class="mt-2 text-sm text-red-700">
                <ul role="list" class="list-disc pl-5 space-y-1">
                    <template x-for="error in errors">
                        <li x-text="error"></li>
                    </template>
                </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<div class="bg-gray-200 shadow px-4 py-5 sm:rounded-lg sm:p-6">
    <div class="mt-5 md:mt-0 md:col-span-2" x-data="{
        createAppointment() {
            axios.post('{{ route('course.appointment.store') }}', {
                lecturer_id: this.$store.selectedLecturer?.id,
                assistant_id: this.$store.selectedAssistant?.id,
                course_version_id: this.$store.selected?.id
            }).then(res => {
                this.$store.selectedLecturer = new Object();
                this.$store.selectedAssistant.id = null;
                this.$store['options.selected'] = new Object();
                this.$store.courseAppointments = res.data.appointments
            })
        }
    }">
            <form action="{{ route('course.appointment.store') }}" method="POST" class="space-y-2">
                @csrf

                <div x-data="{}">
                    <input type="hidden" name="lecturer_id" x-bind:value="$store.selectedLecturer?.id">
                    <input type="hidden" name="assistant_id" x-bind:value="$store.selectedAssistant?.id">
                </div>
                
                <div x-data="{
                        init(){
                            this.$watch('options.selected', (courseDefinition) => {
                                Alpine.store('selected', courseDefinition)
                                this.options.selectedCourseVersionId = courseDefinition?.id;
                            }) 
                        },
                        options: {
                            label: '',
                            placeholder: 'Select Course',
                            no_items: 'No Course found',
                            courses: {{ Js::from($courses) }},
                            courseVersions: {{ Js::from($courseVersions) }},
                            selected: null,
                            selectedCourseVersionId: null,
                            
                            get items(){
                                return this.courses.map(c => ({label: `${c.code}`, id: c.id}))
                            },
                            get selectedCourseVersion(){
                                return this.courseVersions.find(c => c.id == this.selectedCourseVersionId)
                            },
                            get filteredCourseVersions(){
                                return this.courseVersions.filter(c => {
                                    return c.code == this.selected?.label;
                                })
                            },
                        }
                    }" x-cloak>
                    {{-- <span x-text="JSON.stringify(options.selectedCourseVersion)"></span> --}}
                    <div class="grid grid-cols-8 gap-2 lg:gap-4">
                        <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                            <div>
                                {{-- <label class="block text-sm font-medium text-gray-700"> Course: <span x-text="selectedCourse.code"></span> </label> --}}
                                <div>
                                    <div>
                                        @include('personnel.course_appointment.search_field')
                                    </div>
                                </div>
                            </div>
                        </div>
            
                        <div class="col-span-8 sm:col-span-4 lg:col-span-2">
                            <select id="course_version" name="course_version_id" autocomplete="off" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                x-model="options.selectedCourseVersionId">
                                <template x-if="!options.selectedCourseVersion">
                                    <option selected disabled>No course selected yet</option>
                                </template>
                                <template x-for="courseVersion in options?.filteredCourseVersions">
                                    <option x-bind:value="courseVersion.id" x-text="courseVersion.start_year"></option>
                                </template>
                            </select>
                        </div>

                        <div class="col-span-8 sm:col-span-8 lg:col-span-4">
                            <input  type="text" disabled name="course_name" x-bind:value="options.selectedCourseVersion?.name" 
                                    x-bind:placeholder="options.selected ? 'Course Name' : 'No course selected yet'" id="course_name" autocomplete="off" 
                                    x-bind:class="options.selected ? 'mt-1 focus:ring-indigo-500 focus:border-indigo-500 hover:cursor-not-allowed block w-full shadow-sm sm:text-sm border-gray-300 rounded-md' : 
                                    'mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md'">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="grid grid-cols-8 gap-2 sm:gap-4">
                        <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                            <div x-data="{
                                init(){
                                    this.$watch('options.selected', lecturer => {
                                        Alpine.store('selectedLecturer', lecturer)
                                    })
                                },
                                options: {
                                    label: '',
                                    placeholder: 'Select Lecturer',
                                    lecturers: {{ Js::from($lecturers) }},
                                    selected: null,
                                    get items(){
                                        return this.lecturers.map(l => ({label: `${l.first_name} ${l.last_name}`, id: l.id}))
                                    }
                                }
                            }">
                                <div>
                                    @include('personnel.course_appointment.search_field')
                                </div>
                            </div>
                        </div>

                        <div class="col-span-8 sm:col-span-4 lg:col-span-3">
                            <div x-data="{
                                init(){
                                    this.$watch('options.selected', assistant => {
                                        Alpine.store('selectedAssistant', assistant)
                                    })
                                },
                                options: {
                                    label: '',
                                    placeholder: 'Select Assistant',
                                    lecturers: {{ Js::from($lecturers) }},
                                    selected: null,
                                    get items(){
                                        return this.lecturers.map(l => ({label: `${l.first_name} ${l.last_name}`, id: l.id}))
                                    }
                                }
                            }">
                                <div>
                                    @include('personnel.course_appointment.search_field')
                                </div>
                            </div>
                        </div>
                        <div class="col-span-8 sm:col-span-8 lg:col-span-2 mt-1">
                            <button type="button" @click="createAppointment" x-bind:disabled="!$store.canSubmit()"
                                x-bind:class="$store.canSubmit() ? 
                                    'w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400': 
                                    'w-full py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-400 hover:cursor-not-allowed'
                                    ">
                                Add Appointment
                            </button>
                        </div>
                    </div>
                </div>
            </form>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('options.selected', new Object())
            Alpine.store('selectedAssistant', new Object())
            Alpine.store('courseAppointments', {{ Js::from($semesterCourses) }})
            Alpine.store('selectedLecturer', new Object())

            Alpine.store('canSubmit', () => {
                return Alpine.store('selected')?.id && Alpine.store('selectedLecturer')?.id;
            })
            // Alpine.store('loading', () => {
            //     return Alpine.store('getItems()') && Alpine.store('selectedLecturer')?.id;
            // })
        })
        

        // function setupCourses(){
        //     return {
        //         init(){
        //           this.$watch('$store.selectedCourse', (courseDefinition) => {
        //             this.selectedCourseVersionId = courseDefinition?.id
        //           }) 
        //         },
        //         search: '',
        //         searching: false,
        //         courses: {{ Js::from($courses) }},
        //         courseVersions: {{ Js::from($courseVersions) }},
        //         selectedCourseVersionId: null,
        //         get selectedCourseVersion(){
        //             return this.courseVersions.find(c => c.id == this.selectedCourseVersionId)
        //         },

        //         get selectedCourseName(){
        //             return this.selectedCourseVersion?.name
        //         },
        //         get filteredCourseVersions(){
        //             return this.courseVersions.filter(c => {
        //                 return c.code == this.$store.selectedCourse.code;
        //             })
        //         },
        //         selectCourse(course){
        //             this.$store.selectedCourse = course;
        //             this.searching = false;
        //             this.search = course.code;
        //         },
        //         startSearch(){
        //             this.searching = true;
        //             // if(this.selectCourse) this.search = '';
        //         },
        //     }
        // }

        // function setupLecturers(){
        //     return { 
        //         search: '',
        //         error:'',
        //         searching: false,
        //         lecturers: {{ Js::from($lecturers) }},
        //         selectLecturer(lecturer){
        //             this.$store.selectedLecturer = lecturer;
        //             this.searching = false;
        //             this.search = lecturer.first_name+ " "+lecturer.last_name;
        //         },
        //         startSearch(){
        //             this.searching = true;
        //             if(this.selectLecturer) this.search = '';
        //         }
        //     }
        // }
        // function setupAssistants(){
        //     return { 
        //         search: '',
        //         error:'',
        //         searching: false,
        //         selectedAssistant: null,
        //         assistants: {{  Js::from($lecturers) }},
               
        //         selectAssistant(assistant){
        //             this.selectedAssistant = assistant;
        //             this.searching = false;
        //             this.search = assistant.first_name+ " "+assistant.last_name;
        //         },
        //         startSearch(){
        //             this.searching = true;
        //             if(this.selectAssistant) this.search = '';
        //         }
        //     }
        // }
    </script>
@endpush