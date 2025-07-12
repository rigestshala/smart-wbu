<div 
    x-data="{
        personnelPositions: {{ Js::from($personnelPositions) }}, 
        schoolUnits: {{ Js::from($schoolUnits) }},
        appointmentErrors: {{ Js::from($errors->get('appointment.*')) }},
        getAppointmentError(id, prop){
            return this.appointmentErrors[`appointment.${id}.${prop}`]
        }
    }" x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
    <template x-if="app.is_end_date_approaching">
        <div class="flex p-2 mb-4 text-sm text-red-600 border border-red-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-red-400 _dark:border-red-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Attention!!</span> This appointment end date is approaching. Please update end date if you want to leave it active.
            </div>
        </div>
    </template>
  
    <div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-8">

        <input type="hidden" x-model="app.id" x-bind:value="app.id" x-bind:name="'appointment['+index+'][id]'">

        <!--role type-->
        <div class="sm:col-span-2 sm:col-start-1">
            <label x-bind:for="'appointment['+index+'][role_type]'" class="block text-xs font-medium leading-6 text-gray-900">Role type <span class="text-red-500 text-base">*</span></label>
            <div>
                <select type="text" x-model="app.role_type" x-bind:name="'appointment['+index+'][role_type]'" x-bind:id="'appointment['+index+'][role_type]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option disabled selected value="">select role type</option>
                    <option value="administrative">Administrative</option>
                    <option value="academic">Academic</option>
                    <option value="council">Council</option>
                </select>
                <template x-for="error of getAppointmentError(index,'role_type')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </div>

        <!--position-->
        <div class="sm:col-span-2">
            <label x-bind:for="'appointment['+index+'][position]'" class="block text-xs font-medium leading-6 text-gray-900">Position <span class="text-red-500 text-base">*</span></label>
            <div>
                <select type="text" x-bind:disabled="app.role_type == ''" x-model="app.personnel_role_id" x-bind:name="'appointment['+index+'][personnel_role_id]'"  x-bind:id="'appointment['+index+'][position]'"  autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option selected disabled value="" x-text="'select ' + app.role_type + ' position'"></option>
                    <template x-for="type in ['administrative', 'academic', 'council']">
                        <template x-if="app.role_type == type">
                            <template x-for="position in personnelPositions[type]">
                                <option x-bind:value="position.id" x-bind:selected="position.id == app.personnel_role_id" x-text="position.name"></option>
                            </template>
                        </template>
                    </template>
                </select>
            </div>
            <template x-for="error of getAppointmentError(index,'personnel_role_id')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>

        <!--unit-->
        <div class="sm:col-span-4">
            <label x-bind:for="'appointment['+index+'][unit]'" class="block text-xs font-medium leading-6 text-gray-900">Unit <span class="text-red-500 text-base">*</span></label>
            <div>
                <select type="text" x-bind:disabled="app.role_type == ''" x-model="app.school_unit_id" x-bind:name="'appointment['+index+'][school_unit_id]'" x-bind:id="'appointment['+index+'][unit]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option value="" selected disabled x-text="'select an ' + app.role_type + ' unit'"></option>
                    <template x-for="type in ['administrative', 'academic', 'council']">
                        <template x-if="app.role_type == type">
                            <template x-for="unit in schoolUnits[type]">
                                <option x-bind:selected="unit.id == app.school_unit_id" x-bind:value="unit.id" x-text="unit.name"></option>
                            </template>
                        </template>
                    </template>
                </select>
                <template x-for="error of getAppointmentError(index,'school_unit_id')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </div>


        <!--type-->
        <div class="sm:col-span-2 sm:col-start-1">
            <label x-bind:for="'appointment['+index+'][appointment_type]'" class="block text-xs font-medium leading-6 text-gray-900">Appointment type <span class="text-red-500 text-base">*</span></label>
            <div>
                <select type="text" x-model="app.appointment_type" x-bind:name="'appointment['+index+'][appointment_type]'" x-bind:id="'appointment['+index+'][appointment_type]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option disabled selected>select</option>
                    <option value="appointed">Appointed</option>
                    <option value="acting">Acting</option>
                    <option value="ex_officio">Ex officio</option>
                </select>
                <template x-for="error of getAppointmentError(index,'appointment_type')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </div>

        <!--start date-->
        <div class="sm:col-span-2">
            <label x-bind:for="'appointment['+index+'][start_date]'" class="block text-xs font-medium leading-6 text-gray-900">Start date <span class="text-red-500 text-base">*</span></label>
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                    </div>
                    <input x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'" x-bind:id="'appointment['+index+'][start_date]'" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="start date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                </div>
                <template x-for="error of getAppointmentError(index,'start_date')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </div>


        <!--end date-->
        <div class="sm:col-span-2">
            <label x-bind:for="'appointment['+index+'][end_date]'" class="block text-xs font-medium leading-6 text-gray-900">End date <span class="text-red-500 text-base">*</span></label>
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                    </div>
                    <input x-model="app.end_date" x-bind:name="'appointment['+index+'][end_date]'" x-bind:id="'appointment['+index+'][end_date]'" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="end date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                </div>
                <template x-for="error of getAppointmentError(index,'end_date')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </div>

        <!--is main-->
        <div class="sm-col-span-1">
            <label x-bind:for="'appointment['+index+'][is_main]'" class="block text-xs font-medium leading-6 text-gray-900">Is main? <span class="text-red-500 text-base">*</span></label>
            <div>
                <select type="text" x-model="app.is_main" x-bind:name="'appointment['+index+'][is_main]'" x-bind:id="'appointment['+index+'][is_main]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option selected disabled>select</option>
                    <option value="true">Yes</option>
                    <option value="false">No</option>
                </select>
                <template x-for="error of getAppointmentError(index,'is_main')">
                    <small class="font-bold text-xs text-red-500" x-text="error"></small>
                </template>
            </div>
        </div>

        <div class="sm:col-span-1">
            <button type="button" @click="removeAppointment(app)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
        </div>

    </div>
</div>







