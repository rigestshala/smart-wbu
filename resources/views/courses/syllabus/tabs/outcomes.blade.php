<x-card>
    <div class="pt-4">
        <div class="sm:flex sm:items-center mx-4 pt-5">
            <div class="sm:flex-auto">
              <h1 class="text-base font-semibold leading-6 text-gray-900">Outcomes</h1>
              <p class="text-sm text-gray-700">Results and expectations</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <div id="addOutcomeButton"></div>
            </div>
        </div>
        <div class="p-4 flex flex-col gap-3" 
            x-data="{
                outcomesAlb: {{ Js::from( old('outcomesAlb') ?? $outcomesAlb) }},
                outcomesEn: {{ Js::from( old('outcomesEn') ?? $outcomesEn) }},
                outcomeAlbErrors: {{ Js::from($errors->get('outcomesAlb.*')) }},
                outcomeEnErrors: {{ Js::from($errors->get('outcomesEn.*')) }},
                getOutcomeAlbError(id, prop){
                    return this.outcomeAlbErrors[`outcomesAlb.${id}.${prop}`]
                },
                getOutcomeEnError(id, prop){
                    return this.outcomeEnErrors[`outcomesEn.${id}.${prop}`]
                },
                addOutcome(){
                    this.outcomesAlb.push(
                        {
                            id: null,
                            text: '',
                        }
                    );
                    this.outcomesEn.push(
                        {
                            id: null,
                            text: '',
                        }
                    );
                },
                removeOutcome(otc){

                    if(this.outcomesAlb.length == 1 || this.outcomesEn.length == 1)  return;

                    let position = this.outcomesAlb.indexOf(otc);
                   
                    this.outcomesAlb.splice(position, 1);
                    this.outcomesEn.splice(position, 1);
                }
            }"
            x-init="() => {
                if (outcomesAlb?.length == 0 || outcomesEn?.length == 0) addOutcome()
            }"
            >
            <div class="col-span-full -mt-4">
                <span class="relative -bottom-5 ml-4 bg-green-100 text-green-800 text-sm font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Albanian</span>
                <div class="mt-2 rounded-lg border border-dashed border-gray-900/25 p-5">
                    <template x-for="(otc, index) in outcomesAlb">
                        @include('courses.syllabus.tabs.modals.outcomes_albanian')
                    </template>
                </div>
            </div>
            <div class="col-span-full">
                <span class="relative -bottom-5 ml-4 bg-green-100 text-green-800 text-sm font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">English</span>
                <div class="mt-2 rounded-lg border border-dashed border-gray-900/25 p-5">
                    <template x-for="(otc, index) in outcomesEn">
                        @include('courses.syllabus.tabs.modals.outcomes_english')
                    </template>
                </div>
            </div>
            <template x-if="true || (syllabusContentState != 'not-submitted' && !isDepartmentHead)">
                <template x-teleport="#addOutcomeButton">
                    <button type="button" @click="addOutcome()" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-xs px-3 py-1.5 text-center">Add New Outcome</button>
                </template>
            </template>
        </div>
    </div>
</x-card>