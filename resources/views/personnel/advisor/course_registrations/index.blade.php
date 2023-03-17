<x-layout title="Course Registration">
<div x-data="main()">
    {{-- <span x-text="JSON.stringify(hasPermission)"></span> --}}
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <template x-if="!hasPermission">
            <select x-on:change="addCourse()" name="location" x-model="selectedCourseId" class="mt-1 xl:max-w-xl block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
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
            <button type="button" disabled class="inline-flex items-center justify-center rounded-md border border-transparent bg-amber-500 px-4 py-2 text-sm font-medium text-white shadow-sm sm:w-auto">
                <span>@svg('icons/clock', 'h-5 w-5 mr-1')</span>
                Waiting Approval
            </button>
        </template>
        <template x-if="!hasPermission">
            <button x-on:click="sendToAdvisor()" type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:ring-offset-2 sm:w-auto">
                <span>@svg('icons/airplane', 'h-5 w-5 mr-1')</span>
                Send to Advisor
            </button>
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
                        <template x-if="hasPermission">
                            <button disabled class="text-gray-400 p-0.5">
                                @svg('icons/trash', 'h-5 w-5')
                            </button>
                        </template>
                        <template x-if="!hasPermission">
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
       selectedCourseId: null,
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
                })
            } else {
                axios.post('course_registration/store_course', {
                    course_id: this.selectedCourseId
                })
                .then(response => {
                    this.studentCourses = response.data.studentCourses,
                    console.log(response.data),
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
                    console.log(error.response.data)
                })
            }
            this.selectedCourseId = null;
        },
        deleteCourse(id) {
            axios.delete(`course_registration/${id}`)
            .then(response => {
                this.studentCourses = response.data.studentCourses,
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
            const { value: text } = await Swal.fire({
                input: 'textarea',
                title: 'Send to Advisor!',
                html: "<div style='text-align:left; font-size:0.7rem; background-color:#fde68a; padding:10px; margin-bottom:2px;'>After sending your course list to your advisor, your advisor will review your course list. <br> If he/she approves it, <span style='font-weight:bold;'> you won't be able to change it again.</span></div>" +
                    "<div style='text-align:left; font-size:0.7rem; background-color:#fde68a; padding:10px;'>You have to get approval of your advisor before the course registration period ends. <br> <span style='font-weight:bold;'> So, please follow your e-mail notifications.</span></div>",
                inputPlaceholder: 'Type your message to advisor here...',
                inputAttributes: {
                    'required': true,
                },
                showCancelButton: true,
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter a message.';
                    }
                }
            })
            if (text != null) {
                axios.post("{{ route('course.registration.store') }}", {
                        message: text
                })
                .then(response => {
                    this.hasPermission = true,
                    Swal.fire({
                        position: 'center',
                        timer: 2000,
                        showConfirmButton: false,
                        title: response.data.title,
                        icon: response.data.type,
                    })
                })
                .catch(error => {
                    console.error(error);
                });
            }
        }
    }
}
</script>
@endpush
</x-layout>