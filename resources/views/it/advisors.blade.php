
<x-layout title="Advisors">
    
    <div x-data="setupPrograms()">
        {{-- <div class="mb-4" x-text="search"></div>
        <hr>
        <div class="bg-yellow-300 mb-3 p-6">
            <span>Selected: </span>
            <span x-text="$store.selectedProgram ? $store.selectedProgram.name : 'No study program selected'"></span>
        </div> --}}

        <div class="flex flex-row items-center gap-4 mt-4">
            <div class="basis-3/4">
                <label for="combobox" class="block text-sm font-medium text-gray-700">Select study program </label>
                <div class="relative mt-1">
                    <input type="hidden" name="program_id" x-bind:value="$store.selectedProgram?.id">
                    <input 
                        @click.away="() => searching = false;"
                        @click="startSearch"
                        x-model="search" placeholder="Select program" id="combobox" type="text" class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                    <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                        @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                    </button>
                
                    <ul x-show="searching" class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
                    <template x-for="program in filteredPrograms">
                        <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 active:text-white active:bg-indigo-600" id="option-0" role="option" tabindex="-1"
                            @click="selectProgram(program)">
                            <span x-bind:class="$store.selectedProgram?.fullName == program.fullName ? 'ml-3 truncate font-semibold' :  'ml-3 truncate'" x-text="program.fullName"></span>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600" x-show="$store.selectedProgram?.fullName == program.fullName">
                                @svg('icons/check-solid', 'h-5 w-5')
                            </span>
                        </li>
                    </template>
                    </ul>
                </div>
            </div>
            <div id="studentYears" class="basis-1/4"></div>
        </div>
    </div>

    <div x-data="setupStudents()">
        <template x-teleport="#studentYears">
            <div>
                <label for="years" class="block mb-1 text-sm font-medium text-gray-900 dark:text-gray-400">Filter students by year</label>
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

        <div class="sm:flex sm:items-center mt-8">
            <div class="sm:flex-auto">
            <h1 class="hidden sm:block text-xl font-semibold text-gray-900">Students</h1>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <button @click="submit" type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:w-auto">Update All</button>
            </div>
        </div>

        <template x-if="Object.keys(selectedStudents).length > 0">
            <div class="flex flex-row items-center justify-between mt-4">
                <div class="text-sm font-semibold text-gray-900">
                    <span x-text="Object.keys(selectedStudents).length"></span> students selected
                </div>
                <div class="flex items-center gap-1">
                    <div class="text-sm font-semibold text-gray-900">Advisor:</div> 
                    <div x-data="setupLecturers()" x-modelable="selectedLecturer" x-model="multiSelectLecturer">
                        <div class="relative mt-1">
                            <input type="hidden" name="lecturer_id" x-bind:value="selectedLecturer?.id">
                            <input 
                                @click.away="() => searching = false;"
                                @click="startSearch"
                                x-model="search" id="combobox" type="text"
                                class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                            <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                            </button>
                        
                            <ul x-show="searching" class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
                            <template x-if="!filteredLecturers.length">
                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No lecturer found for this program!</li>
                            </template>
                            <template x-for="lecturer in filteredLecturers">
                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 active:text-white active:bg-indigo-600" id="option-0" role="option" tabindex="-1"
                                    @click="selectLecturer(lecturer)">
                                    <div class="flex items-center">
                                        <img x-bind:src="`https://bis.beder.edu.al/content/photos/personnel/mid/${lecturer.photo}`" alt="" class="h-6 w-6 flex-shrink-0 rounded-full">
                                        <span x-bind:class="selectedLecturer?.fullname == lecturer.fullname ? 'ml-3 truncate font-semibold' :  'ml-3 truncate'" x-text="lecturer.fullname"></span>
                                    </div>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600" x-show="selectedLecturer?.fullname == lecturer.fullname">
                                        @svg('icons/check-solid', 'h5 w-5')
                                    </span>
                                </li>
                            </template>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <div class="mt-4 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">
                                        <button @click="checkAll">Check All</button> 
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reg. Year</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Random</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Advisor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">

                                <template x-if="loading">
                                    <template x-for="i in 10">
                                        <tr class="animate-pulse blur-sm">
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <input type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-800 rounded">
                                            </td>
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
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                            <td><input class="shadow-lg appearance-none border rounded w-full py-2 px-3"></td>
                                        </tr>
                                    </template>
                                </template>
                            
                                <template x-if="!loading">
                                    <template x-for="student in filteredStudents">
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <input x-model="selectedStudents[student.id]" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                            </td>
                        
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                                <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0">
                                                    <img class="h-10 w-10 rounded-full" x-bind:src="`https://bis.beder.edu.al/content/photos/students/mid/${student.photo}`" alt="">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="font-medium text-gray-900" x-text="student?.fullname"></div>
                                                    <div class="text-gray-500" x-text="student?.email"></div>
                                                </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <div class="text-gray-900" x-text="$store.selectedProgram?.name"></div>
                                                <div class="text-gray-500" x-text="$store.selectedProgram?.department_name"></div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800" x-text="student?.reg_year"></span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <template x-if="!selectedStudents[student.id]">
                                                <div x-data="setupLecturers()" x-modelable="selectedLecturer" x-model="studentLecturers[student.id]">
                                                    <div>
                                                        {{-- <div class="mb-4" x-text="search"></div>
                                                        <hr>
                                                        <div class="bg-yellow-300 mb-3 p-6">
                                                            <span>Selected: </span>
                                                            <span x-text="selectedLecturer ? selectedLecturer.fullName : 'No lecturer selected'"></span>
                                                        </div> --}}
                                                
                                                        {{-- <span x-text="error"></span> --}}
                                                        <div>
                                                            {{-- <label for="combobox" class="block text-sm font-medium text-gray-700">Assigned to</label> --}}
                                                            <div class="relative mt-1">
                                                                <input type="hidden" name="lecturer_id" x-bind:value="selectedLecturer?.id">
                                                                <input 
                                                                    @click.away="() => searching = false;"
                                                                    @click="startSearch"
                                                                    x-model="search" id="combobox" type="text"
                                                                    class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="options" aria-expanded="false">
                                                                <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                                                    @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
                                                                </button>
                                                        
                                                            <ul x-show="searching" class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
                                                                <template x-if="!filteredLecturers.length">
                                                                    <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900">No lecturer found for this program!</li>
                                                                </template>
                                                                <template x-for="lecturer in filteredLecturers">
                                                                    <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 active:text-white active:bg-indigo-600" id="option-0" role="option" tabindex="-1"
                                                                        @click="selectLecturer(lecturer)">
                                                                        <div class="flex items-center">
                                                                            <img x-bind:src="`https://bis.beder.edu.al/content/photos/personnel/mid/${lecturer.photo}`" alt="" class="h-6 w-6 flex-shrink-0 rounded-full">
                                                                            <span class="ml-3 truncate font-semibold" x-text="lecturer.fullname"></span>
                                                                        </div>
                                                                        <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600" x-show="selectedLecturer?.fullname == lecturer.fullname">
                                                                            @svg('icons/check-solid', 'h5 w-5')
                                                                        </span>
                                                                    </li>
                                                                </template>
                                                            </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                </template>
                                                <template x-if="selectedStudents[student.id]">
                                                    change the lecturer for all above
                                                </template>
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

@section('scripts')
    <script>
        String.prototype.normalAndLowerCase = function(){
            return this.toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '');
        }

        class Lecturer{
            constructor(lecturer){
                Object.keys(lecturer).forEach(key => this[key] = lecturer[key])
            }
        }

        class Program{
            constructor(program){
                Object.keys(program).forEach(key => this[key] = program[key])
            }

            get fullName(){
                return this.department_name + " / " + this.name  ;
            }
        }


        document.addEventListener('alpine:init', () => {
            Alpine.store('selectedProgram', new Object())

            Alpine.store('lecturers', {
                items: [],
                fetchLecturers(programId = 1){
                    axios.get('/api/program-lecturers/' + programId).then(res =>{
                        this.items = res.data.map(l => new Lecturer(l));
                    })
                },
                init(){
                    Alpine.effect(() => {
                        const programId = Alpine.store('selectedProgram')?.id;
                        this.fetchLecturers( programId );
                    })
                }
            });

        })

        function setupPrograms(){
            return {
                programs: [],
                search: '',
                searching: false,
                fetchPrograms(){
                    axios.get('/api/study-programs').then(res =>{
                        console.log(res.data);
                        this.programs = res.data.map(p => new Program(p));
                        return this.programs;
                    })
                },
                get filteredPrograms(){
                    if(this.search == '') return this.programs;
                    else if(this.$store.selectedProgram !== null && this.search == this.selectProgram.fullName ) return this.programs;
        
                    return this.programs.filter(p => {
                        fullName = p.fullName.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        return fullName.indexOf(search) != -1
                    })
                },
                selectProgram(program){
                    this.$store.selectedProgram = program;
                    this.searching = false;
                    this.search = program.fullName;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectProgram) this.search = '';
                },
                init()
                {
                    this.fetchPrograms();
                }
            }
        }
        function setupLecturers(){
            return {
                search: '',
                error:'',
                searching: false,
                selectedLecturer: null,
                get filteredLecturers(){
                    if(this.search == '') return this.$store.lecturers.items;
                    else if(this.selectedLecturer !== null && this.search == this.selectLecturer.fullname ) return this.$store.lecturers.items;
        
                    return this.$store.lecturers.items.filter(l => {
                        fullname = l.fullname.normalAndLowerCase()
        
                        const search = this.search.normalAndLowerCase()
                        return fullname.indexOf(search) != -1
                    })
                },
                selectLecturer(lecturer){
                    this.selectedLecturer = lecturer;
                    this.searching = false;
                    this.search = lecturer.fullname;
                },
                startSearch(){
                    this.searching = true;
                    if(this.selectLecturer) this.search = '';
                }
            }
        }
        function setupStudents(){
            return {
                selectedStudents: {},
                multiSelectLecturer: {},

                studentLecturers: {},
                students: [],
                loading: false,
                selectedFilterYear: null,

                fetchStudents(programId = 1){
                    this.loading = true;
                    axios.get('/api/program-students/' + programId).then(res =>{
                        console.log(res.data);
                        this.students = res.data.map(s => {
                            s.reg_date = new Date(s.reg_date);
                            s.reg_year = s.reg_date.getFullYear();
                            return s;
                        })
                        this.loading = false;
                    })
                },
                get availableYears(){
                    return [...new Set(this.students.map(s => s.reg_year))];
                },
                get filteredStudents(){
                    if(this.selectedFilterYear === null) return this.students;

                    if(this.selectedFilterYear === 'all') return this.students;

                    return this.students.filter(s => s.reg_year == this.selectedFilterYear);
                },
                submit(){
                    axios.post('/api/store', 
                        Object.keys(this.studentLecturers)
                        .filter(s => this.studentLecturers[s])
                        .map(s => { return {student_id: Number(s), personnel_id: this.studentLecturers[s]?.id} })
                    )
                    .then( (response) => {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'bravo',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    })
                    .catch( (error) => {
                        console.log(error.response.data);
                    })
                },
                init(){
                    this.$watch('$store.selectedProgram', (program) => {
                        this.fetchStudents(program.id);
                        this.students.forEach(s => this.studentLecturers[s.id] = null); 
                    })
                    this.$watch('multiSelectLecturer', (lecturer) => {
                        Object.keys(this.selectedStudents).forEach(studentId => this.studentLecturers[studentId] = lecturer);
                        this.selectedStudents = [];
                    })
                    this.studentLecturers = Object.fromEntries(this.students.map(s => [s.id, s.advisor.id]));
                    console.log(this.studentLecturers);
                }
            }
        }
    </script>
@endsection
</x-layout>
