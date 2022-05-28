<x-card title="Training Information">
    <div class="p-4 flex flex-col gap-4" 
        x-data="{
            training: {{ Js::from($personnel->training_info) }},
            addTraining(){
                this.training.push(
                    {
                        id: null,
                        training_type: '',
                        topic: '',
                        year_completed: '',
                        institution: '',
                        country_id: null,
                    }
                );
            },
            removeTraining(t){

                let position = this.training.indexOf(t);
                this.training.splice(position, 1);
            }
        }"
    >
        <template x-for="(t, index) in training">
            <div class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                @include('personnel.tabs.modals.training')
            </div>
        </template>

        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 hover:border-gray-400 border-gray-300 cursor-pointer border-dashed rounded-md bg-gray-50"
             @click="addTraining()">
            <div class="space-y-1 text-center">
                @svg('icons/course-selection', 'mx-auto h-12 w-12 text-gray-400')
                <div class="flex text-sm text-gray-600">
                   Add Training
                </div>
            </div>
        </div>
    </div>
</x-card>
