<x-layout>
<div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
      <h1 class="text-xl font-semibold leading-6 text-gray-900">Personnel</h1>
      <p class="hidden sm:block text-sm text-gray-700">A list of all personnel including their name, title, email and type.</p>
    </div>
    <div class="flex py-2 space-x-2 sm:ml-16 sm:mt-0 sm:flex-none">
        <div class="">
          <a href="{{ route('personnel.teaching_load.index') }}" type="button" class="block rounded-md bg-yellow-500 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-yellow-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-600">Teaching load</a>
        </div>
        <div class="">
          <a href="{{ route('personnel.create') }}" type="button" class="block rounded-md bg-blue-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Add personnel</a>
        </div>
    </div>
</div>
<div x-data="setupSearch()" x-cloak>
    <div class="flex flex-col sm:flex-row justify-between items-center my-2 sm:space-x-2">
        <div class="w-full sm:w-1/4 mb-2 sm:mb-0">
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
        <div class="flex items-center space-x-2 w-full sm:w-3/4">
            <select id="title" name="title" x-model="filters.title"
                class="bg-gray-50 block w-full sm:py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Filter by title ( All )</option>
                <template x-for="title in titles">
                    <option x-bind:value="title.title" x-bind:selected="title.title == filters.title" x-text="title.title"></option>
                </template>
            </select>
            <select id="has_active_appointment" name="has_active_appointment" x-model="filters.has_active_appointment" 
                class="bg-gray-50 block w-full sm:py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Filter by appointment type ( All )</option>
                <option value="false">Inactive</option>
                <option value="true">Active</option>
            </select>
            <select id="employment_type" name="employment_type" x-model="filters.employment_type" 
                class="bg-gray-50 block w-full sm:py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="all">Filter by employment type ( All )</option>
                <option value="false">Part time</option>
                <option value="true">Full time</option>
            </select>
        </div>
    </div>
    
    <div id="personnel">
        @include('personnel.components.personnel-list')
    </div>
</div>

@push('scripts')
<script>
    function setupSearch(){
        return {
            titles: {{ Js::from($titles) }},
            query: {{ Js::from($query) }} ?? "",
            filters: {{ Js::from($filters) }} ?? {'title': null, 'employment_type': null, 'has_active_appointment': null},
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
                    this.loading = true;
                axios.post('personnel', {
                    query: this.query,
                    filters: filtersString,
                })
                .then((response) => {
                    this.loading = false;
                    history.pushState(null, '', `/personnel?query=${this.query}&filters=${filtersString}`);
                    document.getElementById('personnel').innerHTML = response.data;
                })
                .catch((error) => console.error(error.data.response.status));
            },
        }
    }
</script>
@endpush
</x-layout>
