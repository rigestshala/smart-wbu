<x-layout>
<div x-data="setup()" x-cloak>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-xl font-semibold text-gray-900">Applications</h1>
          <p class="mb-2 mt-1 text-sm text-gray-700 hidden sm:block">A list of all applicants including their name, email, school and average.</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <div class="flex flex-col sm:flex-row items-center sm:space-x-2">
                <div class="w-full mb-2 sm:mb-0">
                  <form class="flex items-center">
                      <label for="simple-search" class="sr-only">Search</label>
                      <div class="relative w-full">
                          <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                              @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                          </div>
                          <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" autocomplete="off" 
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search" required>
                      </div>
                  </form>
                </div>
                <div class="flex items-center space-x-2 w-full mb-3 sm:mb-0">
                  <select id="status" name="status" x-model="filters.status" 
                    class="bg-gray-50 block w-full py-2 sm:py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">Filter by status ( All )</option>
                    <option value="waiting">Waiting</option>
                    <option value="admitted">Admitted</option>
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
            // applications: {{  Js::from($applications) }}.data,
            query: "",
            filters: {'status': null},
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
                    
                axios.post('/admission/applications', {
                    query: this.query,
                    filters: filtersString,
                })
                .then((response) => {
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