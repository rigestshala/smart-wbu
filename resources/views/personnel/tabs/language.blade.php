<x-card title="Language Information">
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            language: {{ Js::from($personnel->language_info) }},
            addLanguage(){
                this.language.push(
                    {
                        id: null,
                        name: '',
                        is_main: '',
                        level: '',
                        language_type: '',
                        exam_type: '',
                        score: '',
                    }
                );
            },
            removeLanguage(lang){

                let position = this.language.indexOf(lang);
                this.language.splice(position, 1);
            }
        }"
    >
        <template x-for="(lang, index) in language">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                @include('personnel.tabs.modals.language')
            </div>
        </template>

        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 hover:border-gray-400 border-gray-300 cursor-pointer border-dashed rounded-md bg-gray-50"
             @click="addLanguage()">
            <div class="space-y-1 text-center">
                @svg('icons/course-selection', 'mx-auto h-12 w-12 text-gray-400')
                <div class="flex text-sm text-gray-600">
                   Add Language
                </div>
            </div>
        </div>
    </div>
</x-card>

