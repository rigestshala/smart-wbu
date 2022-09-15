<x-card>
    <div class="flex items-center justify-between mx-4 pt-5 ">
        <div class="text-sm font-medium text-gray-600 border-b border-blue-200 bg-blue-50 rounded p-0.5">Textbooks (Literatura e detyrueshme)</div>
        <div id="addTextBookButton"></div>
    </div>
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            textBooks: {{ Js::from( old('outcomeAlbanian') ?? $course->syllabuses) }},
            addTextBook(){
                this.textBooks.push(
                    {
                        id: null,
                        text: '',
                    }
                );
            },
            removeTextBook(book){

                let position = this.textBooks.indexOf(book);
                this.textBooks.splice(position, 1);
            },
            references: {{ Js::from( old('outcomeAlbanian') ?? $course->syllabuses) }},
            addReference(){
                this.references.push(
                    {
                        id: null,
                        text: '',
                    }
                );
            },
            removeReference(ref){

                let position = this.references.indexOf(ref);
                this.references.splice(position, 1);
            }
        }"
        >
        <template x-for="(book, index) in textBooks">
            <div class="mt-1 justify-center rounded-md">
                @include('courses.syllabus.tabs.modals.text_books')
            </div>
        </template>
        <template x-teleport="#addTextBookButton">
            <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addTextBook()">Add New Textbook</a>
        </template>

        <div class="flex items-center justify-between pt-5">
            <div class="text-sm font-medium text-gray-600 border-b border-blue-200 bg-blue-50 rounded p-0.5">References (Literatura e rekomanduar)</div>
            <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addReference()">Add New Reference</a>
        </div>
        <template x-for="(ref, index) in references">
            <div class="mt-1 justify-center rounded-md">
                @include('courses.syllabus.tabs.modals.references')
            </div>
        </template>
    </div>
</x-card>