<x-layout>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-xl font-semibold text-gray-900">Course Assignments</h1>
          {{-- <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p> --}}
        </div>
        <div class="mt-2 sm:mt-0 sm:ml-16 pb-2">
          <a href="{{ route('export.courses') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-3 py-1 text-xs font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Export</a>
        </div>
    </div>
    @include('personnel.course_appointment.header')
    
    <div x-data="loadCourseAppointments()" x-cloak class="mt-6">
        <div class="flex items-center mb-3">
            <label for="simple-search" class="sr-only">Search</label>
            <div class="relative w-full">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                </div>
                <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="query" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Search appointment" required>
                {{-- <input type="text" id="simple-search" name="index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Search appointment" required> --}}
            </div>
        </div>
        
        <!-- Edit Modal -->
        <template x-if="showEditModal">
            <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showEditModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" x-on:click="showEditModal = false"></div>
                    
                    <!-- This element is to trick the browser into centering the modal contents. -->
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
                    <div x-show="showEditModal" class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-800" id="modal-title">Edit appointment for <span class="text-gray-900 font-bold" x-text="currentCourse?.code + '-' + currentCourse?.section_order"></span></h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Please update the course lecturer and assistant below</p>
                                </div>
                            </div>
                        </div>
        
                        <div class="mt-4">
                            <div>
                                <label for="lecturer" class="block text-sm font-medium text-gray-700">Select lecturer</label>
                                <select id="lecturer" x-model="currentCourse.lecturer.id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    <template x-for="lecturer in lecturers">
                                        <option :value="lecturer.id" x-text="`${lecturer.first_name} ${lecturer.last_name}`" :selected="lecturer.id == currentCourse.lecturer.id"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
        
                        <div class="mt-4 pb-4">
                            <div>
                                <label for="assistant" class="block text-sm font-medium text-gray-700">Select assistant</label>
                                <select id="assistant" x-model="currentCourse.assistant_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    <option value="">Select assistant (optional)</option>
                                    <template x-for="assistant in assistants">
                                        <option :value="assistant.id" x-text="`${assistant.first_name} ${assistant.last_name}`" :selected="assistant.id == currentCourse.assistant_id"></option>
                                    </template>
                                </select>                               
                            </div>
                        </div>

                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                            <button @click="submitEdit()" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-lime-500 text-base font-medium text-white hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400 sm:ml-3 sm:w-auto sm:text-sm">
                                <template x-if="loading">
                                    <div class="flex items-center">
                                      <svg aria-hidden="true" class="inline w-4 h-4 mr-2 text-gray-200 animate-spin _dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                                      </svg>
                                      Updating...
                                    </div>
                                  </template>
                                  <template x-if="!loading">
                                    <div class="flex items-center">
                                      @svg('icons/bookmark', '-ml-0.5 h-4 w-4')
                                      <span class="ml-1.5">Update</span>
                                    </div>
                                  </template>
                            </button>
                            <button x-on:click="showEditModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">Cancel</button>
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
        Alpine.store('courseAppointments', {{ Js::from($courseAppointments) }})
        Alpine.store('selectedLecturer', new Object())
    })
    function loadCourseAppointments(){
        return{
            showEditModal: false,
            currentCourse: {}, 
            lecturer: '', 
            assistant: '',
            searchLecturers: '',
            searchingLecturers: false,
            lecturers: @json($lecturers),
            selectedLecturer: null,
            searchAssistants: '',
            searchingAssistants: false,
            selectedAssistant: null,
            assistants: @json($lecturers),
            query: "",
            loading: false,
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
            openEditModal(course) {
                this.showEditModal = true;
                this.currentCourse = {
                    ...course,
                    lecturer_id: course.lecturer ? course.lecturer.id : null,
                    assistant_id: course.assistant ? course.assistant.id : null,
                };
            },
            submitEdit() {
                this.loading = true;
                const data = {
                    lecturer_id: this.currentCourse.lecturer.id,
                    assistant_id: this.currentCourse.assistant_id || null,
                };

                axios.post(`/course_appointment/${this.currentCourse.id}/update`, data)
                    .then(response => {
                        this.showEditModal = false;
                        this.loading = false;
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            background: '#e6ffe6',
                            title: response.data.title,
                            icon: response.data.status,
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
            },
            showAlertModal(){ 
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: 'This course <strong>cannot be deleted</strong> because there are students currently registered in it.',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                })
            },
        }
    }
</script>
@endpush
</x-layout>