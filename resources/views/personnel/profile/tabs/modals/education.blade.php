<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6" x-data="{
    educationErrors: {{ Js::from($errors->get('education.*')) }},
        getEducationError(id, prop){
            return this.educationErrors[`education.${id}.${prop}`]
        }
    }">
    <input type="hidden" x-model="edu.id" x-bind:name="'education['+index+'][id]'">
    <!--degree-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label for="degree" class="block text-xs font-medium leading-6 text-gray-900">Degree <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="edu.degree" x-bind:name="'education['+index+'][degree]'" id="degree" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option value="">select</option>
                <option value="bachelor">BA - Bachelor</option>
                <option value="master">MA - Master</option>
                <option value="phd">PhD - Doctorate</option>
            </select>
            <template x-for="error of getEducationError(index,'degree')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--is ongoing-->
    <div class="sm:col-span-2">
        <label for="is-ongoing" class="block text-xs font-medium leading-6 text-gray-900">Is Ongoing? <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="edu.is_ongoing" x-bind:name="'education['+index+'][is_ongoing]'" id="is-ongoing" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option value="empty">select</option>
                <option value="true">Yes</option>
                <option value="false">No</option>
            </select>
            <template x-for="error of getEducationError(index,'is_ongoing')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--completed year-->
    <div class="sm:col-span-2">
        <label for="postal-code" class="block text-xs font-medium leading-6 text-gray-900">Year Completed <span class="text-red-500 text-base">*</span></label>
        <template x-if="edu.is_ongoing == 'false' || edu.is_ongoing == false">
            <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } console.log(edu.is_ongoing) }">
                {{-- <span x-text="JSON.stringify(edu.is_ongoing != 'false')"></span> --}}
                <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500')
                        </div>
                        <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'education['+index+'][year_completed]'"
                            class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            placeholder="select year" x-model="edu.year_completed">
                    </div>
                <template x-for="error of getEducationError(index,'year_completed')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </template>
        <template x-if="edu.is_ongoing != 'false' && edu.is_ongoing != 'empty' && edu.is_ongoing != false">
            <div>
                <div class="bg-lime-200 text-lime-700 text-sm block w-full font-semibold rounded-md border-0 py-1.5 pl-3">currently ongoing</div>
                <input type="text" hidden x-bind:name="'education['+index+'][year_completed]'" value="">
            </div>
        </template>
        <template x-if="edu.is_ongoing == 'empty'">
            <div>
                <div class="bg-red-100 text-red-500 text-sm block w-full font-semibold rounded-md border-0 py-1.5 pl-3">select is ongoing status</div>
                <input type="text" hidden x-bind:name="'education['+index+'][year_completed]'" value="">
            </div>
        </template>
    </div>




    <!--university-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label for="university" class="block text-xs font-medium leading-6 text-gray-900">University <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="edu.university" x-bind:name="'education['+index+'][university]'" id="university" autocomplete="off" placeholder="university" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getEducationError(index,'university')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--faculty-->
    <div class="sm:col-span-2">
        <label for="faculty" class="block text-xs font-medium leading-6 text-gray-900">Faculty <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="edu.faculty" x-bind:name="'education['+index+'][faculty]'" id="faculty" autocomplete="off" placeholder="faculty" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getEducationError(index,'faculty')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--department-->
    <div class="sm:col-span-2">
        <label for="department" class="block text-xs font-medium leading-6 text-gray-900">Department <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="edu.department" x-bind:name="'education['+index+'][department]'" id="department" placeholder="department" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getEducationError(index,'department')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>


    <!--program-->
    <div class="sm:col-span-3">
        <label for="program" class="block text-xs font-medium leading-6 text-gray-900">Program <span class="text-red-500 text-base">*</span></label>
        <div>
            <input type="text" x-model="edu.program" x-bind:name="'education['+index+'][program]'" id="program" autocomplete="off" placeholder="program" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getEducationError(index,'program')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--country-->
    <div class="sm:col-span-2">
        <label for="country" class="block text-xs font-medium leading-6 text-gray-900">Country <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="edu.country_id" x-bind:name="'education['+index+'][country_id]'" id="country" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($countries as $country )
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
            <template x-for="error of getEducationError(index,'country_id')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="sm:col-span-1">
        <button type="button" @click="removeEducation(edu)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>
