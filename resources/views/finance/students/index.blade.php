<x-layout title="Students">
<div x-data="setupSearch()" x-cloak>
    {{-- <span x-text="$store.checked"></span> --}}
    <form class="flex items-center mb-3">
        <label for="simple-search" class="sr-only">Search</label>
        <div class="relative w-full">
            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
            </div>
            <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search" required>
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
            <select id="status" name="status" x-model="filters.status" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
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
    
    <div id="students">
        @include('finance.students.student-list')
    </div>
</div>
  

@push('scripts')
<script>
    // document.addEventListener('alpine:init', () => {
    //     Alpine.store('checked', new Object())
    // })
    function setupSearch(){
        return {
            studyPrograms: {{ Js::from(\App\Models\StudyProgram::select('id', 'name')->get()) }},
            query: {{ Js::from($query) }} ?? "",
            filters: {{ Js::from($filters) }} ?? {'study_program_id': null, 'program_type': null, 'status': null, 'reg_year': null},
            sort: {first_name: null, last_name: null, reg_year: null},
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
                    
                axios.post('student', {
                    query: this.query,
                    filters: filtersString,
                    sort: this.sort
                })
                .then((response) => {
                    history.pushState(null, '', `/student?query=${this.query}&filters=${filtersString}`);
                    document.getElementById('students').innerHTML = response.data;
                })
                .catch((error) => console.error(error.data.response.status));
            },
            changeFinanceStatus(event, studentId, studentName) {
                event.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    html: `You want to change status for <strong> ${studentName} </strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.post('/finance-status/{student}/update', {studentId})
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
                        .catch(error => console.error(error));
                    } else {
                        this.checked = !this.checked;
                    }
                });
            }
        }
    }
</script>
@endpush

</x-layout>
