<x-card title="Language Information">
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            language: {{ Js::from( old('language') ?? $student->languageInfo) }},
            addLanguage(){
                this.language.push(
                    {
                        id: null,
                        language_id: '',
                        is_native: '',
                        level: '',
                        exam_type: '',
                        exam_date: '',
                        score: '',
                    }
                );
            },
            removeLanguage(lang){

                let position = this.language.indexOf(lang);
                this.language.splice(position, 1);
            }
        }"
    x-init="() => { console.log( {{  !$student->languageInfo->isEmpty() ? Js::from($student->languageInfo) : Js::from( old('language') ) }} ) }"
        >
        <template x-for="(lang, index) in language">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                @include('students.tabs.modals.language')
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


