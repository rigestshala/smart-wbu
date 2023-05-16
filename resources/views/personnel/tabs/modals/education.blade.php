{{-- <div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'education['+index+'][id]'" x-model="edu.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Degree</div>
        <div class="w-4/5">
            @php
                $degreeOptions = collect(\App\Models\PersonnelEducationInfo::$degree)
                    ->map( fn($t) => ['key'=>$t, 'label' => $t] );
            @endphp
            <x-select x-bind:name="'education['+index+'][degree]'" :options="$degreeOptions" placeholder="Select degree" x-model="edu.degree"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Is Ongoing?</div>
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
        <div class="md:w-1/5 font-bold h-6 text-gray-600">University</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="type university name" x-model="edu.university" x-bind:name="'education['+index+'][university]'"></x-input>
        </div>
    </div>


    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-1/5 font-bold h-6 text-gray-600">Faculty</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="type faculty name" x-model="edu.faculty" x-bind:name="'education['+index+'][faculty]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-1/5 font-bold h-6 text-gray-600">Department</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="type department name" x-model="edu.department" x-bind:name="'education['+index+'][department]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-1/5 font-bold h-6 text-gray-600">Program</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="type program name" x-model="edu.program" x-bind:name="'education['+index+'][program]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-1/5 font-bold h-6 text-gray-600">Country</div>
        @php
            $countryOptions = \App\Models\Country::all()
                ->map( fn($c) => ['key'=>$c->id, 'label' => $c->name] );
        @endphp
        <div class="w-4/5">
            <x-select :options="$countryOptions" placeholder="select country" x-model="edu.country_id" x-bind:name="'education['+index+'][country_id]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeEducation(edu)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div> --}}




<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6">
    <input type="hidden" x-model="edu.id" x-bind:name="'education['+index+'][id]'">
    <!--degree-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label for="degree" class="block text-xs font-medium leading-6 text-gray-900">Degree</label>
        <div>
            <select type="text" x-model="edu.degree" x-bind:name="'education['+index+'][degree]'" id="degree" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                <option value="bachelor">BA - Bachelor</option>
                <option value="master">MA - Master</option>
                <option value="phd">PhD - Doctorate</option>
            </select>
        </div>
    </div>

     <!--is ongoing-->
    <div class="sm:col-span-2">
        <label for="is-ongoing" class="block text-xs font-medium leading-6 text-gray-900">Is Ongoing?</label>
        <div>
            <select type="text" x-model="edu.is_ongoing" x-bind:name="'education['+index+'][is_ongoing]'" id="is-ongoing" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                <option value="true">Yes</option>
                <option value="false">No</option>
            </select>
        </div>
    </div>

    <!--completed year-->
    <div class="sm:col-span-2">
        <label for="postal-code" class="block text-xs font-medium leading-6 text-gray-900">Year Completed</label>
        <div class="flex flex-col flex-grow" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500')
                </div>
                <input datepicker datepicker-autohide datepicker-pick-level="2" datepicker-format="yyyy" type="text" x-bind:name="'education['+index+'][year_completed]'"
                       class="pl-10 block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                       placeholder="select year" x-model="edu.year_completed">
            </div>
            @error('education.year_completed')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>




    <!--university-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label for="university" class="block text-xs font-medium leading-6 text-gray-900">University</label>
        <div>
            <input type="text" x-model="edu.university" x-bind:name="'education['+index+'][university]'" id="university" autocomplete="off" placeholder="university" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('education.university')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--faculty-->
    <div class="sm:col-span-2">
        <label for="faculty" class="block text-xs font-medium leading-6 text-gray-900">Faculty</label>
        <div>
            <input type="text" x-model="edu.faculty" x-bind:name="'education['+index+'][faculty]'" id="faculty" autocomplete="off" placeholder="faculty" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('education.faculty')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--department-->
    <div class="sm:col-span-2">
        <label for="department" class="block text-xs font-medium leading-6 text-gray-900">Department</label>
        <div>
            <input type="text" x-model="edu.department" x-bind:name="'education['+index+'][department]'" id="department" placeholder="department" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('education.department')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>


    <!--program-->
    <div class="sm:col-span-3">
        <label for="program" class="block text-xs font-medium leading-6 text-gray-900">Program</label>
        <div>
            <input type="text" x-model="edu.program" x-bind:name="'education['+index+'][program]'" id="program" autocomplete="off" placeholder="program" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('education.program')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--country-->
    <div class="sm:col-span-2">
        <label for="country" class="block text-xs font-medium leading-6 text-gray-900">Country</label>
        <div>
            <select type="text" x-model="edu.country_id" x-bind:name="'education['+index+'][country_id]'" id="country" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($countries as $country )
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </select>
            @error('education.country_id')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="sm:col-span-1">
        <button type="button" @click="removeEducation(edu)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>
