<x-card>
    <div class="pt-4">
        <div class="sm:flex sm:items-center mx-2 pt-5 space-y-3">
            <div class="sm:flex-auto">
              <h1 class="text-base font-semibold leading-6 text-gray-900">Textbooks </h1>
              <p class="text-sm text-gray-700">Required literature</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <div id="addTextBookButton"></div>
            </div>
        </div>
        <div class="p-2 flex flex-col gap-4" 
            x-data="{
                textbooks: {{ Js::from( old('textbooks') ?? $course->textbooks) }},
                textbookErrors: {{ Js::from($errors->get('textbooks.*')) }},
                getTextbookError(id, prop){
                    return this.textbookErrors[`textbooks.${id}.${prop}`]
                },
                addTextbook(){
                    this.textbooks.push({
                        id: null,
                        textbook: '',
                        order: this.textbooks.length + 1,
                    });
                },
                removeTextbook(book){

                    if(this.textbooks.length == 1)  return;

                    let position = this.textbooks.indexOf(book);
                    this.textbooks.splice(position, 1);

                    this.textbooks.forEach((textbook, index) => {
                        textbook.order = index + 1;
                    });
                },

                references: {{ Js::from( old('references') ?? $course->references) }},
                referenceErrors: {{ Js::from($errors->get('references.*')) }},
                getReferenceError(id, prop){
                    return this.referenceErrors[`references.${id}.${prop}`]
                },
                addReference(){
                    this.references.push({
                        id: null,
                        reference: '',
                        order: this.references.length + 1,
                    });
                },
                removeReference(ref){

                    if(this.references.length == 1)  return;

                    let position = this.references.indexOf(ref);
                    this.references.splice(position, 1);

                    this.references.forEach((reference, index) => {
                        reference.order = index + 1;
                    });
                }
            }"
            x-init="() => {
                if (textbooks.length == 0) addTextbook()
                if (references.length == 0) addReference()
            }"
            >
            
                <div class="col-span-full">
                    <div class="rounded-lg border border-dashed border-gray-900/25 p-5">
                        <template x-for="(book, index) in textbooks">
                            @include('courses.syllabus.tabs.modals.text_books')
                        </template>
                    </div>
                </div>
            
            <template x-if="true || (syllabusContentState != 'not-submitted' && !isDepartmentHead)">
                <template x-teleport="#addTextBookButton">
                    <button type="button" @click="addTextbook()" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-xs px-3 py-1.5 text-center">Add New Textbook</button>
                </template>
            </template>

            <div class="block sm:flex items-center justify-between pt-8 space-y-3 sm:space-y-0">
                <div class="sm:flex sm:items-center">
                    <div class="sm:flex-auto">
                      <h1 class="text-base font-semibold leading-6 text-gray-900">References </h1>
                      <p class="text-sm text-gray-700">Recommended literature</p>
                    </div>
                </div>
                <template x-if="true || (syllabusContentState != 'not-submitted' && !isDepartmentHead)">
                    <button type="button" @click="addReference()" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-xs px-3 py-1.5 text-center">Add New Reference</button>
                </template>
            </div>
                <div class="col-span-full">
                    <div class="rounded-lg border border-dashed border-gray-900/25 p-5">
                    <template x-for="(ref, index) in references">
                        @include('courses.syllabus.tabs.modals.references')
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-card>