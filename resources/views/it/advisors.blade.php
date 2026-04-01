
<x-layout>
    <div x-data="setupPrograms()">
        <div class="flex flex-col sm:flex-row items-center gap-4 mt-4">
            <div class="w-full sm:basis-3/4">
                <label for="combobox" class="block text-sm font-medium text-gray-700">Select study program </label>
                <div class="relative mt-1">
                    <input type="hidden" name="program_id" x-bind:value="$store.selectedProgram?.id">
                    <input 
                        @click.away="() => searching = false;"
                        @click="startSearch"
                        x-model="search" placeholder="Select program" id="combobox" type="text" autocomplete="off" class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                    <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                        @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                    </button>
                
                    <ul x-show="searching" class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
                    <template x-for="program in filteredPrograms">
                        <li class="relative group hover:text-white hover:cursor-pointer border-b hover:bg-indigo-600 select-none py-2 pl-3 pr-9 text-gray-900 active:text-white active:bg-indigo-600" id="option-0" role="option" tabindex="-1"
                            @click="selectProgram(program)">
                            <span x-bind:class="$store.selectedProgram?.id == program.id ? 'ml-3 truncate font-semibold' :  'ml-3 truncate'" x-text="program.name"></span>
                            <template x-if="program.students_without_advisor > 0">
                                <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded group-hover:bg-gray-700 group-hover:text-red-400 border border-red-400" x-text="program.students_without_advisor+ ' '+ 'missing'"></span>
                            </template>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600" x-show="$store.selectedProgram?.name == program.name">
                                @svg('icons/check-solid', 'h-5 w-5 group-hover:text-white')
                            </span>
                        </li>
                    </template>
                    </ul>
                </div>
            </div>
            <div id="studentYears" class="w-full sm:basis-1/4"></div>
        </div>
    </div>

    <div x-data="setupStudents()">
        <template x-teleport="#studentYears">
            <div>
                <label for="years" class="block mb-1 text-sm font-medium text-gray-900 _dark:text-gray-400">Filter students by year</label>
                <select id="years" class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm"
                    x-model="selectedFilterYear">
                    <option selected disabled>Choose a year</option>
                    <option selected value="all">All Years</option>
                    <template x-for="year in availableYears">
                        <option x-bind:value="year" x-text="year"></option>
                    </template>
                </select>
            </div>
        </template>

        <div class="sm:flex sm:items-center mt-4">
            <div class="sm:flex-auto">
                <h1 class="hidden sm:block text-xl font-semibold text-gray-900">Students</h1>
                <p class="hidden sm:block text-sm text-gray-700">A list of all the students including their name and email.</p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <button @click="submit" type="button" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Update All</button>
            </div>
        </div>

        <div class="mt-2 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                                    <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Program</th>
                                    <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Year</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Advisor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <template x-if="!$store.selectedProgram">
                                    <tr>
                                        <td colspan="5" class="py-64 bg-yellow-100">
                                            <div class="rounded-md bg-yellow-100 p-4">
                                                <div class="flex">
                                                  <div class="flex-shrink-0">
                                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                      <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                                    </svg>
                                                  </div>
                                                  <div class="ml-3">
                                                    <h3 class="text-sm font-medium text-yellow-800">Please select a study program to continue.</h3>
                                                  </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="loading">
                                    <template x-for="i in 10">
                                        <tr class="animate-pulse blur-sm">
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0">
                                                    <div class="h-10 w-10 rounded-full bg-slate-200"></div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="font-medium text-gray-900">Student Name</div>
                                                    <div class="text-gray-500">lindsay.walton@example.com</div>
                                                </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <div class="text-gray-900">Study Program Name</div>
                                                <div class="text-gray-500">Department Name</div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">2022</span>
                                            </td>
                                            <td><input class="shadow-lg appearance-none border rounded w-full py-2 px-3"></td>
                                        </tr>
                                    </template>
                                </template>
                            
                                <template x-if="!loading">
                                    <template x-for="student in filteredStudents">
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <div class="flex items-center">
                                                    <div class="h-10 w-10 flex-shrink-0">
                                                        <img class="h-10 rounded" x-bind:src="`https://smart.wbu.edu.al/content/photos/students/mid/${student.photo}`" alt="">
                                                    </div>
                                                    <div class="ml-2">
                                                        <div class="font-medium text-gray-900" x-text="student?.fullname"></div>
                                                        <div class="text-gray-500" x-text="student?.email"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">
                                                <div class="text-gray-900" x-text="$store.selectedProgram?.name"></div>
                                                <div class="text-gray-500" x-text="$store.selectedProgram?.department.name"></div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 hidden sm:table-cell py-4 text-sm text-gray-500">
                                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800" x-text="student?.reg_year"></span>
                                            </td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <div>
                                                    <select name="lecturers" x-model="studentLecturers[student.id]" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option value="empty">Select</option>
                                                        <template x-for="lecturer in $store.lecturers">
                                                            <option x-bind:value="lecturer.id" x-bind:selected="student.advisor && lecturer.id == student.advisor.id" x-text="lecturer.fullname"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <span x-text="JSON.stringify($store.lecturers)"></span> --}}

@section('scripts')
    <script>
        function setupPrograms(){
            return {
                programs: [],
                search: '',
                searching: false,
                fetchPrograms(){
                    axios.get('/api/study-programs').then(res =>{
                        this.programs = res.data;
                        return this.programs;
                    })
                },
                get filteredPrograms(){
                    if(this.search == '') return this.programs;
                    else if(this.selectedProgram !== null && this.search == this.selectProgram.name ) return this.programs;
        
                    return this.programs.filter(p => {
                        name = p.name.toLowerCase()
        
                        const search = this.search.toLowerCase()
                        return name.indexOf(search) != -1
                    })
                },
                selectProgram(program){
                    this.$store.selectedProgram = program;
                    this.searching = false;
                    this.search = program.name;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectProgram) this.search = '';
                },
                init() {
                    this.fetchPrograms();
                }
            }
        }
        function setupStudents() {
            return {
                studentLecturers: {},
                students: [],
                loading: false,
                selectedFilterYear: null,

                fetchStudents(programId = 1) {
                    this.loading = true;
                    axios.get('/api/program-students/' + programId).then(res => {
                        this.students = res.data.map(s => {
                            s.reg_date = new Date(s.reg_date);
                            s.reg_year = s.reg_date.getFullYear();
                            if (s.advisor) {
                                this.studentLecturers[s.id] = s.advisor.id;
                            } else {
                                this.studentLecturers[s.id] = "empty"; // or null depending on your needs
                            }
                            return s;
                        });

                        // Fetch lecturers after fetching students
                        axios.get('/api/program-lecturers/' + programId).then(res => {
                            this.$store.lecturers = res.data.filter(lecturer => lecturer !== null);
                            this.loading = false;
                        }).catch(error => {
                            console.error('Error fetching lecturers:', error);
                        });
                    }).catch(error => {
                        console.error('Error fetching students:', error);
                    });
                },
                get availableYears() {
                    return [...new Set(this.students.map(s => s.reg_year))];
                },
                get filteredStudents() {
                    if (this.selectedFilterYear === null) return this.students;

                    if (this.selectedFilterYear === 'all') return this.students;

                    return this.students.filter(s => s.reg_year == this.selectedFilterYear);
                },
                submit() {
                    axios.post('/api/store', 
                        Object.entries(this.studentLecturers)
                            .map(([studentId, personnelId]) => {
                                return {
                                    student_id: Number(studentId), 
                                    personnel_id: personnelId === "empty" ? null : Number(personnelId) // Send null for "empty"
                                };
                            })
                    )
                    .then((response) => {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Success',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    })
                    .catch((error) => {
                        console.log(error.response.data);
                    })
                },
                init() {
                    this.$watch('$store.selectedProgram', (program) => {
                        this.fetchStudents(program.id);
                        this.students.forEach(s => this.studentLecturers[s.id] = s.advisor ? s.advisor.id : null); 
                    })
                }
            }
        }
    </script>
@endsection
</x-layout>
