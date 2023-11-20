<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6" 
    x-data="{
            trainingErrors: {{ Js::from($errors->get('training.*')) }},
            getTrainingError(id, prop){
                return this.trainingErrors[`training.${id}.${prop}`]
            }
        }">
    <input type="hidden" x-model="training.id" x-bind:name="'training['+index+'][id]'" >

    <!--training type-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label x-bind:for="'training['+index+'][type]'" class="block text-xs font-medium leading-6 text-gray-900">Training type <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="training.type" x-bind:name="'training['+index+'][type]'" x-bind:id="'training['+index+'][type]'" autocomplete="off" placeholder="type" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getTrainingError(index,'type')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--topic-->
    <div class="sm:col-span-2">
        <label x-bind:for="'training['+index+'][topic]'" class="block text-xs font-medium leading-6 text-gray-900">Topic <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="training.topic" x-bind:name="'training['+index+'][topic]'" x-bind:id="'training['+index+'][topic]'" autocomplete="off" placeholder="topic" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getTrainingError(index,'topic')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--completed year-->
    <div class="sm:col-span-2">
        <label x-bind:for="'training['+index+'][year_completed]'" class="block text-xs font-medium leading-6 text-gray-900">Year Completed <span class="text-red-500 text-base">*</span></label>
        <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500')
                </div>
                <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'training['+index+'][year_completed]'" x-bind:id="'training['+index+'][year_completed]'"
                       class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                       placeholder="select year" x-model="training.year_completed">
            </div>
            <template x-for="error of getTrainingError(index,'year_completed')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--institution-->
    <div class="sm:col-span-3">
        <label x-bind:id="'training['+index+'][institution]'" class="block text-xs font-medium leading-6 text-gray-900">Institution <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="training.institution" x-bind:name="'training['+index+'][institution]'" x-bind:id="'training['+index+'][institution]'" autocomplete="off" placeholder="institution" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getTrainingError(index,'institution')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--country-->
    <div class="sm:col-span-2">
        <label x-bind:for="'training['+index+'][country_id]'" class="block text-xs font-medium leading-6 text-gray-900">Country <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="training.country_id" x-bind:name="'training['+index+'][country_id]'" x-bind:id="'training['+index+'][country_id]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($countries as $country )
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
            <template x-for="error of getTrainingError(index,'country_id')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="sm:col-span-1">
        <button type="button" @click="removeTraining(training)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>







