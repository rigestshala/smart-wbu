<x-layout>
    <div class="sm:flex sm:items-center mb-2">
        <h1 class="text-base font-semibold leading-6 text-xl text-gray-900">Courses Appointment</h1>
    </div>
    @include('personnel.course_appointment.header')
    
    <div x-data="loadCourseAppointments()" x-cloak class="mt-6">
        {{-- <h1 class="text-base font-semibold text-gray-900 mb-1">Appointed Courses</h1> --}}
        <div class="flex items-center mb-3">
            <label for="simple-search" class="sr-only">Search</label>
            <div class="relative w-full">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                </div>
                <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="query" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search appointment" required>
                {{-- <input type="text" id="simple-search" name="index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search appointment" required> --}}
            </div>
        </div>
        
        <!-- Edit Modal -->
        <template x-if="false">
            <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="openModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" x-on:click="runCloseModal()"></div>
                
                    <!-- This element is to trick the browser into centering the modal contents. -->
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div x-show="openModal" class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <!-- Heroicon name: outline/exclamation -->
                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-800" id="modal-title">Edit appointment for <span class="text-gray-900 font-bold" x-text="$store.editCourse?.code + '-' + $store.editCourse?.section_order"></span></h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Please update the course lecturer and assistant below</p>
                                </div>
                            </div>
                        </div>


                        <div class="mt-4 mb-20">
                            <span x-text="$store.editCourse.lecturer.id"></span>
                            <div x-data="{
                                options: {
                                    label: 'Lecturer',
                                    placeholder: 'Select lecturer',
                                    lecturers: {{ Js::from($lecturers) }},
                                    selectedId: $store.editCourse.lecturer.id,
                                    get items(){
                                        return Object.values(this.lecturers).map(l => ({label: `${l.first_name} ${l.last_name}`, id: l.id}))
                                    }
                                }
                            }">
                                <div>
                                    @include('personnel.course_appointment.search_field')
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
    document.addEventListener('alpine:init', () => {
        Alpine.store('editCourse', new Object())
        Alpine.store('selected', new Object())
        // Alpine.store('selectedAssistant', new Object())
        Alpine.store('courseAppointments', {{ Js::from($courseAppointments) }})
        Alpine.store('selectedLecturer', new Object())
        // Alpine.store('loading', true)

        // Alpine.store('canSubmit', () => {
        //     return Alpine.store('selected')?.id && Alpine.store('selectedLecturer')?.id;
        // })
    })
    function loadCourseAppointments(){
        return{
            openModal: false,
            showEditModal(course){
                this.openModal = true;
                this.$store.editCourse = course;
                console.log(this.$store.editCourse)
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
                // this.$watch('query', val => this.search())
            },
            get filteredCourses() {
                if (this.query === "") {
                    return this.$store.courseAppointments;
                }

                // Convert the query to lowercase for a case-insensitive search
                const query = this.query.replace(/\s/g, "").normalAndLowerCase();

                return this.$store.courseAppointments.filter(course => {
                    const courseCode = course.code.replace(/\s/g, "").normalAndLowerCase();
                    const courseName = course.name.normalAndLowerCase();
                    const lecturerFirstName = course.lecturer.first_name.normalAndLowerCase();
                    const lecturerLastName = course.lecturer.last_name.normalAndLowerCase();
                    const lecturerFullName = `${lecturerFirstName}${lecturerLastName}`.normalAndLowerCase();

                    // Check if an assistant exists and normalize their first name and last name
                    const assistantExists = course.assistant !== null;
                    const assistantFirstName = assistantExists ? course.assistant.first_name.normalAndLowerCase() : "";
                    const assistantLastName = assistantExists ? course.assistant.last_name.normalAndLowerCase() : "";
                    const assistantFullName = `${assistantFirstName}${assistantLastName}`.normalAndLowerCase();

                    // Check if any of the fields match the query
                    return (
                        courseCode.includes(query) ||
                        courseName.includes(query) ||
                        lecturerFirstName.includes(query) ||
                        lecturerLastName.includes(query) ||
                        lecturerFullName.includes(query) ||
                        assistantFirstName.includes(query) ||
                        assistantLastName.includes(query) ||
                        assistantFullName.includes(query)
                    );
                });
            },
            showDeleteModal(course){ 
                Swal.fire({
                    title: 'Are you sure?',
                    html: `You are going to delete <strong>${course.code}-${course.section_order}</strong> appointment!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.delete('course_appointment/'+course.id)
                        .then(response => {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                background: '#e6ffe6',
                                title: response.data.title,
                                text: response.data.text,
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