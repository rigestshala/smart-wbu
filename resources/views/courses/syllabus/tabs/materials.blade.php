<x-card>
    <div class="px-2">
        <div class="block sm:flex items-center justify-between mx-4 pt-5 space-y-3 sm:space-y-0">
            <div class="text-sm font-medium text-gray-600">Textbooks (Literatura e detyrueshme)</div>
            <div id="addTextBookButton"></div>
        </div>
        <div class="p-4 flex flex-col gap-4" 
            x-data="{
                textbooks: {{ Js::from( old('textbooks') ?? $course->textbooks()->orderBY('id')->get()) }},
                textbookErrors: {{ Js::from($errors->get('textbooks.*')) }},
                getTextbookError(id, prop){
                    return this.textbookErrors[`textbooks.${id}.${prop}`]
                },
                addTextbook(){
                    this.textbooks.push(
                        {
                            id: null,
                            textbook: '',
                        }
                    );
                },
                removeTextbook(book){

                    if(this.textbooks.length == 1)  return;

                    let position = this.textbooks.indexOf(book);
                    this.textbooks.splice(position, 1);
                },

                references: {{ Js::from( old('references') ?? $course->references()->orderBY('id')->get()) }},
                referenceErrors: {{ Js::from($errors->get('references.*')) }},
                getReferenceError(id, prop){
                    return this.referenceErrors[`references.${id}.${prop}`]
                },
                addReference(){
                    this.references.push(
                        {
                            id: null,
                            reference: '',
                        }
                    );
                },
                removeReference(ref){

                    if(this.references.length == 1)  return;

                    let position = this.references.indexOf(ref);
                    this.references.splice(position, 1);
                }
            }"
            x-init="() => {
                if (textbooks.length == 0) addTextbook()
                if (references.length == 0) addReference()
            }"
            >
            <template x-for="(book, index) in textbooks">
                <div class="mt-1 justify-center rounded-md">
                    @include('courses.syllabus.tabs.modals.text_books')
                </div>
            </template>
            <template x-if="!syllabusLocked">
                <template x-teleport="#addTextBookButton">
                    <button type="button" class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addTextbook()">Add New Textbook</button>
                </template>
            </template>

            <div class="block sm:flex items-center justify-between pt-5 space-y-3 sm:space-y-0">
                <div class="text-sm font-medium text-gray-600">References (Literatura e rekomanduar)</div>
                <template x-if="!syllabusLocked">
                    <button type="button" class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addReference()">Add New Reference</button>
                </template>
            </div>
            <template x-for="(ref, index) in references">
                <div class="mt-1 justify-center rounded-md">
                    @include('courses.syllabus.tabs.modals.references')
                </div>
            </template>
        </div>
    </div>
</x-card>