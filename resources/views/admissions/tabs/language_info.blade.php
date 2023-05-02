<x-card>
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            language: {{ Js::from( old('language') ?? $admission->languages) }},
            addLanguage(){
                this.language.push(
                    {
                        id: null,
                        admission_id: '',
                        language_id: '',
                        is_native: '',
                        level: '',
                        exam_type: '',
                        exam_date: '',
                        score: '',
                        newLanguage: true,
                    }
                );
            },
            removeLanguage(lang){

                let position = this.language.indexOf(lang);
                this.language.splice(position, 1);
            }
        }">
        <div class="flex items-center justify-between pb-2 border-b">
            <h4 class="font-bold text-gray-600 text-base">Language</h4>
            <button type="button" @click="addLanguage()" class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-lime-500 hover:bg-lime-400"> 
                <span>@svg('icons/course-selection', 'h-4 w-4')</span> 
                <span clas>Add Language</span> 
            </button>
        </div>
        <template x-for="(lang, index) in language">
            <div x-bind:class="lang.newLanguage ? 'bg-yellow-50' : 'bg-gray-50'" class="mt-1 justify-center px-6 border-2 border-gray-300 border-dashed rounded-md">
                @include('admissions.tabs.modals.language')
            </div>
        </template>

        <div x-show="language.length === 0" class="rounded-md bg-yellow-50 p-4 mt-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @svg('icons/exclamation', 'h-5 w-5 text-yellow-400')
                </div>
                <div class="ml-3">
                    <span class="text-sm font-medium text-yellow-800">No languages added!</span>
                    <span class="block sm:inline text-sm text-yellow-700">Please add at least one language.</span>
                </div>
            </div>
        </div>
    </div>
</x-card>


