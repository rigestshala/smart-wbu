@extends('components.admin_layout')
@section('section')
<div x-data="main()" x-cloak class="max-w-7xl mx-auto mt-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('additionals.index') }}" class="text-sm text-blue-600 hover:underline">Additionals</a>
    </div>
    <div class="max-w-3xl mx-auto bg-gray-100 w-full shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <label for="combobox" class="block text-sm font-medium text-gray-700">Select student</label>
        <div class="sm:flex items-center gap-4">
            <div class="relative mt-1 w-full">
                <input type="hidden" name="email" x-bind:value="selectedStudent?.email">
                <input 
                    @click.away="() => searching = false;"
                    @click="startSearch" x-model="search"
                    id="combobox" type="text" autocomplete="off" class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false"
                >
                <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
    
                <ul x-show="searching" 
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-90" class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
                    <template x-for="student in filteredStudents">
                        <li @click="selectStudent(student)"  class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 hover:cursor-pointer hover:text-white hover:bg-indigo-600" id="option-0" role="option" tabindex="-1">
                            <div class="flex items-center">
                                <span class="inline-block h-2 w-2 flex-shrink-0 rounded-full bg-green-400" aria-hidden="true"></span>
                                <span class="ml-3 truncate" x-text="student?.first_name + ' ' + student?.last_name + ' ' + '(' + student.study_program.type +  ')'"></span>
                            </div>
                        </li>
                    </template>
                    <template x-if="filteredStudents.length === 0">
                        <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 hover:cursor-pointer hover:text-white hover:bg-indigo-600" id="option-0" role="option" tabindex="-1">
                            <div class="flex items-center">
                                <span class="inline-block h-2 w-2 flex-shrink-0 rounded-full bg-gray-200" aria-hidden="true"></span>
                                <span class="ml-3 truncate">No ongoing student found</span>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    {{-- <span x-text="JSON.stringify(selectedCourseDefinitionVersionId)"></span> --}}
    {{-- {{ $students->count() }} --}}

    <!-- This example requires Tailwind CSS v2.0+ -->
    <template x-if="selectedStudent != null">
        <div class="max-w-3xl mx-auto bg-gray-100 shadow-lg overflow-hidden sm:rounded-lg">
            <div class="flex items-center">
                <div class="pl-6">
                    <img x-bind:src="`https://bis.beder.edu.al/content/photos/students/orig/${selectedStudent.photo}`" class="h-16 mx-auto max-w-full rounded">
                </div>
                <div class="px-4 py-5">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" x-text="selectedStudent.first_name + ' ' + selectedStudent.last_name"></h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500" x-text="selectedStudent.email"></p>
                </div>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-2 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Student no</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2" x-text="selectedStudent.number"></dd>
                </div>
                <div class="py-2 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Study program</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2" x-text="selectedStudent.study_program.name"></dd>
                </div>
                <div class="py-2 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="pt-2 text-sm font-medium text-gray-500">Additional exam for</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <div>
                            <select id="course" x-model="selectedCourseDefinitionVersionId" name="course" class="block w-full pl-3 pr-10 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="null">Select course</option>
                                <template x-for="course in selectedStudent.courses">
                                    <option x-bind:value="course.id" x-text="course.code + ' - ' + course.name"></option>
                                </template>
                            </select>
                        </div>
                    </dd>
                </div>
                <div class="py-2 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="pt-2 text-sm font-medium text-gray-500">Additional exam score type</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div>
                        <select id="location" name="location" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            <option selected>Normal</option>
                            {{-- <option>Special Letter</option> --}}
                        </select>
                    </div>
                </dd>
                </div>
                <div class="py-2 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="pt-2 text-sm font-medium text-gray-500">Additional exam score / 100</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div>
                        <select id="points" x-model="points" x-on:change="calculateLetterGrade()" name="points" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            <option value="null">Select points</option>
                            @for ($index=100; $index>-1; $index--)
                                <option>{{ $index }}</option>
                            @endfor
                        </select>
                    </div>
                </dd>
                </div>
                <div class="py-2 sm:py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="pt-1 text-sm font-bold text-gray-500">Additional exam grade</dt>
                <dd class="mt-1 text-lg text-gray-900 font-bold sm:mt-0 sm:col-span-2">
                    <template x-if="points == null">
                        <span>-</span>
                    </template>
                    <template x-if="calculatingGrade">
                        <svg aria-hidden="true" class="w-6 h-6 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600 mb-1" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                        </svg>
                    </template>
                    <span x-show="!calculatingGrade" x-text="selectedStudent.grade"></span>
                </dd>
                </div>
                <div class="sm:grid sm:grid-cols-1 sm:gap-4 w-full py-5 sm:py-6">
                    <div class="mx-1 sm:mx-6">
                        <button 
                            type="button" 
                            :disabled="cannotSubmit()" 
                            x-on:click="storeAdditional()" 
                            :class="{ 'bg-blue-500 hover:bg-blue-700 cursor-pointer': !cannotSubmit(), 'bg-blue-300 cursor-not-allowed': cannotSubmit() }" 
                            class="w-full text-white font-bold py-2 px-4 mt-2 sm:mt-0.5 rounded focus:outline-none focus:shadow-outline"
                        >
                            Save & Add this additional exam
                        </button>
                    </div>
                </div>
            </dl>
            </div>
        </div>
    </template>
</div>

@push('scripts')
<script>
    function main() {
        return {
            search: '',
            searching: false,
            selectedStudent: null,
            selectedCourseDefinitionVersionId: null,
            students: {{ Js::from($students) }},
            points: null,
            calculatingGrade: false,
            startSearch() {
                this.searching = true;
                if (this.selectedStudent) this.search = '';
            },
            selectStudent(student) {
                this.selectedStudent = student;
                this.searching = false;
                this.search = student ? (student.first_name + " " + student.last_name) : '';
                this.points = null;
                this.selectedStudent.grade = null;

                // Fetch courses for the selected student
                axios.post('/get-student-courses', { student_id: student.id })
                .then(response => {
                    this.selectedStudent.courses = response.data.courses;
                })
                .catch(error => {
                    console.error('Error fetching student courses:', error);
                });
            },
            get filteredStudents() {
                if (this.search == '') return this.students;
                else if (this.selectedStudent !== null && this.search == this.selectedStudent.first_name) return this.students;

                return this.students.filter(student => {
                    const first_name = student ? student.first_name.toLowerCase() : '';
                    const last_name = student ? student.last_name.toLowerCase() : '';

                    const search = this.search.toLowerCase();
                    const fullname = first_name + " " + last_name;
                    return fullname.indexOf(search) != -1;
                });
            },
            calculateLetterGrade() {
                this.calculatingGrade = true;
                axios.post('/get-letter-grade', {
                    student_id: this.selectedStudent.id,
                    points: this.points
                })
                .then(response => {
                    this.calculatingGrade = false;
                    this.selectedStudent.grade = response.data.letterGrade;
                })
                .catch(error => {
                    console.error('Error fetching letter grade:', error);
                });
            },
            storeAdditional() {
                axios.post('{{ route('additionals.store') }}', {
                    student_id: this.selectedStudent.id,
                    course_version_id: this.selectedCourseDefinitionVersionId,
                    points: this.points
                })
                .then(response => {
                    this.points = null;
                    this.selectedStudent.grade = null;
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.data.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to store additional exam grade',
                    });
                });
            },
            cannotSubmit() {
                return (!this.selectedCourseDefinitionVersionId || !this.points) || (this.selectedCourseDefinitionVersionId == "null" || this.points == "null") ;
            }
        }
    }
</script>
@endpush
@endsection