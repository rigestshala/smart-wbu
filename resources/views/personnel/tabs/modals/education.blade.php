<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'education['+index+'][id]'" x-model="edu.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Degree:<span class="text-red-500"> *</span></div>
        <div class="w-full">
        @php
            $degreeOptions = collect(\App\Models\PersonnelEducationInfo::$degree)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp

            <x-select x-bind:name="'education['+index+'][degree]'" :options="$degreeOptions" placeholder="Select degree" x-model="edu.degree"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Is Ongoing?</span></div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center">
                <input checked type="radio" value="true" id="is_ongoing"  x-bind:name="'education['+index+'][is_ongoing]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                <label for="is_ongoing" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" value="false" id="is_ongoing"  x-bind:name="'education['+index+'][is_ongoing]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600 ml-4">
                <label for="is_ongoing" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold text-gray-800">Year Completed:<span class="text-red-500"> *</span></div>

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
                <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'education['+index+'][year_completed]'"
                       class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                       placeholder="Select year completed" x-model="edu.year_completed">
            </div>
            @error('education.year_completed')
                <small class="font-bold text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">University:<span class="text-red-500"> *</span></div>
        <div class="w-full">
            <x-input type="text" placeholder="type university name" x-model="edu.university" x-bind:name="'education['+index+'][university]'"></x-input>
        </div>
    </div>


    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Faculty:<span class="text-red-500"> *</span></div>
        <div class="w-full">
            <x-input type="text" placeholder="type faculty name" x-model="edu.faculty" x-bind:name="'education['+index+'][faculty]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Department:<span class="text-red-500"> *</span></div>
        <div class="w-full">
            <x-input type="text" placeholder="type department name" x-model="edu.department" x-bind:name="'education['+index+'][department]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Program:<span class="text-red-500"> *</span></div>
        <div class="w-full">
            <x-input type="text" placeholder="type program name" x-model="edu.program" x-bind:name="'education['+index+'][program]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Country:<span class="text-red-500"> *</span></div>
        @php
            $countryOptions = \App\Models\Country::all()
                ->map( fn($c) => ['key'=>$c->country_id, 'label' => $c->country_name] );
        @endphp
        <div class="w-full">
            <x-select :options="$countryOptions" placeholder="select country" x-model="edu.country_id" x-bind:name="'education['+index+'][country_id]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeEducation(edu)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div>
