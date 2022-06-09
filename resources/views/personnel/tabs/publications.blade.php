{{-- <x-card title="Publications">
    <div class="p-2 flex flex-col items-center justify-center">
        @svg('illustrations/sculpt', 'h-64 text-gray-300')
        <div class="italic">Working on it!</div>
    </div>
</x-card> --}}

<x-card title="Publications">
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            publication: {{ Js::from($personnel->publications) }},
            addPublication(){
                this.publication.push(
                    {
                        id: null,
                        code: '',
                        citation: '',
                        author_count: '',
                    }
                );
            },
            removePublication(p){

                let position = this.publication.indexOf(p);
                this.publication.splice(position, 1);
            }
        }"
    >
        <template x-for="(p, index) in publication">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                @include('personnel.tabs.modals.publications')
            </div>
        </template>

        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 hover:border-gray-400 border-gray-300 cursor-pointer border-dashed rounded-md bg-gray-50"
             @click="addPublication()">
            <div class="space-y-1 text-center">
                @svg('icons/course-selection', 'mx-auto h-12 w-12 text-gray-400')
                <div class="flex text-sm text-gray-600">
                   Add Publication
                </div>
            </div>
        </div>
    </div>
</x-card>