<x-card>
    <div class="flex items-center justify-between mx-4 pt-5 ">
        <div class="text-sm font-medium text-gray-600">Textbooks (Literatura e detyrueshme)</div>
        <div id="addTextBookButton"></div>
    </div>
    {{-- {{ dd($course->textbooks) }} --}}
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            textbooks: {{ Js::from( old('textbooks') ?? $course->textbooks()->orderBY('id')->get()) }},
            addTextbook(){
                this.textbooks.push(
                    {
                        id: null,
                        textbook: '',
                    }
                );
            },
            removeTextbook(book){

                let position = this.textbooks.indexOf(book);
                this.textbooks.splice(position, 1);
            },
            references: {{ Js::from( old('references') ?? $course->references()->orderBY('id')->get()) }},
            addReference(){
                this.references.push(
                    {
                        id: null,
                        reference: '',
                    }
                );
            },
            removeReference(ref){

                let position = this.references.indexOf(ref);
                this.references.splice(position, 1);
            }
        }"
        >
        <template x-for="(book, index) in textbooks">
            <div class="mt-1 justify-center rounded-md">
                @include('courses.syllabus.tabs.modals.text_books')
            </div>
        </template>
        <template x-teleport="#addTextBookButton">
            <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addTextbook()">Add New Textbook</a>
        </template>

        <div class="flex items-center justify-between pt-5">
            <div class="text-sm font-medium text-gray-600">References (Literatura e rekomanduar)</div>
            <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addReference()">Add New Reference</a>
        </div>
        <template x-for="(ref, index) in references">
            <div class="mt-1 justify-center rounded-md">
                @include('courses.syllabus.tabs.modals.references')
            </div>
        </template>
    </div>
</x-card>