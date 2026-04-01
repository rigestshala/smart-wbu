<x-card title="Transfer Courses">
    <div x-data="main()" x-cloak>
        {{-- <span x-text="JSON.stringify(existingTransferredCourses)"></span> --}}
        <div class="mt-8 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Nr</th>
                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Code</th>
                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Title</th>
                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Credit</th>
                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">ECTS</th>
                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Letter</th>
                                    <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Grade</th>
                                    <th scope="col" class="relative whitespace-nowrap py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">Delete</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <template x-if="existingTransferredCourses">
                                    <template x-for="(transferredCourse, index) in existingTransferredCourses" :key="index">
                                        <tr>
                                            <td class="hidden">
                                                <input type="text" hidden x-bind:name="`transferred_courses[${index}][version_id]`" x-bind:value="transferredCourse.course.version_id">
                                                <input type="text" hidden x-bind:name="`transferred_courses[${index}][grade_letter]`" x-bind:value="transferredCourse.grade_letter">
                                            </td>
                                            <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6" x-text="index+1"></td>
                                            <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900" x-text="transferredCourse.course.code"></td>
                                            <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900" x-text="transferredCourse.course.name_en"></td>
                                            <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500" x-text="transferredCourse.course.credit"></td>
                                            <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500" x-text="transferredCourse.course.ects"></td>
                                            <td class="whitespace-nowrap px-1 py-1 text-sm text-gray-500" x-text="transferredCourse.grade_letter"></td>
                                            <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500" x-text="transferredCourse.grade_over_ten == 0 ? '-' : Math.round(transferredCourse.grade_over_ten)"></td>
                                            <td class="relative whitespace-nowrap py-2 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-red-500 hover:text-red-600" x-on:click.prevent="removeExistingTransferredCourse(transferredCourse.course.id)">Delete</a>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                                <template x-for="(course, index) in transferredCourses" :key="index">
                                    <tr class="bg-yellow-100">
                                        <td class="hidden">
                                            <input type="text" hidden x-bind:name="`transferred_courses[${index + existingTransferredCoursesLength}][version_id]`" x-bind:value="course.course_id">
                                        </td>
                                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6" x-text="index + existingTransferredCoursesLength + 1"></td>
                                        <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900" x-text="course.code"></td>
                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900" x-text="course.name_en"></td>
                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500" x-text="course.credit"></td>
                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500" x-text="course.ects"></td>
                                        <td class="whitespace-nowrap px-1 py-1 text-sm text-gray-500">
                                            <select x-on:change="getPoints(course, $event)" x-bind:name="`transferred_courses[${index + existingTransferredCoursesLength}][grade_letter]`" autocomplete="off" class="max-w-lg block focus:ring-indigo-500 pl-2 py-0.5 pr-1 focus:border-indigo-500 w-full shadow-sm sm:max-w-xs sm:text-sm border-gray-300 rounded-md">
                                                @foreach ($letterGrades as $grade)
                                                    <option value="{{ $grade }}">{{ $grade }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500" x-text="course.grade_point || ''"></td>
                                        <td class="relative whitespace-nowrap py-2 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-red-500 hover:text-red-600" x-on:click.prevent="removeCourse(course.course_id)">Delete</a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-1 sm:mt-5 sm:col-span-2">
            <div class="flex items-center justify-start gap-2">
                <select x-model="selectedCourseId" x-on:change="addCourse" class="max-w-lg block focus:ring-indigo-500 focus:border-indigo-500 w-full shadow-sm sm:max-w-sm sm:text-sm border-gray-300 rounded-md">
                    <option value="">Add Course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                    @endforeach
                </select>
                <span x-show="errorMessage" class="text-red-500 font-semibold text-sm" x-text="errorMessage"></span>
            </div>
            {{-- <span x-text="JSON.stringify(selectedCourseId)"></span> --}}
        </div>
        
        @push('scripts')
        <script>
            function main(){
                return {
                    courses: {{ Js::from($courses) }},
                    selectedCourseId: null,
                    selectedGradeLetter: 'A',
                    studentId: {{ $student->id }},
                    existingTransferredCourses: {{ Js::from($existingTransferredCourses) }},
                    transferredCourses: [],
                    errorMessage: '',
                    get selectedCourse() {
                        return this.courses.find(course => course.id == this.selectedCourseId);
                    },
                    get existingTransferredCoursesLength() {
                        return this.existingTransferredCourses ? this.existingTransferredCourses.length : 0;
                    },
                    addCourse() {
                        if (this.selectedCourseId) {
                            if (this.transferredCourses.some(course => course.course_id === this.selectedCourseId) ||
                                this.existingTransferredCourses?.some(transferredCourse => transferredCourse.course.version_id == this.selectedCourseId)) {
                                this.errorMessage = 'Course has already been added !!!';
                                return;
                            }
                            this.errorMessage = '';
                            const newCourse = {
                                course_id: this.selectedCourseId,
                                code: this.selectedCourse?.code,
                                name: this.selectedCourse?.name,
                                credit: this.selectedCourse?.credit,
                                ects: this.selectedCourse?.ects,
                                grade_point: '100',
                            };
                            this.transferredCourses.push(newCourse);
                        }
                    },
                    removeCourse(course_id) {
                        this.transferredCourses = this.transferredCourses.filter(course => course.course_id !== course_id);
                        this.errorMessage = '';
                    },
                    removeExistingTransferredCourse(course_id) {
                        this.existingTransferredCourses = this.existingTransferredCourses.filter(course => course.course.id !== course_id);
                        this.errorMessage = '';
                    },
                    async getPoints(course, event) {
                        const gradeLetter = event.target.value;
                        if (gradeLetter) {
                            try {
                                const response = await axios.post('/get-points-from-letter', {
                                    student_id: this.studentId,
                                    grade_letter: gradeLetter
                                });
                                const gradeDetails = response.data.letterGrade;
                                const index = this.transferredCourses.findIndex(c => c.course_id === course.course_id);
                                if (index !== -1) {
                                    this.transferredCourses[index].grade_point = response.data.points;
                                }
                            } catch (error) {
                                console.error('Error fetching grade details:', error);
                                this.errorMessage = 'Failed to fetch grade details';
                            }
                        }
                    }
                }
            }
        </script>
        @endpush
    </div>
</x-card>
