<x-layout :title="'Add and Drop for ' . $student->fullName ">
<div x-data="main()">
    {{-- <span x-text="JSON.stringify(hasPermission)"></span> --}}

    @if($student->canRegister)
    <div class="flex p-4 mb-1 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 _dark:bg-gray-800 _dark:text-green-400 _dark:border-green-800" role="alert">
        <div>
                
            When assisting students who are repeating a course, please be aware of the following:<br/><br/>

            <ul class="list-disc list-inside">
                <li><strong>R</strong> (Repeat): The student is repeating the course with attendance required. They must attend all classes and complete all standard assessments (assignments, quizzes, exams, etc.).</li>
                <li><strong>R-ex</strong> (Repeat – Exempt from Attendance): The student is repeating the course but is exempt from attending classes. They are only required to complete:
                    <ul class="pl-6 list-arrow list-inside">
                        <li>- Midterm Exam – 40%</li>
                        <li>- Final Exam – 60%</li>
                    </ul>
                </li>
            </ul>
        <br/>
        ✅ Ensure the correct repeat type <strong>(R or R-ex)</strong> is selected based on the student’s eligibility and academic record.

        </div>
    </div>
    @endif

    <template x-if="addDropStatus == 'approved'">
        <div class="flex p-4 mb-1 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 _dark:bg-gray-800 _dark:text-green-400 _dark:border-green-800" role="alert">
            @svg('icons/check-solid-circle', 'h-5 w-5 text-green-400 mr-2')
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Success alert!</span> You have already approved the course list of this student. Course registration is successful.
            </div>
        </div>
    </template>
    <template x-if="addDropStatus == 'rejected'">
        <div class="flex p-4 mb-1 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">Warning alert!</span> You have rejected course list for this student. Wait until student sends updated course list again.
            </div>
        </div>
    </template>
    <template x-if="studentMessage?.message != null">
        <div class="flex p-4 mb-3 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 mr-2">
                <path fill-rule="evenodd" d="M12 2.25c-2.429 0-4.817.178-7.152.521C2.87 3.061 1.5 4.795 1.5 6.741v6.018c0 1.946 1.37 3.68 3.348 3.97.877.129 1.761.234 2.652.316V21a.75.75 0 001.28.53l4.184-4.183a.39.39 0 01.266-.112c2.006-.05 3.982-.22 5.922-.506 1.978-.29 3.348-2.023 3.348-3.97V6.741c0-1.947-1.37-3.68-3.348-3.97A49.145 49.145 0 0012 2.25zM8.25 8.625a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zm2.625 1.125a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875-1.125a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z" clip-rule="evenodd" />
            </svg>                   
            <div>
            <span>Message from student:</span> 
            <span class="relative mx-3 text-sm font-medium bg-white py-2 px-4 shadow rounded-xl" x-text="studentMessage.message"></span>
            <span class="text-xs" x-text="diffForHumans(studentMessage.created_at)"></span>
            </div>
        </div>
    </template>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <template x-if="addDropStatus == 'waiting'">
            <select x-on:change="addCourse()" name="location" x-model="selectedCourseId" class="mt-1 xl:max-w-xl block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                <template x-if="!selectedCourseId">
                    <option selected disabled>Select Course</option>
                </template>
                <template x-for="course in courses">
                    <option x-bind:value="course.id" x-text="course.code+'-'+course.section_order+' / '+course.name_en"></option>
                </template>
            </select>
        </template>
       </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <template x-if="addDropStatus == 'waiting'">
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <div class="flex gap-3">
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-2.5 rounded-lg _dark:bg-gray-700 _dark:text-green-400 border border-green-400" x-text="totalEcts + ' ECTS'"></span>
                    <button x-on:click="updateStatus('approved')" type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 sm:w-auto">
                        <span>@svg('icons/check-solid', 'h-5 w-5 mr-1')</span>
                        Approve
                    </button>
                    <button x-on:click="updateStatus('rejected')" type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:w-auto">
                        <span>@svg('icons/cross', 'h-5 w-5 mr-1')</span>
                        Reject
                    </button>
                </div>
            </div>
        </template>
      </div>
    </div>
    <div class="-mx-4 mt-4 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Name</th>
            <th scope="col" class="text-left text-sm font-semibold text-gray-900 lg:table-cell">Lecturer</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Ects</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Credit</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Repeat</th>
            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <template x-for="course in studentCourses">
                <tr>
                    <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                        <span x-text="course.code + '-' + course.section_order"></span>
                        <dl class="font-normal lg:hidden">
                            <dt class="sr-only">Name</dt>
                            <dd class="mt-1 truncate text-gray-700" x-text="course.name_en"></dd>
                            <dt class="sr-only sm:hidden">Lecturer</dt>
                            <dd class="mt-1 truncate text-gray-500 sm:hidden"
                                x-text="course.lecturer ? (course.lecturer.first_name + ' ' + course.lecturer.last_name + ', ' + course.lecturer.title) : 'No lecturer information'">
                            </dd>
                        </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.name_en"></td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell" x-text="course.lecturer.first_name +' '+ course.lecturer.last_name +', ' + course.lecturer.title"></td>
                    <td class="px-3 py-4 text-sm text-gray-500" x-text="course.ects"></td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.credit"></td>
                    <td>
                        <select class="mt-1 xl:max-w-xl block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
                            :disabled="courseRegistrationStatus != 'waiting'" x-bind:value="studentCourseRegistrationInstances.find(instance => instance.course_id == course.id).repeat_type" x-on:change="updateCourseRepeatType(course, $event)">
                            <option value="">-</option>
                            <option value="repeat">R</option>
                            <option value="repeat-exempt">R-ex</option>
                        </select>
                    </td>
                    <td class="py-2 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        <template x-if="!hasPermission">
                            <button disabled class="text-gray-400 p-0.5">
                                @svg('icons/trash', 'h-5 w-5')
                            </button>
                        </template>
                        <template x-if="hasPermission">
                            <button x-on:click="deleteCourse(course.id)" type="button" class="text-red-600 p-0.5 rounded-md hover:bg-red-600 hover:text-white">
                                @svg('icons/trash', 'h-5 w-5')
                            </button>
                        </template>
                    </td>
                </tr>
            </template>
          </tbody>
      </table>
    </div>
</div>
@push('scripts')
<script>
function main(){
    return{
        courses: {{ Js::from($courses) }}.sort((a, b) => {
            const [lettersA, numberA] = a.code.split(' ');
            const [lettersB, numberB] = b.code.split(' ');

            const numDiff = parseInt(numberA, 10) - parseInt(numberB, 10);
            if (numDiff !== 0) return numDiff; // sort by number first

            return lettersA.localeCompare(lettersB); // then by letters
        }),
        studentCourseRegistrationInstances: {{ Js::from($studentCourseRegistrationInstances) }},
        studentCourses: @json($studentCourses),
        hasPermission: @json($hasPermission),
        addDropStatus: @json($addDropStatus),
        studentMessage: @json($studentMessage),
        isAddDropSession: @json($isAddDropSession),
        totalEcts: @json($totalEcts),
        selectedCourseId: null,
        diffForHumans(date) {
                const dateObj = moment(date);
                const relativeTimeString = dateObj.fromNow();
                return relativeTimeString;
            },
        get selectedCourse(){
                return this.courses.find(course => course.id == this.selectedCourseId);
        },
        addCourse() {
            if (this.studentCourses.find(course => course.version_id == this.selectedCourse.version_id)) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    title: "This course is already added!",
                    icon: 'error',
                });
            } else {
                // Check if adding the new course exceeds the 45 ECTS limit
                const newTotalEcts = this.totalEcts + parseFloat(this.selectedCourse.ects);
                if (newTotalEcts > 45) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        title: "Exceeds 45 ECTS limit!",
                        icon: 'error',
                    });
                } else {
                    // Proceed to add the course
                    axios.post(`/advisor/course_add_drop/{{ $student->number }}/store_course`, {
                        course_id: this.selectedCourseId
                    })
                    .then(response => {
                        this.studentCourses = response.data.studentCourses;
                        console.log(response.data);
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            title: response.data.title,
                            icon: response.data.type,
                        });
                    })
                    .catch(error => {
                        console.log(error.response.data);
                    });
                }
            }
            this.selectedCourseId = null; // Reset selected course ID
        },
        deleteCourse(id) {
            axios.delete(`/advisor/course_add_drop/{{ $student->number }}/${id}`)
            .then(response => {
                this.studentCourses = response.data.studentCourses,
                this.updateTotalEcts();
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    title: response.data.title,
                    icon: response.data.type,
                })
            })
            .catch(error => {
                console.error(error);
            });
        },
        async updateStatus(status) {
            const { value: text } = await Swal.fire({
                icon: `${status === 'approved' ? 'warning' : 'error'}`,
                title: `${status === 'approved' ? 'Are you sure to approve?' : 'Are you sure to REJECT?'}`,
                html: `${status === 'approved' ? "<small>After your approval, you and student won't be able to change courses and attendance period of the student will start by your approval. If you want to approve click <strong>'Approve'</strong>, to cancel approval click <strong>'Cancel'</strong>.</small>" : "<small>After you reject, your student must change the list of courses and send it again.</small>"}`,
                input: 'textarea',
                inputPlaceholder: 'Type your message to student here...',
                showCancelButton: true,
                confirmButtonText: `${status === 'approved' ? 'Approve' : 'Reject'}`,
                inputValidator: (value) => {
                    if (value === '') {
                        return null;
                    }
                    return null;
                }
            });

            if (text != null) {
                axios.post(`/advisor/course_add_drop/{{ $student->number }}/store`, {
                    message: text, // Can be empty
                    newStatus: status
                })
                .then(response => {
                    this.hasPermission = false;
                    this.addDropStatus = status;
                    this.studentMessage = null;
                    Swal.fire({
                        position: 'center',
                        timer: 2000,
                        showConfirmButton: false,
                        title: response.data.title,
                        icon: response.data.type,
                    });
                })
                .catch(error => {
                    console.error(error);
                });
            }
        },
        updateCourseRepeatType(course, event) {
            axios.post(`/advisor/course_registration/{{ $student->number }}/${course.id}/update_course_repeat_type`, {
                repeat_type: event.target.value,
            })
            .then(response => {
                this.studentCourses = response.data.studentCourses;
                this.studentCourseRegistrationInstances = response.data.studentCourseRegistrationInstances;
                this.updateTotalEcts();
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    title: response.data.title,
                    icon: response.data.type,
                })
            })
            .catch(error => {
                console.error(error);
            });
       },
        updateTotalEcts() {
            this.totalEcts = this.studentCourses.reduce((total, course) => total + parseFloat(course.ects) || 0, 0);
        }
    }
}
</script>
@endpush
</x-layout>