<x-layout title="Applications">
    {{-- <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg"
        x-data="{
            applications: {{  Js::from($applications) }}.data,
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
            },
            deleteApplication( id ){
                // delete here
            }
        }">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">App.ID</th>
                <th scope="col" class="px-6 py-3">Name - Surname</th>
                <th scope="col" class="px-6 py-3">App. Date</th>
                <th scope="col" class="px-6 py-3">City - Country</th>
                <th scope="col" class="px-6 py-3">Average</th>
                <th scope="col" class="px-6 py-3">Program</th>
                <th scope="col" class="px-6 py-3">Status</th>
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
            </thead>
            <tbody>
            <template x-for="application in applications">
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer"
                @click="() => { window.location.href = '{{ route('application.show') }}/' + application.id }">
                    <td class="px-6 py-1" x-text="application.id"></td>
                    <td class="px-6 py-1" x-text="application.name + ' ' + application.surname"></td>
                    <td class="px-6 py-1" x-text="moment(application.created_at).format('DD.MM.YYYY')"></td>
                    <td class="px-6 py-1" x-text="application.city"></td>
                    <td class="px-6 py-1" x-text="application.average"></td>
                    <td class="px-6 py-1">Program Type</td>
                    <td class="px-6 py-1"><span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800" x-text="application.status"></span></td>
                    <td class="px-6 py-1" @click.stop="showDeleteApplicationConfirm(application.id)">@svg('icons/trash', 'h-5 w-5 text-red-500')</td>
                </tr>
            </template>
            </tbody>
        </table>

        <div class="p-5">
            {{ $applications->links() }}
        </div>
    </div> --}}



<div x-data="setup()" x-cloak>
    {{-- <div x-text="JSON.stringify(query)"></div> --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-2 mt-4">
        <div class="w-full sm:w-1/4 mb-2 sm:mb-0">
          <form class="flex items-center">
              <label for="simple-search" class="sr-only">Search</label>
              <div class="relative w-full">
                  <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                      @svg('icons/search-icon', 'w-4 h-4 text-gray-400 dark:text-gray-400')
                  </div>
                  <input type="text" x-model.debounce.500ms="query" x-bind:value="query" id="simple-search" name="index" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search" required>
              </div>
          </form>
        </div>
        <div class="flex items-center space-x-2 w-full sm:w-1/4">
          <select id="status" name="status" x-model="filters.status" 
            class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            <option value="all">Filter by status ( All )</option>
            <option value="waiting">waiting</option>
            <option value="accepted">accepted</option>
          </select>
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