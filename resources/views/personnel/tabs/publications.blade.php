<x-card>
<div x-data="{
    publications: {{ Js::from(old('publication') ?? $publications) }},
    addPublication(){
        const newPublication = {
            id: null,
            type: '',
            citation: '',
            author_count: '',
            newPublication: true
        };
        this.publications.push(newPublication);
    },
    removePublication(pub){
        let position = this.publications.indexOf(pub);
        this.publications.splice(position, 1);
    }
}">
    <div class="px-4 py-2 sm:flex sm:items-center border-b border-gray-200">
        <div class="sm:flex-auto">
            <h1 class="text-lg font-semibold leading-6 text-gray-900">Publications</h1>
            <p class="mb-1 text-sm text-gray-700">Here you can add an update personnel publications.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button type="button" @click="addPublication()" class="rounded bg-lime-500 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-lime-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lime-500">Add publication</button>
        </div>
    </div>
    <div class="p-4 flex flex-col gap-4">
        <template x-for="(pub, index) in publications">
            <div x-bind:class="(pub.newPublication || !pub.id) ? 'bg-cyan-100' : 'bg-yellow-50'" class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                @include('personnel.tabs.modals.publications')
            </div>
        </template>

        <div x-show="publications.length === 0" class="rounded-md bg-yellow-50 p-4 mt-4">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                @svg('icons/exclamation', 'h-5 w-5 text-yellow-400')
              </div>
              <div class="ml-3">
                <span class="text-sm font-medium text-yellow-800">No publications added!</span>
                <span class="block sm:inline text-sm text-yellow-700">Please add at least one publication.</span>
              </div>
            </div>
        </div>

    </div>
</div>
</x-card>