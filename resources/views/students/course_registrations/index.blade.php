<x-layout title="Course Registration">
@if(!empty($alertMessages))
<div class="bg-red-200 rounded-lg border-l-4 border-red-400 p-4">
    <div class="flex">
        <div class="flex-shrink-0">
            <!-- Heroicon name: solid/exclamation -->
            <svg class="h-6 w-6 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
        </div>
        <ul class="ml-6 sm:ml-8 list-disc">
        @foreach ($alertMessages as $message)
            <li class="text-sm sm:text-base font-medium text-red-700">
                {{ $message["message"] }}
            </li>
        @endforeach
        </ul>
    </div>
</div>
@else
<div x-data="main()">
    <template x-if="courseRegistrationStatus == 'waiting'">
        <div class="flex items-center p-4 mb-1 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">Info alert!</span> You have sent your course list to advisor. Wait for your advisor response.
            </div>
        </div>
    </template>
    <template x-if="courseRegistrationStatus == 'approved'">
        <div class="flex p-4 mb-2 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800" role="alert">
            @svg('icons/check-solid-circle', 'h-5 w-5 text-green-400 mr-2')
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Success alert!</span> Your advisor has approved your course list. Course registration is successful.
            </div>
        </div>
    </template>
    <template x-if="courseRegistrationStatus == 'rejected'">
        <div class="flex p-4 mb-2 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">Danger alert!</span> Your advisor has rejected your course list. Change a few things up and try submitting again.
            </div>
        </div>
    </template>
    <template x-if="advisorMessage?.message">
        <div class="flex items-center p-4 mb-2 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 mr-2 hidden sm:inline">
                <path fill-rule="evenodd" d="M12 2.25c-2.429 0-4.817.178-7.152.521C2.87 3.061 1.5 4.795 1.5 6.741v6.018c0 1.946 1.37 3.68 3.348 3.97.877.129 1.761.234 2.652.316V21a.75.75 0 001.28.53l4.184-4.183a.39.39 0 01.266-.112c2.006-.05 3.982-.22 5.922-.506 1.978-.29 3.348-2.023 3.348-3.97V6.741c0-1.947-1.37-3.68-3.348-3.97A49.145 49.145 0 0012 2.25zM8.25 8.625a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zm2.625 1.125a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875-1.125a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z" clip-rule="evenodd" />
            </svg>   
            <span class="sr-only">Info</span>
            <div>
                <span>Message from advisor:</span> 
                <span class="block sm:inline font-medium italic" x-text='`"${advisorMessage.message}"`'></span>
                <span class="bg-blue-100 text-blue-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-blue-400 border border-blue-400">
                    <svg class="w-2.5 h-2.5 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                    </svg>
                    <span x-text="diffForHumans(advisorMessage.created_at)"></span>
                </span>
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
       <template x-if="hasPermission">
            <div class="flex items-center justify-between sm:justify-center gap-2 mt-2 sm:mt-0">
                <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-2.5 rounded-lg dark:bg-gray-700 dark:text-green-400 border border-green-400" x-text="totalEcts + ' ECTS'"></span>
                <div class="sm:flex-none">
                    <button x-on:click="sendToAdvisor()" type="button" class="inline-flex items-center px-4 py-2 text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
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
    {{-- <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Name</th>
            <th scope="col" class="text-left text-sm font-semibold text-gray-900 lg:table-cell">Lecturer</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Ects</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Credit</th>
            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            <template x-for="course in studentCourses">
                <tr>
                    <td class="w-1/3 sm:w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6" x-text="course.code +'-'+ course.section_order"></td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell" x-text="course.name"></td>
                    <td class="text-sm text-gray-500 lg:table-cell" x-text="course.lecturer.first_name +' '+ course.lecturer.last_name +', ' + course.lecturer.title"></td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.ects"></td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.credit"></td>
                    <td class="py-4 pl-3 pr-4 text-right text-sm font-medium">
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
    </div> --}}
    <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
        <table class="min-w-full divide-y divide-gray-300">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
              <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name</th>
              <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Lecturer</th>
              <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Ects</th>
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
                            <dd class="mt-1 truncate text-gray-700" x-text="course.name"></dd>
                            <dt class="sr-only sm:hidden">Lecturer</dt>
                            <dd class="mt-1 truncate text-gray-500 sm:hidden"
                                x-text="course.lecturer ? (course.lecturer.first_name + ' ' + course.lecturer.last_name + ', ' + course.lecturer.title) : 'No lecturer information'">
                            </dd>
                        </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell" x-text="course.name"></td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell" x-text="course.lecturer.first_name +' '+ course.lecturer.last_name +', ' + course.lecturer.title"></td>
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

@push('scripts')
<script>
function main(){
    return{
       courses: {{ Js::from($courses) }},
       studentCourses: {{ Js::from($studentCourses) }},
       hasPermission: {{ Js::from($hasPermission) }},
       courseRegistrationStatus: {{ Js::from($courseRegistrationStatus) }},
       advisorMessage: {{ Js::from($advisorMessage) }},
       selectedCourseId: null,
       totalEcts: {{ Js::from($totalEcts) }},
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
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    title: "This course is already added!",
                    icon: 'error',
                })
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
                    axios.post("{{ route('course.registration.storeCourse') }}", {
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
            axios.delete(`course_registration/${id}`)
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
        async sendToAdvisor() {
            const { value: text, isConfirmed } = await Swal.fire({
                input: 'textarea',
                title: 'Send to Advisor!',
                html: "<div style='text-align:left; font-size:0.7rem; background-color:#fde68a; padding:10px; margin-bottom:2px;'>After sending your course list to your advisor, your advisor will review your course list. <br> If he/she approves it, <span style='font-weight:bold;'> you won't be able to change it again.</span></div>" +
                    "<div style='text-align:left; font-size:0.7rem; background-color:#fde68a; padding:10px;'>You have to get approval of your advisor before the course registration period ends. <br> <span style='font-weight:bold;'> So, please follow your e-mail notifications.</span></div>",
                inputPlaceholder: 'Type your message to advisor here (optional)...',
                showCancelButton: true,
                confirmButtonText: "Send",
                reverseButtons: true,
                inputValidator: (value) => {
                    if (value === null) {
                        return null; // Allow null value (optional message)
                    }
                    return null; // Valid input
                }
            });

            if (isConfirmed) {
                // Proceed only if the confirm button is clicked
                axios.post("{{ route('course.registration.store') }}", {
                        message: text || '' // Send an empty string if no message is provided
                })
                .then(response => {
                    this.hasPermission = false;
                    this.courseRegistrationStatus = 'waiting';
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
        updateTotalEcts() {
            this.totalEcts = this.studentCourses.reduce((total, course) => total + parseFloat(course.ects) || 0, 0);
        }
    }
}
</script>
@endpush
@endif
</x-layout>