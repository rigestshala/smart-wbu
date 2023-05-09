<x-card>
    <div class="px-2">
        <div class="flex items-center justify-between mx-4 pt-5 ">
            <div class="text-sm font-medium text-gray-600">Outcome Albanian</div>
            <div id="addOutcomeAlbButton"></div>
        </div>
        <div class="p-4 flex flex-col gap-4" 
            x-data="{
                outcomeAlbanian: {{ Js::from( old('outcomeAlb') ?? ($course->syllabusAlb ? $course->syllabusAlb->outcomes()->orderBY('id')->get(): [])) }},
                outcomeAlbErrors: {{ Js::from($errors->get('outcomeAlb.*')) }},
                getOutcomeAlbError(id, prop){
                    return this.outcomeAlbErrors[`outcomeAlb.${id}.${prop}`]
                },
                addOutcomeAlb(){
                    this.outcomeAlbanian.push(
                        {
                            id: null,
                            text: '',
                        }
                    );
                },
                removeOutcome(otc){

                    if(this.outcomeAlbanian.length == 1)  return;

                    let position = this.outcomeAlbanian.indexOf(otc);
                    this.outcomeAlbanian.splice(position, 1);
                }
            }"
            x-init="() => {
                if (outcomeAlbanian.length == 0) addOutcomeAlb()
            }"
            >
            <template x-for="(otc, index) in outcomeAlbanian">
                <div class="mt-1 justify-center rounded-md">
                    @include('courses.syllabus.tabs.modals.outcome_albanian')
                </div>
            </template>

            <template x-if="!syllabusLocked">
                <template x-teleport="#addOutcomeAlbButton">
                    <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addOutcomeAlb()">Add New Outcome</a>
                </template>
            </template>
        </div>
    </div>
</x-card>