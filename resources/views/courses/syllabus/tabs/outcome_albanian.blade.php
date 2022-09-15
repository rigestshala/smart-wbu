<x-card title="Outcome Albanian">
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            outcomeAlbanian: {{ Js::from( old('outcomeAlbanian') ?? $course->syllabuses) }},
            addOutcomeAlb(){
                this.outcomeAlbanian.push(
                    {
                        id: null,
                        text: '',
                    }
                );
            },
            removeOutcome(otc){

                let position = this.outcomeAlbanian.indexOf(otc);
                this.outcomeAlbanian.splice(position, 1);
            }
        }"
        >
        <template x-for="(otc, index) in outcomeAlbanian">
            <div class="mt-1 justify-center rounded-md">
                @include('courses.syllabus.tabs.modals.outcome_albanian')
            </div>
        </template>

        <div class="mt-1 flex justify-center px-6 py-2 border-2 hover:border-gray-400 border-dashed border-gray-300 cursor-pointer rounded-md bg-gray-50"
             @click="addOutcomeAlb()">
            <div class="space-y-1 text-center">
                @svg('icons/course-selection', 'mx-auto h-10 w-10 text-gray-400')
                <div class="flex text-sm text-gray-600">
                   Add Outcome
                </div>
            </div>
        </div>
    </div>
</x-card>