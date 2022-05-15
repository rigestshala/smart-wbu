<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Degree</div>
        @php
            $degreeOptions = collect(\App\Models\PersonnelEducationInfo::$degree)
                ->map( fn($d, $k) => ['key'=>$k, 'label' => $d] );
        @endphp
        <x-select :options="$degreeOptions" placeholder="Select degree" :value="null"></x-select>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Is Ongoing?</div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center">
                <input type="checkbox" id="is_ongoing" name="is_ongoing"
                       class="focus:ring-red-800 h-4 w-4 text-red-900 border-gray-300 rounded">
                <label for="is_ongoing" class="ml-2 font-medium text-gray-600">This education is not completed
                    yet</label>
            </div>
            <div>
                @if($errors->has('is_ongoing'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('is_ongoing')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold text-gray-800">Year Completed</div>

        <div class="flex flex-col flex-grow" x-init="initDatepicker()">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input datepicker type="text" name="birthdate"
                       class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                       placeholder="Select year completed">
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">University</div>
        <x-input type="text" name="university[]" placeholder="type university name"></x-input>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Faculty</div>
        <x-input type="text" name="faculty[]" placeholder="type faculty name"></x-input>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Department</div>
        <x-input type="text" name="department[]" placeholder="type department name"></x-input>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Program</div>
        <x-input type="text" name="program[]" placeholder="type program name"></x-input>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Country</div>
        @php
            $countryOptions = \App\Models\Country::all()
                ->map( fn($c) => ['key'=>$c->countryId, 'label' => $c->country_name] );
        @endphp
        <x-select :options="$countryOptions" placeholder="select country" :value="null"></x-select>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-secondary-button class="flex gap-2 items-center" type="button">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-secondary-button>
    </div>
</div>
