{{-- <div class="col-span-3 md:col-span-2 p-4 space-y-3"
    x-data="{
        personnelPositions: {{ Js::from($personnelPositions) }},
        schoolUnits: {{ Js::from($schoolUnits) }},    
    }">
    <input type="hidden" x-bind:name="'appointment['+index+'][id]'" x-model="app.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Role type</div>
        @php
             $roleTypeOptions = collect(\App\Models\PersonnelAppointment::$role_type)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-4/5">
            <x-select x-bind:disabled="!activeTab" :options="$roleTypeOptions" placeholder="select role type" x-model="app.role_type" x-bind:name="'appointment['+index+'][role_type]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Position</div>
        <div class="w-4/5">    
            <select x-bind:disabled="!activeTab" x-bind:name="'appointment['+index+'][position]'" placeholder="placeholder" x-model="app.position" class="bg-gray-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                <option selected disabled x-text="'Select an ' + app.role_type + ' position'"></option>
                <template x-for="type in ['administrative', 'academic', 'council']">
                    <template x-if="app.role_type == type">
                        <template x-for="ad in personnelPositions[type]">
                            <option x-text="ad.name" :selected="ad.id == app.position" x-bind:value="ad.id"></option>
                        </template>
                    </template>
                </template>
            </select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Unit</div>
        <div class="w-4/5">
            <select x-bind:disabled="!activeTab" x-bind:name="'appointment['+index+'][unit]'" placeholder="select unit" x-model="app.unit" class="bg-gray-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                <option value="" selected disabled x-text="'Select an ' + app.role_type + ' unit'"></option>
                <template x-for="type in ['administrative', 'academic', 'council']">
                    <template x-if="app.role_type == type">
                        <template x-for="ad in schoolUnits.administrative">
                            <option x-text="ad.name" :selected="ad.id == app.unit" x-bind:value="ad.id"></option>
                        </template>
                    </template>
                </template>
            </select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Appointment type</div>
        @php
             $appTypeOptions = collect(\App\Models\PersonnelAppointment::$appointment_type)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-4/5">
            <x-select x-bind:disabled="!activeTab" :options="$appTypeOptions" placeholder="select appointment type" x-model="app.appointment_type" x-bind:name="'appointment['+index+'][appointment_type]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Is main?</div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center">
                <input type="radio" :disabled="!app.is_active" x-model="app.is_main" value="1" x-bind:name="'appointment['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                <label :for="'appointment['+index+'][is_main]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" :disabled="!app.is_active" x-model="app.is_main" value="0" x-bind:name="'appointment['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600 ml-4">
                <label :for="'appointment['+index+'][is_main]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
            </div>
        </div>
    </div>


    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold text-gray-600">Start date</div>

        <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 _dark:text-gray-400" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input x-bind:disabled="!activeTab" datepicker datepicker-format="yyyy-mm-dd" type="text" x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'"
                class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                placeholder="Select start date">
            </div>
            @error('appointment.start_date')
                <small class="font-bold text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold text-gray-600">End date</div>

        <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 _dark:text-gray-400" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input x-bind:disabled="!activeTab" datepicker datepicker-format="yyyy-mm-dd" type="text" x-model="app.end_date" x-bind:name="'appointment['+index+'][end_date]'" value="elsid"
                class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                placeholder="Select end date">
            </div>
            @error('appointment.end_date')
                <small class="font-bold text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <template x-if="app.is_active">
        <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
            <x-danger-button class="flex gap-2 items-center" type="button" @click="removeAppointment(app)">
                @svg('icons/trash', 'h-6 w-6') Remove
            </x-danger-button>
        </div>
    </template>    
</div> --}}


<div x-data="{personnelPositions: {{ Js::from($personnelPositions) }}, schoolUnits: {{ Js::from($schoolUnits) }} }">
    {{-- <span x-text="JSON.stringify(app.is_end_date_approaching)"></span> --}}
    <template x-if="app.is_end_date_approaching && activeTab">
        <div class="flex p-2 mb-4 text-sm text-red-600 border border-red-300 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Attention!!</span> This appointment end date is approaching. Please update end date if you want to leave it active.
            </div>
        </div>
    </template>
  
    <div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-8">

        <template x-if="activeTab">
            <input type="hidden" x-bind:disabled="!activeTab" x-model="app.id" x-bind:value="app.id" x-bind:name="'appointment['+index+'][id]'">
        </template>

        <!--role type-->
        <div class="sm:col-span-2 sm:col-start-1">
            <label x-bind:for="'appointment['+index+'][role_type]'" class="block text-xs font-medium leading-6 text-gray-900">Role type</label>
            <div>
                <select type="text" x-bind:disabled="!activeTab" x-model="app.role_type" x-bind:name="'appointment['+index+'][role_type]'" x-bind:id="'appointment['+index+'][role_type]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option disabled selected value="">select role type</option>
                    <option value="administrative">Administrative</option>
                    <option value="academic">Academic</option>
                    <option value="council">Council</option>
                </select>
            </div>
        </div>

        <!--position-->
        <div class="sm:col-span-2">
            <label x-bind:for="'appointment['+index+'][position]'" class="block text-xs font-medium leading-6 text-gray-900">Position</label>
            <div>
                <select type="text" x-bind:disabled="!activeTab || app.role_type == ''" x-model="app.position" x-bind:name="'appointment['+index+'][personnel_role_id]'"  x-bind:id="'appointment['+index+'][position]'"  autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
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
        </div>

        <!--unit-->
        <div class="sm:col-span-4">
            <label x-bind:for="'appointment['+index+'][unit]'" class="block text-xs font-medium leading-6 text-gray-900">Unit</label>
            <div>
                <select type="text" x-bind:disabled="!activeTab || app.role_type == ''" x-model="app.unit" x-bind:name="'appointment['+index+'][school_unit_id]'" x-bind:id="'appointment['+index+'][unit]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option value="" selected disabled x-text="'select an ' + app.role_type + ' unit'"></option>
                    <template x-for="type in ['administrative', 'academic', 'council']">
                        <template x-if="app.role_type == type">
                            <template x-for="unit in schoolUnits[type]">
                                <option x-bind:selected="unit.id == app.school_unit_id" x-bind:value="unit.id" x-text="unit.name"></option>
                            </template>
                        </template>
                    </template>
                </select>
            </div>
        </div>


        <!--type-->
        <div class="sm:col-span-2 sm:col-start-1">
            <label x-bind:for="'appointment['+index+'][appointment_type]'" class="block text-xs font-medium leading-6 text-gray-900">Appointment  type</label>
            <div>
                <select type="text" x-bind:disabled="!activeTab" x-model="app.appointment_type" x-bind:name="'appointment['+index+'][appointment_type]'" x-bind:id="'appointment['+index+'][appointment_type]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option disabled selected>select</option>
                    <option value="appointed">Appointed</option>
                    <option value="acting">Acting</option>
                    <option value="ex_officio">Ex officio</option>
                </select>
            </div>
        </div>

        <!--start date-->
        <div class="sm:col-span-2">
            <label x-bind:for="'appointment['+index+'][start_date]'" class="block text-xs font-medium leading-6 text-gray-900">Start date</label>
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                    </div>
                    <input x-bind:disabled="!activeTab" x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'" x-bind:id="'appointment['+index+'][start_date]'" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="start date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                </div>
                @error('test')
                    <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
            {{-- <input type="date" value="" x-bind:disabled="!activeTab" x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"> --}}
        </div>


        <!--end date-->
        <div class="sm:col-span-2">
            <label x-bind:for="'appointment['+index+'][end_date]'" class="block text-xs font-medium leading-6 text-gray-900">End date</label>
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                    </div>
                    <input x-bind:disabled="!activeTab" x-model="app.end_date" x-bind:name="'appointment['+index+'][end_date]'" x-bind:id="'appointment['+index+'][end_date]'" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="end date" class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                </div>
                @error('test')
                    <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!--is main-->
        <div class="sm-col-span-1">
            <label x-bind:for="'appointment['+index+'][is_main]'" class="block text-xs font-medium leading-6 text-gray-900">Is main?</label>
            <div>
                <select type="text" x-bind:disabled="!activeTab" x-model="app.is_main" x-bind:name="'appointment['+index+'][is_main]'" x-bind:id="'appointment['+index+'][is_main]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option disabled selected>select</option>
                    <option value="true">Yes</option>
                    <option value="false">No</option>
                </select>
            </div>
        </div>

        <div class="sm:col-span-1">
            <button type="button" @click="removeAppointment(app)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
        </div>

    </div>
</div>







