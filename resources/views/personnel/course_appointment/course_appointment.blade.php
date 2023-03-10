<x-layout title="Course Appointment">
    @include('personnel.course_appointment.header')
    
    <div x-data="loadCourseAppointments()" x-cloak class="mt-6">
        {{-- <h1 class="text-base font-semibold text-gray-900 mb-1">Appointed Courses</h1> --}}
        <div class="flex items-center mb-3">
            <label for="simple-search" class="sr-only">Search</label>
            <div class="relative w-full">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                </div>
                <input type="text" x-model.debounce.200ms="query" x-bind:value="query" id="simple-search" name="query" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search appointment" required>
                {{-- <input type="text" id="simple-search" name="index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search appointment" required> --}}
            </div>
        </div>
        
        
        <!-- Edit Modal -->
        <template x-if="openModal">
            <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="openModal"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0" 
                        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                        x-on:click="runCloseModal()">
                    </div>
                
                    <!-- This element is to trick the browser into centering the modal contents. -->
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                    <div x-show="openModal" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                        class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <!-- Heroicon name: outline/exclamation -->
                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Edit appointment for <span x-text="editCourse?.code"></span></h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Please update the course lecturer and assistants below</p>
                                </div>
                            </div>
                        </div>

                            <span x-text="JSON.stringify(selectedLecturer)"></span>
                            <div class="py-5">
                                <div class="">
                                    <div class="">
                                        <div class="mb-4">
                                            <div x-data="{
                                                init(){
                                                    this.options.selected = this.options.items.find(i => i.id = this.editCourse.lecturer.id)
                                                    console.log(this.options)
                                                },
                                                _options: {
                                                    label: 'Lecturer',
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
                                    <div class="">
                                        <div x-data="{
                                            options: {
                                                label: 'Assistant',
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
                            </div>
                            </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-lime-500 text-base font-medium text-white hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400 sm:ml-3 sm:w-auto sm:text-sm">Update</button>
                            <button @click="runCloseModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>



        <div id="course_appointments">
            @include('personnel.components.course-appointment-list')
        </div>
    </div>
@push('scripts')
<script>
    //  document.addEventListener('alpine:init', () => {
    //     // Alpine.store('openModal', false)
    //     // Alpine.store('selectedAssistant', new Object())
    //     // Alpine.store('courseAppointments', {{ Js::from($semesterCourses) }})
    //     // Alpine.store('selectedLecturer', new Object())

    //     // Alpine.store('canSubmit', () => {
    //     //     return Alpine.store('selected')?.id && Alpine.store('selectedLecturer')?.id;
    //     // })
    // })
    function loadCourseAppointments(){
        return{
            openModal: false,
            editCourse: null,
            showEditModal(course){
                this.openModal = true;
                this.editCourse = course;
                console.log(this.editCourse)
                this.$nextTick(() => {
                    this.searchingLecturers = false;
                    this.searchingAssistants = false;
                })
            },
            runCloseModal(){
                this.openModal = false;
                this.searchLecturers= null;
                this.searchingLecturers = false;
                this.searchingAssistants=false;
                this.searchAssistant = null;
            },
            searchLecturers: '',
            searchingLecturers: false,
            lecturers: {{ Js::from($lecturers) }},
            selectedLecturer: null,
            searchAssistants: '',
            searchingAssistants: false,
            selectedAssistant: null,
            assistants: {{ Js::from($lecturers) }},

            query: "",
            init() {
                this.$watch('query', val => this.search())
            },
            search(){
                axios.post('course_appointment', {
                    query: this.query,
                })
                .then((response) => {
                    this.$store.courseAppointments = response.data.appointments
                })
                .catch((error) => console.error(error.data.response.status));
            },







            showDeleteModal(courseId){ 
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
                        axios.delete('course_appointment/'+courseId)
                        .then(response => {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                title: response.data.title,
                                icon: response.data.type,
                            })
                            this.$store.courseAppointments =  response.data.appointments
                        })
                        .catch(error => {
                            Swal.fire(
                            'Action Not Completed!',
                            'Unhandled error. Contact IT Office.',
                            'error'
                            )
                        });
                    }
                })
            }
        }
    }
</script>
@endpush
</x-layout>