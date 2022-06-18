<div class="col-span-3 md:col-span-2 p-4 space-y-3"
    x-data="{
        personnel_positions: {{ Js::from( \DB::table('personnel_roles')
            ->get()
            ->groupBy('prole_type')
            ->keyBy(fn($v, $k) => $k == 1 ? 'Administrative' : ($k == 2 ? 'Academic' : 'Council'))  ) }},
        school_units: {{ Js::from( \DB::table('school_units')
            ->get()
            ->groupBy('unit_type_id')
            ->keyBy(fn($v, $k) => $k == 1 ? 'Administrative' : ($k == 2 ? 'Academic' : 'Council'))  ) }},    
    }">
    <input type="hidden" x-bind:name="'appointment['+index+'][id]'" x-model="app.id">

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Role type</div>
        @php
             $roleTypeOptions = collect(\App\Models\PersonnelAppointment::$role_type)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-full">
            <x-select :options="$roleTypeOptions" placeholder="select role type" x-model="app.role_type" x-bind:name="'appointment['+index+'][role_type]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Position</div>
        <div class="w-full">    
            <select x-bind:name="'appointment['+index+'][position]'" placeholder="placeholder" x-model="app.position" class="bg-gray-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                <option value="" selected disabled x-text="'Select an ' + app.role_type + ' position'"></option>
                <template x-for="type in ['Administrative', 'Academic', 'Council']">
                    <template x-if="app.role_type == type">
                        <template x-for="ad in personnel_positions[type]">
                            <option x-text="ad.prole_name" :selected="ad.prole_id == app.position" x-bind:value="ad.prole_id"></option>
                        </template>
                    </template>
                </template>
            </select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Unit</div>
        <div class="w-full">
            {{-- <x-select :options="$administrative_units" placeholder="select unit" x-model="app.unit" x-bind:name="'appointment['+index+'][unit]'"></x-select> --}}
        
            <select x-bind:name="'appointment['+index+'][unit]'" placeholder="select unit" x-model="app.unit" class="bg-gray-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                <option value="" selected disabled x-text="'Select an ' + app.role_type + ' unit'"></option>
                <template x-if="app.role_type == 'Administrative'">
                    <template x-for="ad in school_units.Administrative">
                        <option x-text="ad.unit_name" x-bind:value="ad.unit_id"></option>
                    </template>
                </template>
                <template x-if="app.role_type == 'Academic'">
                    <template x-for="ac in school_units.Academic">
                        <option x-text="ac.unit_name" x-bind:value="ac.unit_id"></option>
                    </template>
                </template>
                <template x-if="app.role_type == 'Council'">
                    <template x-for="c in school_units.Council">
                        <option x-text="c.unit_name" x-bind:value="c.unit_id"></option>
                    </template>
                </template>
            </select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Appointment type</div>
        @php
             $appTypeOptions = collect(\App\Models\PersonnelAppointment::$appointment_type)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-full">
            <x-select :options="$appTypeOptions" placeholder="select appointment type" x-model="app.appointment_type" x-bind:name="'appointment['+index+'][appointment_type]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Is main?</div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center">
                <input type="radio" x-model="app.is_main" value="1" x-bind:name="'appointment['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                <label :for="'appointment['+index+'][is_main]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" x-model="app.is_main" value="0" x-bind:name="'appointment['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600 ml-4">
                <label :for="'appointment['+index+'][is_main]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
            </div>
        </div>
    </div>


    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold text-gray-800">Start date:<span class="text-red-500"> *</span></div>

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
                <input datepicker datepicker-format="yyyy-mm-dd" type="text" x-model="app.start_date" x-bind:name="'appointment['+index+'][start_date]'"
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
        <div class="md:w-44 font-bold text-gray-800">End date:<span class="text-red-500"> *</span></div>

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
                <input datepicker datepicker-format="yyyy-mm-dd" type="text" x-model="app.end_date" x-bind:name="'appointment['+index+'][end_date]'" value="elsid"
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

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeAppointment(app)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div>



