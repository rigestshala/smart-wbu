<x-layout>
<div x-data="setup()" x-cloak>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">Applications ({{ $applications->total() }})</h1>
            <p class="mt-1 text-sm text-gray-700 hidden xl:block">A list of all applicants including their name, email, school and average.</p>
        </div>
        <div class="mt-2 sm:mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <div class="flex flex-col sm:flex-row items-center sm:space-x-2">
                <div class="w-full mb-2 sm:mb-0">
                    <form class="flex items-center">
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
                            <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" autocomplete="off" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Search" required>
                        </div>
                    </form>
                </div>
                <div class="flex items-center space-x-2 w-full mb-3 sm:mb-0">
                    <select id="status" name="status" x-model="filters.is_albanian" 
                        class="bg-gray-50 block w-full py-2 sm:py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="all">Filter by nationality ( All )</option>
                        <option value="true">Albanian</option>
                        <option value="false">International</option>
                    </select>
                </div>
                @php
                    $currentYear = now()->year;
                @endphp
                <div class="flex items-center space-x-2 w-full mb-3 sm:mb-0">
                    <select id="status" name="status" x-model="filters.year" 
                        class="bg-gray-50 block w-full py-2 sm:py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="all">Filter by year ( All )</option>
                        <option value="{{ now()->year }}">{{ now()->year }}</option>
                        <option value="{{ now()->year - 1 }}">{{ now()->year-1 }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div id="applications">
        @include('admissions.components.application-list')
    </div>
</div>

@push('scripts')
<script>
    function setup(){
        return {
            query: @json($query) ??  "",
            filters: @json($filters) ?? {'status': null},
            loading: false,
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
                this.loading = true
                axios.post('/admission/applications', {
                    query: this.query,
                    filters: filtersString,
                })
                .then((response) => {
                    this.loading = false;
                    history.pushState(null, '', `/admission/applications?query=${this.query}&filters=${filtersString}`);
                    document.getElementById('applications').innerHTML = response.data;
                })
                .catch((error) => console.error(error.data.response.status));
            },
            showDeleteApplicationConfirm( id ){
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                    if (result.isConfirmed) {
                        axios.delete('{{ route('admission.destroy')}}', {data: {id}})
                        .then((response) => {
                            this.applications = this.applications.filter( a => a.id != id)
                            Swal.fire(
                                'Deleted!',
                                response.data,
                                'success'
                            )
                        })
                        .catch((error) =>   {
                            Swal.fire(
                                'Could not delete!',
                                'Reason: ' + error.response.statusText,
                                'error'
                            )
                        })
                    }
                })
            }
        }
    }
</script>
@endpush

</x-layout>