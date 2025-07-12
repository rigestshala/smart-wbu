<x-layout>
<div x-data="main()" x-cloak>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold leading-6 text-gray-900">Students</h1>
            {{-- <p class="text-sm text-gray-700">A list of all students.</p> --}}
        </div>
        @if (auth()->user()->is_finance && auth()->user()->is_chancellor)
        <div x-data="{ isOpen: false }" class="text-right mb-1">
            <div class="relative inline-block">
            <div>
                <button @click="isOpen = !isOpen" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                Export
                <svg x-show="!isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
                <svg x-show="isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.707 8.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4z" clip-rule="evenodd" />
                </svg>
                </button>
            </div>
            
            <!-- Dropdown menu -->
            <div x-show="isOpen" @click.away="isOpen = false" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div class="py-1" role="none">
                    <a href="{{ route('finance.report.view', 'bachelor') }}" target="_blank" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Bachelor (all)</a>
                    <a href="{{ route('finance.report.view', 'master') }}" target="_blank" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Master (all)</a>
                    <a href="{{ route('export.finance.report', 'bachelor') }}" target="_blank" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Bachelor (ongoing)</a>
                    <a href="{{ route('export.finance.report', 'master') }}" target="_blank" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Master (ongoing)</a>
                    {{-- <a href="#" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Bachelor with avg</a>
                    <a href="#" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Master with avg</a> --}}
                </div>
            </div>
            </div>
        </div>
        @endif
    </div>
    <form class="flex items-center mb-3">
        <label for="simple-search" class="sr-only">Search</label>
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
            <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" autocomplete="off" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Search" required>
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
            {{-- <select id="status" name="status" x-model="filters.status" x-init="filters.status = $el.options[$el.selectedIndex || 1].value" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"> --}}
            <select id="status" name="status" x-model="filters.status" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Status ( All )</option>
                <option value="ongoing">Ongoing</option>
                <option value="graduated">Graduated</option>
                <option value="terminated">Terminated</option>
                <option value="exchange">Exchange</option>
            </select>
        </div>
        {{-- <div>
            <form method="GET" action="{{ route('finance.students') }}">
                <select name="status" onchange="this.form.submit()">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <!-- Add more options as needed -->
                </select>
            </form>
        </div> --}}
        <div>
            <select id="reg_year" name="reg_year" x-model="filters.reg_year" class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Reg. year ( All )</option>
                @for ( $i = \Carbon\Carbon::now()->year; $i > 2010; $i--)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>
    
    <div id="students" class="mx-4 sm:mx-0">
        @include('finance.students.student-list')
    </div>
</div>

@push('scripts')
<script>
    function main(){
        return {
            studyPrograms: {{ Js::from(\App\Models\StudyProgram::select('id', 'name', 'name_en')->get()) }},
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
                axios.post(`/finance-status/${studentId}/update`)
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
