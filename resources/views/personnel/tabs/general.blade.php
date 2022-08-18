<x-card title="General Info">
    @php $titleOptions = collect(\App\Models\Personnel::$title)
        ->map(fn( $t ) => ['key' => $t, 'label' => $t])
    @endphp
    <x-personnel-inputs::select-input
        label="Title"
        key="title"
        placeholder="Select title"
        :options="$titleOptions"
        :value="$personnel->title">
    </x-personnel-inputs::select-input>

    <x-personnel-inputs::text-input
        label="First Name"
        key="first_name"
        :value="$personnel->first_name">
    </x-personnel-inputs::text-input>

    <x-personnel-inputs::text-input
        label="Last Name"
        key="last_name"
        :value="$personnel->last_name">
    </x-personnel-inputs::text-input>

    <x-personnel-inputs::text-input
        label="Father's Name"
        key="father_name"
        :value="$personnel->father_name">
    </x-personnel-inputs::text-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Birthdate</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="w-full flex-1 mx-3">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500 _dark:text-gray-400" fill="currentColor"
                             viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                  d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="birthdate"
                           class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                           placeholder="Select date" value="{{ old('birthdate') ?: $personnel->birthdate }}">
                </div>
                @if($errors->has('birthdate'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('birthdate')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-personnel-inputs::text-input
        label="Birthplace City"
        key="birthplace_city"
        :value="$personnel->birthplace_city">
    </x-personnel-inputs::text-input>

    @php $countryOptions = $countries
        ->map(fn( $c ) => ['key' => $c->country_id, 'label' => $c->country_name])
    @endphp
    <x-personnel-inputs::select-input
        label="Birthplace Country"
        key="birthplace_country_id"
        placeholder="Select country"
        :options="$countryOptions"
        :value="$personnel->birthplace_country_id">
    </x-personnel-inputs::select-input>

    @php $genderOptions = collect(\App\Models\Personnel::$gender)
        ->map(fn( $g, $k ) => ['key' => $k, 'label' => $g]);
    @endphp
    <x-personnel-inputs::select-input
        label="Gender"
        key="gender"
        placeholder="Select gender"
        :options="$genderOptions"
        :value="$personnel->gender">
    </x-personnel-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">ID document type/Number</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    @php
                        $documentTypeOptions = collect(App\Models\Personnel::$document)->map( fn($o, $k) => ['key' =>$k, 'label' => $o])
                    @endphp
                    <div class="w-1/2 mr-4">
                        <x-select  :options="$documentTypeOptions" placeholder="Select document type" name="id_document_type" :value="$personnel ? $personnel->id_document_type: '' "></x-select>
                    </div>
                    <div class="w-1/2">
                        <input type="text" name="id_personal_number" id="id_personal_number"
                            class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300"
                            placeholder="Number" value="{{ old('id_personal_number') ?: $personnel->id_personal_number }}"
                        >
                        @if($errors->has('id_personal_number'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('id_personal_number')}}
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


    <x-personnel-inputs::text-input
        label="Social Security Number"
        key="security_number"
        :value="$personnel->security_number">
    </x-personnel-inputs::text-input>

    @php $employmentTypeOptions = collect(\App\Models\Personnel::$employment_type)
        ->map(fn( $t, $k ) => ['key' => $k, 'label' => $t])
    @endphp
    <x-personnel-inputs::select-input
        label="Employment Type"
        key="employment_type"
        placeholder="Select employment type"
        :options="$employmentTypeOptions"
        :value="$personnel->employment_type">
    </x-personnel-inputs::select-input>

    <x-personnel-inputs::text-input
        type="tel"
        label="Internal Phone"
        key="internal_phone"
        :value="$personnel->internal_phone">
    </x-personnel-inputs::text-input>

    <x-personnel-inputs::text-input
        type="email"
        label="Email"
        key="email"
        :value="$personnel->email">
    </x-personnel-inputs::text-input>

    <x-personnel-inputs::text-input
        label="Office Number"
        key="office_number"
        :value="$personnel->office_number">
    </x-personnel-inputs::text-input>

    <x-personnel-inputs::select-input
        label="Citizenship"
        key="citizenship"
        placeholder="Select country"
        :options="$countryOptions"
        :value="$personnel->citizenship">
    </x-personnel-inputs::select-input>

    <x-personnel-inputs::select-input
        label="Second Citizenship"
        key="second_citizenship"
        placeholder="Select country"
        :options="$countryOptions"
        :value="$personnel->second_citizenship">
    </x-personnel-inputs::select-input>
</x-card>
