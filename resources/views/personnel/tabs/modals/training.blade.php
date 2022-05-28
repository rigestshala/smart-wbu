<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'training['+index+'][id]'" x-model="t.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Training Type</div>
        <div class="w-full">
        {{-- @php
            $degreeOptions = collect(\App\Models\PersonnelEducationInfo::$degree)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp --}}
        
            <x-input type="text" placeholder="training type" x-bind:name="'training['+index+'][type]'" x-model="t.type"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Topic</div>
        <div class="w-full">
            <x-input type="text" placeholder="topic" x-bind:name="'training['+index+'][topic]'" x-model="t.topic"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold text-gray-800">Year Completed</div>

        <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'training['+index+'][year_completed]'"
                       class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                       placeholder="Select year completed" x-model="t.year_completed">
            </div>
            @error('training.year_completed')
                <small class="font-bold text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Institution</div>
        <div class="w-full">
            <x-input type="text" placeholder="institution name"  x-bind:name="'training['+index+'][institution]'" x-model="t.institution"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Country</div>
        @php
            $countryOptions = \App\Models\Country::all()
                ->map( fn($c) => ['key'=>$c->country_id, 'label' => $c->country_name] );
        @endphp
        <div class="w-full">
            <x-select :options="$countryOptions" placeholder="select country" x-bind:name="'training['+index+'][country_id]'" x-model="t.country_id"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeTraining(t)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div>



