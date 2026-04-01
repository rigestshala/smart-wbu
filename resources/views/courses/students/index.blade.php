<x-layout>
<div x-data="main()" x-cloak>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-lg font-semibold leading-6 text-gray-900">Students</h1>
            <p class="mb-1.5 text-sm text-gray-700">
                <span class="hidden sm:inline">A list of all the students in </span>
                <strong>{{ $course->translatedName }}</strong>.
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if ($uniqueStudyPrograms->count() > 1)
            <div class="sm:flex items-center gap-2">
                <template x-if="loading">
                    <div class="">
                        <svg aria-hidden="true" class="w-6 h-6 text-gray-200 animate-spin _dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                        </svg>
                    </div>
                </template>
                <div class="mt-2 mb-3.5 sm:mb-0 sm:mt-0 sm:flex-none">
                    <div>
                        <select id="program" x-model="program" x-on:change="showStudentsByProgram" name="program" class="block w-64 rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                            <option value="null">Filter by program (All)</option>
                            @foreach ($uniqueStudyPrograms as $program)
                                <option value="{{ $program->id }}">{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif
            
            
            
            <div x-data="{ isOpen: false }" class="text-right mb-2 sm:mb-0">
                
                {{--
                <div class="relative inline-block">
                  <div>
                    <button @click="isOpen = !isOpen" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                     Quick</span> links
                      <svg x-show="!isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                      </svg>
                      <svg x-show="isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 8.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4z" clip-rule="evenodd" />
                      </svg>
                    </button>
                  </div>
                
                  <!-- Dropdown menu -->
                  <div x-show="isOpen" @click.away="isOpen = false" class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                    <div class="py-1" role="none">
                      <a href="{{ route('course.syllabus.show', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Syllabus</a>
                      <a href="{{ route('course.evaluation.show', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Evaluation</a>
                      <a href="{{ route('course.attendance.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Attendance</a>
                      <a href="{{ route('course.exam.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Exams</a>
                      <a href="{{ route('course.grade.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a>
                    </div>
                  </div>
                </div>
                --}}
            </div>
        </div>
    </div>
    <div class="flex flex-col">

              <div class="flex items-center p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <span class="sr-only">Info</span>
                <div>
                <span class="font-medium">Info!</span> Each student's displayed attendance represents the <u>highest possible</u> attendance they can currently have based on the records in the system.
                </div>
            </div>
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">No</th>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name & Email</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student No.</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Attendance</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reg. Date</th>
                                <th scope="col" class="relative pl-3">
                                    <button type="button" @click="copyStudentEmails()" class="rounded bg-blue-600 px-2 py-1 text-xs font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Copy Emails</button>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($students->sortBy(['first_name', 'last_name']) as $key => $student)
                                <tr>
                                    <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $loop->iteration }}</span>
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-2">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0">
                                                @if ($student->photo)
                                                    <img class="rounded user-image hover:cursor-pointer" src="https://smart.wbu.edu.al/content/photos/students/mid/{{ $student->photo }}" alt="">
                                                @else
                                                    <svg fill="currentColor" viewBox="0 0 24 24" class="h-12 w-10 rounded text-gray-50 bg-blue-200">
                                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-gray-900"> {{ $student->first_name }} {{ $student->last_name }}</div>
                                                <div class="text-gray-500">{{ $student->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->number }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <div class="text-gray-900">{{ $student->studyProgram->truncated_name }}</div>
                                        <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                            @if($student->hasSufficientAttendance($course)) 
                                                bg-green-100 text-green-800 
                                            @else
                                                bg-red-100 text-red-800
                                            @endif">
                                            {{ $student->getAttendancePercent($course) }} %
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->reg_date->year }}</td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <button type="button" 
                                            @click='() => {
                                                showModal=true; 
                                                student = @json($student); 
                                                studentAdvisor= @json($student->advisor?->personnel); 
                                                studentCitizenship= @json($student->nationality?->name)
                                            }'
                                            class="text-indigo-600 font-medium hover:text-indigo-900">
                                            Details
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal-->
    <div x-show="showModal" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <!-- This element is to trick the browser into centering the modal contents. -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showModal"
                @click.away ="showModal = false" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div class="bg-white overflow-hidden">
                    <div class="flex justify-center bg-red-800 py-4 rounded-lg">
                        <template x-if="student?.data?.photo">
                            <img class="rounded" x-bind:src="`https://smart.wbu.edu.al/content/photos/students/mid/${student.data.photo}`" alt="">
                        </template>
                        <template x-if="!student?.data?.photo">
                            <svg fill="currentColor" viewBox="0 0 24 24" class="h-12 w-10 rounded text-gray-50 bg-blue-200">
                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </template> 
                    </div>
                    <div class="px-2 py-3 sm:py-5">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" x-text="student.first_name +' '+ student.last_name"></h3>
                    <p class="max-w-2xl text-sm text-gray-500" x-text="student.email"></p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-3 sm:p-0">
                    <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Gender</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="student.gender == true ? 'Male' : 'Female'"></dd>
                        </div>
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Citizenship</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="studentCitizenship"></dd>
                        </div>
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Registration Date</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="new Date(student.reg_date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})"></dd>
                        </div>
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Advisor</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="studentAdvisor.first_name+' '+studentAdvisor.last_name + ', '+studentAdvisor.title"></dd>
                        </div>
                    </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
        <script>
            function main(){
                return { 
                    showModal: false, 
                    student: {}, 
                    studentAdvisor: {}, 
                    studentCitizenship: null,
                    students: @json($students),
                    course: @json($course),
                    program: {{ $studyProgram ? $studyProgram->id : 'null' }},
                    loading: false,
                    copyStudentEmails() {
                        // Extract emails from the students data
                        const emails = this.students.map(student => student.email).join(', ');
    
                        // Create a temporary textarea element
                        const textarea = document.createElement('textarea');
                        textarea.value = emails;
                        document.body.appendChild(textarea);
    
                        // Select the text in the textarea
                        textarea.select();
                        document.execCommand('copy');
    
                        // Remove the temporary textarea
                        document.body.removeChild(textarea);
    
                        // Provide some visual feedback
                        Swal.fire({
                            title: "Emails copied successfully",
                            text: "You can now paste them in your email inbox and send an email to all students of this course.",
                            icon: "success"
                        });
                    },
                    showStudentsByProgram() {
                        this.loading = true;
                        const newUrl = this.program === 'null'
                            ? `/course/${this.course.id}/students`
                            : `/course/${this.course.id}/students/${this.program}`;
                        window.location.href = newUrl;
                    }
                }
            }
        </script>
    @endpush
</div>
</x-layout>