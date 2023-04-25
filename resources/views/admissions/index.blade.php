<x-layout title="Admissions">
<div x-data="setupSearch()" x-cloak>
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
                <option value="waiting"> @if (Auth::user()->hasRoles(['bis_admission'])) Admitted @else Waiting @endif</option>
                <option value="registered">Registered</option>
            </select>
        </div>
        <div>
            <select id="academic_year" name="academic_year" x-model="filters.academic_year" x-init="filters.academic_year = currentYear-1" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Academic year ( All )</option>
                <template x-for="year in academicYears">
                    <option x-bind:value="year.name.split('-')[0]" x-bind:selected="year.name.split('-')[0] == currentYear-1" x-text="year.name"></option>
                </template>
            </select>
        </div>
    </div>
    <div id="admissions">
        @include('admissions.components.admission-list')
    </div>
</div>


@push('scripts')
<script>
    function setupSearch(){
        return {
            studyPrograms: {{ Js::from(\App\Models\StudyProgram::select('id', 'name')->get()) }},
            academicYears: {{ Js::from(\App\Models\AcademicYear::select('id', 'name')->orderBy('id', 'desc')->get()) }},
            query: {{ Js::from($query) }} ??  "",
            filters: {{ Js::from($filters) }} ?? {'study_program_id': null, 'program_type': null, 'status': null, 'academic_year': null},
            init() {
                this.$watch('query', val => this.search())
                this.$watch('filters', val => this.search()) 
            },
            search(){
                const filters = Object.fromEntries(Object.entries(this.filters).map((v) => v[1] == 'all' ? [v[0], null] : [v[0], v[1]]))

                const filtersString = Object.entries(filters)
                        .filter(v => v[1] !== null)
                        .map(v => v[0] + ':' + v[1])
                        .join('|')
                    
                axios.post('admissions', {
                    query: this.query,
                    filters: filtersString,
                })
                .then((response) => {
                    history.pushState(null, '', `/admissions?query=${this.query}&filters=${filtersString}`);
                    document.getElementById('admissions').innerHTML = response.data;
                })
                .catch((error) => console.error(error.data.response.status));
            },
            get currentYear(){
                const now = new Date();
                const currentYear = now.getFullYear();
                return currentYear;
            }
        }
    }
</script>
@endpush

</x-layout>