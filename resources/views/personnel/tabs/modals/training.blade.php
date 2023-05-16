{{-- <div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'training['+index+'][id]'" x-model="t.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Training Type</div>
        <div class="w-4/5">
        @php
            $degreeOptions = collect(\App\Models\PersonnelEducationInfo::$degree)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp

            <x-input type="text" placeholder="training type" x-bind:name="'training['+index+'][type]'" x-model="training.type"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Topic</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="topic" x-bind:name="'training['+index+'][topic]'" x-model="training.topic"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold text-gray-600">Year Completed</div>

        <div class="flex flex-col flex-grow w-4/5" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 _dark:text-gray-400" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'training['+index+'][year_completed]'"
                       class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                       placeholder="Select year completed" x-model="training.year_completed">
            </div>
            @error('training.year_completed')
                <small class="font-bold text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Institution</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="institution name"  x-bind:name="'training['+index+'][institution]'" x-model="training.institution"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Country</div>
        @php
            $countryOptions = \App\Models\Country::all()
                ->map( fn($c) => ['key'=>$c->id, 'label' => $c->name] );
        @endphp
        <div class="w-4/5">
            <x-select :options="$countryOptions" placeholder="select country" x-bind:name="'training['+index+'][country_id]'" x-model="training.country_id"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeTraining(training)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div> --}}









<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6">
    <input type="hidden" x-model="training.id" x-bind:name="'training['+index+'][id]'" >

    <!--training type-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label x-bind:for="'training['+index+'][type]'" class="block text-xs font-medium leading-6 text-gray-900">Training type</label>
        <div>
            <input type="text" x-model="training.type" x-bind:name="'training['+index+'][type]'" x-bind:id="'training['+index+'][type]'" autocomplete="off" placeholder="type" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('training.type')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--topic-->
    <div class="sm:col-span-2">
        <label x-bind:for="'training['+index+'][topic]'" class="block text-xs font-medium leading-6 text-gray-900">Topic</label>
        <div>
            <input type="text" x-model="training.topic" x-bind:name="'training['+index+'][topic]'" x-bind:id="'training['+index+'][topic]'" autocomplete="off" placeholder="topic" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('training.topic')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--completed year-->
    <div class="sm:col-span-2">
        <label x-bind:for="'training['+index+'][year_completed]'" class="block text-xs font-medium leading-6 text-gray-900">Year Completed</label>
        <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500')
                </div>
                <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'training['+index+'][year_completed]'" x-bind:id="'training['+index+'][year_completed]'"
                       class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                       placeholder="select year" x-model="training.year_completed">
            </div>
            @error('training.year_completed')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--institution-->
    <div class="sm:col-span-3">
        <label x-bind:id="'training['+index+'][institution]'" class="block text-xs font-medium leading-6 text-gray-900">Institution</label>
        <div>
            <input type="text" x-model="training.institution" x-bind:name="'training['+index+'][institution]'" x-bind:id="'training['+index+'][institution]'" autocomplete="off" placeholder="institution" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('training.institution')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--country-->
    <div class="sm:col-span-2">
        <label x-bind:for="'training['+index+'][country_id]'" class="block text-xs font-medium leading-6 text-gray-900">Country</label>
        <div>
            <select type="text" x-model="training.country_id" x-bind:name="'training['+index+'][country_id]'" x-bind:id="'training['+index+'][country_id]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($countries as $country )
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
            @error('training.country_id')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="sm:col-span-1">
        <button type="button" @click="removeTraining(training)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>







