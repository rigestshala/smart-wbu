<x-layout title="Personnel">
<x-slot:action>
    <x-primary-button x-data="{}"
                        class="flex gap-2"
                        @click="window.location = '{{ route('personnel.create') }}'">
        @svg('icons/user-plus', 'h-5 w-5') Add Personnel
    </x-primary-button>
</x-slot:action>
<div x-data="setupSearch()" x-cloak>
    <div class="flex flex-col-reverse sm:flex-row justify-between items-center mb-2 mt-4">
        <div class="flex items-center space-x-2 w-full sm:w-2/4">
          <select id="title" name="title" x-model="filters.title"
            class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            <option value="all">Filter by title ( All )</option>
            <template x-for="title in titles">
                <option x-bind:value="title.title" x-bind:selected="title.title == filters.title" x-text="title.title"></option>
            </template>
          </select>
          <select id="employment_type" name="employment_type" x-model="filters.employment_type" 
            class="bg-gray-50 block w-full pl-3 pr-10 py-1.5 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            <option value="all">Filter by employment type ( All )</option>
            <option value="false">part time</option>
            <option value="true">full time</option>
          </select>
        </div>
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
    </div>
    
    <div id="personnel">
        @include('personnel.components.personnel-list')
    </div>
</div>

@section('scripts')
<script>
    function setupSearch(){
        return {
            titles: {{ Js::from($titles) }},
            query: {{ Js::from($query) }} ?? "",
            filters: {{ Js::from($filters) }} ?? {'title': null, 'employment_type': null},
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
                    
                axios.post('personnel', {
                    query: this.query,
                    filters: filtersString,
                })
                .then((response) => {
                    history.pushState(null, '', `/personnel?query=${this.query}&filters=${filtersString}`);
                    document.getElementById('personnel').innerHTML = response.data;
                })
                .catch((error) => console.error(error.data.response.status));
            },
        }
    }
</script>
@endsection
  
</x-layout>
