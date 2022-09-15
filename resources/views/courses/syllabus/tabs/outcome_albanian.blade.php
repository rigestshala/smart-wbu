<x-card>
    <div class="flex items-center justify-between mx-4 pt-5 ">
        <div class="text-sm font-medium text-gray-600 border-b border-blue-200 bg-blue-50 rounded py-1 px-2">Outcome Albanian</div>
        <div id="addOutcomeAlbButton"></div>
    </div>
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

        <template x-teleport="#addOutcomeAlbButton">
            <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addOutcomeAlb()">Add New Outcome</a>
        </template>
    </div>
</x-card>