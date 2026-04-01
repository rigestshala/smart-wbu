<x-layout title="Add and Drop">
<div x-data="main()" x-init="console.log(main())">
    {{-- <span x-text="JSON.stringify(hasFinishedCourseReg)"></span> --}}
    <template x-if="!hasFinishedCourseReg">
        <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-100 _dark:bg-gray-800 _dark:text-red-400 _dark:border-red-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">Info alert!</span> Your course registration is not valid. You cannot proceed to add and drop. Please contact to your advisor! Your advisor email: <span class="font-medium">{{ Auth::user()->person->advisor?->personnel?->email }} </span>
            </div>
        </div>
    </template>
    <template x-if="hasFinishedCourseReg">
        <div>
            @if (auth()->user()->person->has_add_and_drop_period)
                <div class="flex p-4 mb-3 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div>
                        <span class="font-medium">Warning alert!</span> You are in the add & drop period. In this period, making changes in your course list is optional. If you make any change, you must send the list to your advisor for approval.
                    </div>
                </div>
            @endif
            <template x-if="addDropStatus == 'waiting'">
                <div class="flex p-4 mb-1 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div>
                    <span class="font-medium">Warning alert!</span> You have sent your course list to advisor. Wait for your advisor response.
                    </div>
                </div>
            </template>
            <template x-if="addDropStatus == 'approved' && !showAddDropSessionAlert()">
                <div class="flex p-4 mb-3 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 _dark:bg-gray-800 _dark:text-green-400 _dark:border-green-800" role="alert">
                    @svg('icons/check-solid-circle', 'h-5 w-5 text-green-400 mr-2')
                    <span class="sr-only">Info</span>
                    <div>
                        <span class="font-medium">Success alert!</span> Your advisor has approved your course list. Course registration is successful.
                    </div>
                </div>
            </template>
            <template x-if="addDropStatus == 'rejected'">
                <div class="flex p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 _dark:bg-gray-800 _dark:text-red-400 _dark:border-red-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div>
                    <span class="font-medium">Info alert!</span> Your advisor has rejected your course list. Change a few things up and try submitting again.
                    </div>
                </div>
            </template>
            <template x-if="advisorMessage?.message != null">
                <div class="flex p-4 mb-3 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 mr-2">
                        <path fill-rule="evenodd" d="M12 2.25c-2.429 0-4.817.178-7.152.521C2.87 3.061 1.5 4.795 1.5 6.741v6.018c0 1.946 1.37 3.68 3.348 3.97.877.129 1.761.234 2.652.316V21a.75.75 0 001.28.53l4.184-4.183a.39.39 0 01.266-.112c2.006-.05 3.982-.22 5.922-.506 1.978-.29 3.348-2.023 3.348-3.97V6.741c0-1.947-1.37-3.68-3.348-3.97A49.145 49.145 0 0012 2.25zM8.25 8.625a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zm2.625 1.125a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875-1.125a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z" clip-rule="evenodd" />
                    </svg>                   
                    <div>
                    <span>Message from advisor:</span> 
                    <span class="relative mx-3 text-sm font-medium bg-white py-2 px-4 shadow rounded-xl" x-text="advisorMessage.message"></span>
                    <span class="text-xs" x-text="diffForHumans(advisorMessage.created_at)"></span>
                    </div>
                </div>
            </template>
            <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <template x-if="hasPermission">
                    <select x-on:change="addCourse()" name="location" x-model="selectedCourseId" class="xl:max-w-xl block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <template x-if="!selectedCourseId">
                          <option selected disabled>Select Course</option>
                        </template>
                        <template x-for="course in courses">
                          <option x-bind:value="course.id" x-text="course.code+'-'+course.section_order+' / '+course.name"></option>
                        </template>
                    </select>
                </template>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <template x-if="hasPermission">
                    <div class="flex items-center justify-between sm:justify-center gap-2 mt-2 sm:mt-0">
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-2.5 rounded-lg _dark:bg-gray-700 _dark:text-green-400 border border-green-400" x-text="totalEcts + ' ECTS'"></span>
                        <div class="sm:flex-none">
                            <button x-on:click="sendToAdvisor()" type="button" class="inline-flex items-center px-4 py-2 text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-1 mr-2 h-5 w-5">
                                    <path fill-rule="evenodd" d="M9.315 7.584C12.195 3.883 16.695 1.5 21.75 1.5a.75.75 0 0 1 .75.75c0 5.056-2.383 9.555-6.084 12.436A6.75 6.75 0 0 1 9.75 22.5a.75.75 0 0 1-.75-.75v-4.131A15.838 15.838 0 0 1 6.382 15H2.25a.75.75 0 0 1-.75-.75 6.75 6.75 0 0 1 7.815-6.666ZM15 6.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z" clip-rule="evenodd" />
                                    <path d="M5.26 17.242a.75.75 0 1 0-.897-1.203 5.243 5.243 0 0 0-2.05 5.022.75.75 0 0 0 .625.627 5.243 5.243 0 0 0 5.022-2.051.75.75 0 1 0-1.202-.897 3.744 3.744 0 0 1-3.008 1.51c0-1.23.592-2.323 1.51-3.008Z" />
                                </svg>
                                Send to Advisor
                            </button>
                        </div>
                    </div>
                </template>
            </div>
            </div>
            <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                  <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
                      <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name</th>
                      <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Lecturer</th>
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">ECTS</th>
                      <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Credit</th>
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
                                        x-text="course.lecturer ? (course.lecturer?.first_name + ' ' + course.lecturer?.last_name + ', ' + course.lecturer?.title) : 'No lecturer information'">
                                    </dd>
                                </dl>
                            </td>
                            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.name_en"></td>
                            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell" x-text="course.lecturer?.first_name +' '+ course.lecturer?.last_name +', ' + course.lecturer?.title"></td>
                            <td class="px-3 py-4 text-sm text-gray-500" x-text="course.ects"></td>
                            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.credit"></td>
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
    </template>
</div>
@push('scripts')
<script>
function main(){
    return{
        courses: @json($courses),
        studentCourses: @json($studentCourses),
        hasPermission: @json($hasPermission),
        addDropStatus: @json($addDropStatus),
        advisorMessage: @json($advisorMessage),
        isAddDropSession: @json($isAddDropSession),
        hasFinishedCourseReg: @json($hasFinishedCourseReg),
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
            // Check if the course is already added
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
                    axios.post("{{ route('course.addDrop.storeCourse') }}", {
                        course_id: this.selectedCourseId
                    })
                    .then(response => {
                        this.studentCourses = response.data.studentCourses;
                        this.updateTotalEcts();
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
            this.selectedCourseId = null;
        },
        deleteCourse(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "If you continue, you must send the course list to the advisor.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.delete(`course_registration/${id}`)
                    .then(response => {
                        this.studentCourses = response.data.studentCourses;
                        this.updateTotalEcts();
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
                        console.error(error);
                    });
                }
            });
        },
        async sendToAdvisor() {
            const { value: text, isConfirmed } = await Swal.fire({
                input: 'textarea',
                title: 'Send to Advisor!',
                html: "<div style='text-align:left; font-size:0.7rem; background-color:#fde68a; padding:10px; margin-bottom:2px;'>After sending your course list to your advisor, your advisor will review your course list. <br> If he/she approves it, <span style='font-weight:bold;'> you won't be able to change it again.</span></div>" +
                    "<div style='text-align:left; font-size:0.7rem; background-color:#fde68a; padding:10px;'>You have to get approval of your advisor before the course registration period ends. <br> <span style='font-weight:bold;'> So, please follow your e-mail notifications.</span></div>",
                inputPlaceholder: 'Type your message to advisor here (optional)...',
                showCancelButton: true,
                inputValidator: (value) => {
                    if (value === '') {
                        return null;
                    }
                    return null;
                }
            });

            if (isConfirmed) {
                axios.post("{{ route('course.addDrop.store') }}", {
                    message: text || '' // Send an empty string if no message is provided
                })
                .then(response => {
                    this.hasPermission = false;
                    this.addDropStatus = 'waiting';
                    this.advisorMessage = null;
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
        showAddDropSessionAlert() {
            if (this.addDropStatus == 'waiting' ||
                this.addDropStatus == 'approved' ||
                this.addDropStatus == 'rejected') {
                return false;
            }
            return this.isAddDropSession;
        },
        updateTotalEcts() {
            this.totalEcts = this.studentCourses.reduce((total, course) => total + parseFloat(course.ects) || 0, 0);
        }
    }
}
</script>
@endpush
</x-layout>