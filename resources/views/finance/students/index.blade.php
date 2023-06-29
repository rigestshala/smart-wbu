<x-layout title="Students">
<div x-data="main()" x-cloak>
    <form class="flex items-center mb-3">
        <label for="simple-search" class="sr-only">Search</label>
        <div class="relative w-full">
            <div x-cloak x-show="loading" class="flex absolute inset-y-0 left-0 items-center pl-3">
                <svg aria-hidden="true" class="inline w-4 h-4 mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-red-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                </svg>
            </div>
            <div x-cloak x-show="!loading" class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
            </div>
            <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search" required>
        </div>
    </form>

    <div class="grid grid-cols-3 xl:grid-cols-6 gap-2 mb-3">
        <div class="col-span-3">
            <select id="program" name="program" x-model="filters.study_program_id" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Filter by study program ( All )</option>
                <template x-for="program in studyPrograms">
                    <option x-bind:value="program.id" x-bind:selected="program.id==filters.study_program_id" x-text="program.name"></option>
                </template>
            </select>
        </div>
        <div>
            <select id="program_type" name="program_type" x-model="filters.program_type" x-bind:disabled="filters.study_program_id!=null" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Program type ( All )</option>
                <option value="bachelor">Bachelor</option>
                <option value="master">Master</option>
            </select>
        </div>
        <div>
            <select id="status" name="status" x-model="filters.status" x-init="filters.status = $el.options[$el.selectedIndex || 1].value" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Status ( All )</option>
                <option value="ongoing">Ongoing</option>
                <option value="graduated">Graduated</option>
                <option value="terminated">Terminated</option>
                <option value="exchange">Exchange</option>
            </select>
        </div>
        <div>
            <select id="reg_year" name="reg_year" x-model="filters.reg_year" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Reg. year ( All )</option>
                @for ( $i = 2011; $i < \Carbon\Carbon::now()->year+1; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>
    
    <div id="students" class="mx-4 sm:mx-0">
        @include('finance.students.student-list')
    </div>





    
    <!--Right Sidebar-->
    <div x-show="openRightSidebar" class="relative z-10" role="dialog" aria-modal="true">
        <div x-show="openRightSidebar"
            x-transition:enter="transition ease-in-out duration-500"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in-out duration-500"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" 
            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity">
        </div>
        <div class="fixed inset-0 overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                    <div x-show="openRightSidebar"
                        x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
                        x-transition:enter-start="translate-x-full"
                        x-transition:enter-end="translate-x-0"
                        x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
                        x-transition:leave-start="translate-x-0"
                        x-transition:leave-end="translate-x-full" 
                        class="pointer-events-auto relative w-96">
                        <div x-show="openRightSidebar"
                                x-transition:enter="transition ease-in-out duration-500"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in-out duration-500"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="absolute left-0 top-0 -ml-8 flex pr-2 pt-4 sm:-ml-10 sm:pr-4">
                            <button @click="openRightSidebar=false" type="button" class="rounded-md text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-white">
                                <span class="sr-only">Close panel</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
            
                        <div x-show="openRightSidebar" 
                                x-transition:enter="transition ease-in-out duration-500"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in-out duration-500"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0" 
                                class="h-full overflow-y-auto bg-white p-8">
                            <div class="space-y-6 pb-2">
                                <div>
                                    <div class="aspect-h-12 aspect-w-10 block w-full overflow-hidden rounded-lg">
                                        <img :src="`https://bis.beder.edu.al/content/photos/students/orig/${selectedStudent.photo}`" alt="student photo" class="object-cover">
                                    </div>
                                    <div class="mt-4 flex items-start justify-between">
                                        <div>
                                            <h2 class="text-base font-semibold leading-6 text-gray-900" x-text="selectedStudent.first_name + ' ' + selectedStudent.last_name"><span class="sr-only">Details for </span></h2>
                                            <p class="text-sm font-medium text-gray-500" x-text="selectedStudent.email"></p>
                                        </div>
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700" x-text="selectedStudent.status"></span>
                                    </div>
                                </div>
                                <div x-data="{openInfo: false}">
                                    <button @click="openInfo=!openInfo" type="button" class="flex w-full border-b pb-2 items-start justify-between text-left text-gray-900" aria-controls="faq-0" aria-expanded="false">
                                        <span class="text-base font-semibold leading-7">Information</span>
                                        <span class="ml-6 flex h-7 items-center">
                                          <svg :hidden="openInfo==true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                          </svg>
                                          <svg :hidden="openInfo==false" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                                          </svg>
                                        </span>
                                    </button>
                                    <dl x-show="openInfo" x-collapse.duration.500ms class="mt-2 divide-y divide-gray-200 border-b border-gray-200">
                                        <div class="flex justify-between pb-2 text-sm font-medium">
                                        <dt class="text-gray-500">ID number</dt>
                                        <dd class="text-gray-900" x-text="selectedStudent.id_personal_number"></dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Reg date</dt>
                                        <dd class="text-gray-900" x-text="new Date(selectedStudent.reg_date).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })"></dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Gender</dt>
                                        <dd class="text-gray-900" x-text="selectedStudent.gender ? 'Male' : 'Female'"></dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Citizenship</dt>
                                        <dd class="text-gray-900" x-text="selectedStudentNationality.name"></dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Advisor</dt>
                                        <dd class="text-gray-900" x-text="selectedStudentAdvisor.title + '. ' + selectedStudentAdvisor.first_name+' '+selectedStudentAdvisor.last_name"></dd>
                                        </div>
                                    </dl>
                                </div>
                                <div x-data="{openScholarship: false}">
                                    <button @click="openScholarship=!openScholarship" type="button" class="flex w-full border-b pb-2 items-start justify-between text-left text-gray-900" aria-controls="faq-0" aria-expanded="false">
                                        <span class="text-base font-semibold leading-7">Scholarship</span>
                                        <span class="ml-6 flex h-7 items-center">
                                          <svg :hidden="openScholarship==true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                          </svg>
                                          <svg :hidden="openScholarship==false" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                                          </svg>
                                        </span>
                                    </button>
                                    <dl x-show="openScholarship" x-collapse.duration.500ms class="mt-2 divide-y divide-gray-200 border-b border-gray-200">
                                        <div class="flex justify-between pb-2 text-sm font-medium">
                                        <dt class="text-gray-500">Type</dt>
                                        <dd class="text-gray-900">Bursë Institucionale </dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Discount percent</dt>
                                        <dd class="text-gray-900">0.00</dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Discount amount</dt>
                                        <dd class="text-gray-900">0.00</dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Scholarship percent</dt>
                                        <dd class="text-gray-900">0.00</dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Scholarship Amount</dt>
                                        <dd class="text-gray-900">0.00</dd>
                                        </div>
                                    </dl>
                                </div>
                                <div x-data="{openAverage: false}">
                                    <button @click="openAverage=!openAverage" type="button" class="flex w-full border-b pb-2 items-start justify-between text-left text-gray-900" aria-controls="faq-0" aria-expanded="false">
                                        <span class="text-base font-semibold leading-7">Averages</span>
                                        <span class="ml-6 flex h-7 items-center">
                                          <svg :hidden="openAverage==true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                          </svg>
                                          <svg :hidden="openAverage==false" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                                          </svg>
                                        </span>
                                    </button>
                                    <dl x-show="openAverage" x-collapse.duration.500ms class="mt-2 divide-y divide-gray-200 border-b border-gray-200">
                                        <div class="flex justify-between pb-2 text-sm font-medium">
                                        <dt class="text-gray-500">CGPA</dt>
                                        <dd class="text-gray-900">3.98</dd>
                                        </div>
                                        <div class="flex justify-between py-2 text-sm font-medium">
                                        <dt class="text-gray-500">Last Update</dt>
                                        <dd class="text-gray-900">24.03.2023</dd>
                                        </div>
                                    </dl>
                                </div>
                                <template x-if="selectedStudent.status === 'ongoing'">
                                    <div>
                                        <h3 class="font-medium text-gray-900">Semester Information</h3>
                                        <ul role="list" class="mt-2 divide-y divide-gray-200 border-b border-t border-gray-200">

                                            <li class="flex items-center justify-between py-3">
                                                <p class="text-sm font-medium text-gray-900">Course registration</p>
                                                <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Registered</span>
                                            </li>
                                            <li class="flex items-center justify-between py-3">
                                                <p class="text-sm font-medium text-gray-900">Account status</p>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" x-on:click="changeAccountStatus($event, selectedStudent, selectedStudentAccountStatus)" x-bind:checked="selectedStudentAccountStatus" value="" class="sr-only peer">
                                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



  
  

@push('scripts')
<script>
    function main(){
        return {
            studyPrograms: {{ Js::from(\App\Models\StudyProgram::select('id', 'name')->get()) }},
            query: {{ Js::from($query) }} ?? "",
            filters: {{ Js::from($filters) }} ?? {'study_program_id': null, 'program_type': null, 'status': null, 'reg_year': null},
            sort: {first_name: null, last_name: null, reg_year: null},
            selectAll: false,
            openRightSidebar: false,
            selectedStudent: {},
            selectedStudentNationality: {},
            selectedStudentAdvisor: {},    
            selectedStudentAccountStatus: null,    
            loading: false,
            sortWays(){
                return this.sort.reg_year = this.sort.reg_year == 'asc' ? 'desc' : 'asc';
            },
            init() {
                this.$watch('query', val => this.search())
                this.$watch('filters', val => this.search()) 
                this.$watch('sort', val => this.search()) 
            },
            search(){
                const filters = Object.fromEntries(Object.entries(this.filters).map((v) => v[1] == 'all' ? [v[0], null] : [v[0], v[1]]))

                const filtersString = Object.entries(filters)
                        .filter(v => v[1] !== null)
                        .map(v => v[0] + ':' + v[1])
                        .join('|')
                this.loading = true
                axios.post('{{ route("finance.search.students") }}', {
                    query: this.query,
                    filters: filtersString,
                    sort: this.sort
                })
                .then((response) => {
                    this.loading = false;
                    history.pushState(null, '', `students?query=${this.query}&filters=${filtersString}`);
                    document.getElementById('students').innerHTML = response.data;
                })
                .catch((error) => {
                    console.error(error);
                    this.loading = false;
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        title: 'Error, Contact IT!',
                        icon: 'error',
                    });
                });
            },
            changeFinanceStatus(event, studentId) {
                const checked = event.target.checked;
                axios.post('/finance-status/{student}/update', {studentId })
                .then(response => {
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
                    this.checked = !this.checked;
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        title: error.response.data.message,
                        icon: 'error',
                    });
                });
            },
            toggleAllStudents(event, studentId) {
                const checked = !this.selectAll;

                const students = document.querySelectorAll('#students tbody input[type="checkbox"]');
                students.forEach((student) => {
                    student.checked = checked;
                });

                const studentIds = Array.from(students).map(student => student.dataset.studentId);

                axios.post('{{ route("students.update.multiple") }}', { studentIds, status: checked })
                .then(response => {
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
                    this.selectAll = !this.selectAll;
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        title: error.response.data.message,
                        icon: 'error',
                    });
                });
            },
            async changeAccountStatus(event, student, selectedStudentAccountStatus) {
                if (selectedStudentAccountStatus) {
                    event.preventDefault();
                    const { value: text } = await Swal.fire({
                        icon: 'warning',
                        title: `Suspend ${student.first_name} ${student.last_name}`,
                        input: 'textarea',
                        inputLabel: 'Write a message for the student being suspended.',
                        inputPlaceholder: 'Type your message here...',
                        inputAttributes: {
                            'aria-label': 'Type your message here'
                        },
                        showCancelButton: true,
                        inputValidator: (value) => {
                            if (!value) {
                                return 'Please enter a message.';
                            } else if (value.length < 4) {
                                return 'Message must be greater than three characters.';
                            }
                        }
                    });

                    if (text !== null && text !== undefined) {
                        axios.post('/finance/student/' + student.id + '/suspend', { suspensionMessage: text })
                        .then(response => {
                            this.openRightSidebar = false
                            location.reload()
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
                }else {
                    axios.post('/finance/student/' + student.id + '/suspend')
                    .then(response => {
                        this.openRightSidebar = false
                        location.reload()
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
            }
        }
    }
</script>
@endpush

</x-layout>
