<script>
            String.prototype.normalAndLowerCase = function(){
            return this.toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '');
        }
</script>
<div class="" x-modelable="_options" x-data="{
    init(){
        this.$watch('selected?.id', (val) => {
            if(typeof val == 'undefined'){
                this.searching = false;
                this.search = '';
            }
        } )
    },
    _options: {
        label: null,
        placeholder: '',
        no_items: '',
        items: [],
        selectedId: null
    },
    search: '',
    searching: false,
    startSearch(){
        this.searching = true;
        if(this.$store[this._options.selectedId]) this.search = '';
    },
    get selected()
    {
        return Alpine.store(this._options.selectedId);
    },
    select(item){
        Alpine.store(this._options.selectedId, item);
        this.searching = false;
        this.search = item.label;
    },
    get filteredItems(){
        if(this.search == ''){
            this.searching = false; 
            return this._options.items;
        } 

        return this._options.items.filter(i => {
            this.searching = true;

            if(this.search == null || this.search == '') return true;
            const search = this.search.normalAndLowerCase()
            return i.label.normalAndLowerCase().indexOf(search) !== -1
        })
    }
}" x-model="options">
    <label for="label" class="block text-sm font-medium text-gray-700" x-text="_options.label"></label>
    <div class="relative">
        <input 
            @click.away="() => searching = false;"
            @click="startSearch"
            x-model="search" id="combobox" type="text" x-bind:placeholder="_options.placeholder"
            autocomplete="off"
            class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm" role="combobox" aria-controls="_options" aria-expanded="false">
        <button type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
            @svg('icons/selector-solid', 'h-5 w-5 text-gray-400')
        </button>

        <ul x-show="searching" 
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-56 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" tabindex="-1" role="listbox" aria-labelledby="listbox-label" aria-activedescendant="listbox-option-3">
            <template x-if="!filteredItems.length">
                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900" x-text="_options.no_items"></li>
            </template>
            <template x-for="item in filteredItems">
                <li @click="select(item)" 
                    x-bind:class="$store[_options.selectedId]?.id == item.id ? 'bg-gray-200 text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9' : 'hover:bg-gray-200 hover:cursor-pointer text-gray-900 cursor-default select-none relative py-2 pl-3 pr-9'"
                    id="listbox-option-0" role="option">
                    <div class="flex items-center">
                        <span class="bg-green-400 flex-shrink-0 inline-block h-2 w-2 rounded-full" aria-hidden="true"></span>
                        <span x-bind:class="$store[_options.selectedId]?.id == item.id ? 'font-semibold ml-3 block truncate' : 'font-normal ml-3 block truncate'" x-text="item.label"></span>
                    </div>
                    <span class="text-indigo-600 absolute inset-y-0 right-0 flex items-center pr-4"  x-show="$store[_options.selectedId]?.id == item.id">
                        @svg('icons/check-solid', 'h5 w-5')
                    </span>
                </li>
            </template>
        </ul>
    </div>
</div>