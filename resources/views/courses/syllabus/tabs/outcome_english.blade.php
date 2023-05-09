<x-card>
    <div class="px-2">
        <div class="flex items-center justify-between mx-4 pt-5 ">
            <div class="text-sm font-medium text-gray-600">Outcome English</div>
            <div id="addOutcomeEnButton"></div>
        </div>
        <div class="p-4 flex flex-col gap-4" 
            x-data="{
                outcomeEnglish: {{ Js::from( old('outcomeEn') ?? ($course->syllabusEn ? $course->syllabusEn->outcomes()->orderBY('id')->get(): [])) }},
                outcomeEnErrors: {{ Js::from($errors->get('outcomeEn.*')) }},
                getOutcomeEnError(id, prop){
                    return this.outcomeEnErrors[`outcomeEn.${id}.${prop}`]
                },
                addOutcomeEn(){
                    this.outcomeEnglish.push(
                        {
                            id: null,
                            text: '',
                        }
                    );
                },
                removeOutcome(otc){

                    if(this.outcomeEnglish.length == 1)  return;

                    let position = this.outcomeEnglish.indexOf(otc);
                    this.outcomeEnglish.splice(position, 1);
                }
            }"
            x-init="() => {
                if (outcomeEnglish.length == 0) addOutcomeEn()
            }"
            >
            <template x-for="(otc, index) in outcomeEnglish">
                <div class="mt-1 justify-center rounded-md">
                    @include('courses.syllabus.tabs.modals.outcome_english')
                </div>
            </template>

            <template x-if="!syllabusLocked">
                <template x-teleport="#addOutcomeEnButton">
                    <a class="cursor-pointer select-none bg-lime-400 hover:bg-lime-500 text-sm text-gray-50 px-2 py-1 rounded" @click="addOutcomeEn()">Add New Outcome</a>
                </template>
            </template>
        </div>
    </div>
</x-card>