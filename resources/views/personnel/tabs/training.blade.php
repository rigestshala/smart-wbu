<x-card>
<div x-data="{
        trainings: {{ Js::from( old('training') ?? $trainings) }},
        addTraining(){
            const newTraining = {
                id: null,
                type: '',
                topic: '',
                year_completed: '',
                institution: '',
                country_id: 3,
                newTraining: true,
            };
            this.trainings.push(newTraining);
        },
        removeTraining(training){
            let position = this.trainings.indexOf(training);
            this.trainings.splice(position, 1);
        },
    }">
        
   
    <div class="px-4 py-2 sm:flex sm:items-center border-b border-gray-200">
        <div class="sm:flex-auto">
            <h1 class="text-lg font-semibold leading-6 text-gray-900">Trainings</h1>
            <p class="mb-1 text-sm text-gray-700">Here you can add an update personnel trainings.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button type="button" @click="addTraining()" class="rounded bg-lime-500 px-2 py-1 text-sm font-semibold text-white shadow-sm hover:bg-lime-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lime-500">Add training</button>
        </div>
    </div>
    <div class="p-4 flex flex-col gap-4">
        <template x-for="(training, index) in trainings">
            <div x-bind:class="(training.newTraining || !training.id) ? 'bg-cyan-100' : 'bg-yellow-50'" class="mt-1 justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                @include('personnel.tabs.modals.training')
            </div>
        </template>

        <div x-show="trainings.length === 0" class="rounded-md bg-yellow-50 p-4 mt-4">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                @svg('icons/exclamation', 'h-5 w-5 text-yellow-400')
              </div>
              <div class="ml-3">
                <span class="text-sm font-medium text-yellow-800">No trainings added!</span>
                <span class="block sm:inline text-sm text-yellow-700">Please add at least one training.</span>
              </div>
            </div>
        </div>
    </div>
</div>
</x-card>
