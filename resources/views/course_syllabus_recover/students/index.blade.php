<x-layout>
    <div class="flex items-center">
        <h1 class="text-xl font-semibold text-gray-900">Students</h1>
    </div>
    <div x-data="setupSearch()" x-cloak>
        <form class="flex items-center mb-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                {{-- <label for="simple-search" class="sr-only">Search</label> --}}
                <div class="relative w-full">
                    <div x-cloak x-show="loading" class="flex absolute inset-y-0 left-0 items-center pl-3">
                        <svg aria-hidden="true" class="inline w-4 h-4 mr-2 text-gray-200 animate-spin _dark:text-gray-600 fill-red-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
                        </svg>
                    </div>
                    <div x-cloak x-show="!loading" class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                    </div>
                    <input type="text" x-model.debounce.500ms="query" x-bind:value="query" autocomplete="off" id="simple-search" name="index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Search" required>
                </div>
                <div>
                    <select id="program" name="program" x-model="filters.study_program_id" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="all">Filter by study program ( All )</option>
                        <template x-for="program in studyPrograms">
                            <option x-bind:value="program.id" x-bind:selected="program.id==filters.study_program_id" x-text="program.name"></option>
                        </template>
                    </select>
                </div>
            </div>
        </form>
    
        {{-- <div class="grid grid-cols-2 xl:grid-cols-4 gap-2 mb-3">
            <div>
                <select id="program_type" name="program_type" x-model="filters.program_type" x-bind:disabled="filters.study_program_id!=null" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">Program type ( All )</option>
                    <option value="bachelor">Bachelor</option>
                    <option value="master">Master</option>
                </select>
            </div>
            <div>
                <select id="status" name="status" x-model="filters.status" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">Status ( All )</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="graduated">Graduated</option>
                    <option value="terminated">Terminated</option>
                    <option value="exchange">Exchange</option>
                </select>
            </div>
            <div>
                <select id="class" name="class" x-model="filters.current_class" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">Filter by class ( All )</option>
                    <option value="1">First</option>
                    <option value="2">Second</option>
                    <option value="3">Third</option>
                    <option value="4">Fourth</option>
                    <option value="5">Fifth</option>
                </select>
            </div>
            <div>
                <select id="reg_year" name="reg_year" x-model="filters.reg_year" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">Reg. year ( All )</option>
                    @for ( $i = \Carbon\Carbon::now()->year; $i > 2010; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div> --}}
        
        <div id="students">
            @include('course_syllabus_recover.students.student_list')
        </div>
    </div>
      
    
    @push('scripts')
    <script>
        function setupSearch(){
            return {
                studyPrograms: @json($studyPrograms),
                query: @json($query) ?? "",
                filters: @json($filters) ?? {'study_program_id': null, 'program_type': null, 'status': null, 'current_class': null, 'reg_year': null},
                sort: {first_name: null, last_name: null, reg_year: null},
                loading: false,
                sortWays(){
                    return this.sort.reg_year = this.sort.reg_year == 'asc' ? 'desc' : 'asc';
                },
                init() {
                    this.$watch('query', val => this.search())
                    this.$watch('filters', val => this.search()) 
                    this.$watch('sort', val => this.search()) 
                },
                search() {
                    const filters = Object.fromEntries(
                        Object.entries(this.filters).filter(([key, value]) => value !== null && value !== '' && value !== 'all')
                    );

                    let filtersString = Object.entries(filters)
                        .map(([key, value]) => `${key}:${value}`)
                        .join('|');

                    // Remove unwanted "(department_id:1 OR department_id|" pattern
                    // filtersString = filtersString.replace(/\(department_id:[^|]*\|?/, '');

                    this.loading = true;

                    axios.post("{{ route('course_syllabus_recover.searchStudents') }}", {
                        query: this.query,
                        filters: filtersString,
                        sort: this.sort
                    })
                    .then((response) => {
                        this.loading = false;
                        history.pushState(null, '', `students?query=${this.query}&filters=${filtersString}`);
                        document.getElementById('students').innerHTML = response.data;
                    })
                    .catch((error) => console.error(error.data.response.status));
                }
            }
        }
    </script>
    @endpush
</x-layout>
    