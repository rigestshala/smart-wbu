<x-card title="General Info">
    <input name="admission_application_id" type="hidden" value="<?php echo $applicant->id; ?>">

    <x-students-inputs::text-input
        label="Name" key="name"
        :value="$applicant->name">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input
        label="Surname" key="surname"
        :value="$applicant->surname">
    </x-students-inputs::text-input>
 
    <x-students-inputs::text-input
        label="Father's Name" key="father_name"
        value="{{ $applicant->father_name ?? old('father_name')}}">
    </x-students-inputs::text-input>

    @php
        $genderOptions = collect(App\Models\Admission::$gender)->map( fn($o, $k) => ['key' =>$k, 'label' => $o])
    @endphp
    <x-students-inputs::select-input
        label="Gender" key="gender"
        :value="$applicant->gender"
        :options="$genderOptions"
        placeholder="Select gender">
    </x-students-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">Birthdate</div>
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
                           placeholder="Select date" value="{{ old('birthdate') ?: $applicant->birthdate }}">
                </div>
                @if($errors->has('birthdate'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('birthdate')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">Birthplace</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex flex-col md:flex-row gap-4">
                    <x-input type="text" name="birthplace_district" placeholder="District"  id="birthplace_district"
                             :value="$applicant->birthplace_district"></x-input>
                    <x-input type="text" name="birthplace_municipality" placeholder="Municipality"  id="birthplace_municipality"
                             :value="$applicant->birthplace_municipality"></x-input>
                    <x-input type="text" name="birthplace_city" placeholder="City"  id="birthplace_city"
                             :value="$applicant->birthplace_city"></x-input>
                </div>
            </div>
        </div>
    </div>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-students-inputs::select-input
        label="Birth Place Country" key="birthplace_country_id"
        :value="$applicant->birthplace_country_id"
        :options="$countryOptions"
        placeholder="Select birth country">
    </x-students-inputs::select-input>


    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">ID document type/Number</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    @php
                        $documentTypeOptions = collect(App\Models\Admission::$document)->map( fn($o, $k) => ['key' =>$k, 'label' => $o])
                    @endphp
                    <div class="w-1/2 mr-4">
                        <x-select  :options="$documentTypeOptions" placeholder="Select document type" name="id_document_type" :value="$applicant ? $applicant->id_document_type: '' "></x-select>
                    </div>
                    <div class="w-1/2">
                        <input type="text" name="id_personal_number" id="id_personal_number"
                            class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300"
                            placeholder="Number" value="{{ old('id_personal_number') ?: $applicant->id_personal_number }}"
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

  
    @php
        $statusOptions = collect(App\Models\Student::$marital_status)->map( fn($o, $k) => ['key' =>$k, 'label' => $o])
    @endphp
    <x-students-inputs::select-input
        label="Marital Status" key="marital_status"
        :value="$applicant->marital_status"
        :options="$statusOptions"
        placeholder="Select status">
    </x-students-inputs::select-input>

      
    @php
        $bloodOptions = collect(App\Models\Student::$blood)->map( fn($blood) => ['key' =>$blood, 'label' => $blood])
    @endphp
    <x-students-inputs::select-input
        label="Blood Type" key="blood"
        :value="$applicant->blood"
        :options="$bloodOptions"
        placeholder="Select blood type">
    </x-students-inputs::select-input>



    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">Citizenship</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 flex bg-white">
                    <select id="citizenship" name="citizenship"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select citizenship</option>
                        @foreach ($countries as $country )
                            <option value="{{  old('citizenship') ?: $country->id  }}"
                                    @if ($applicant->citizenship == $country->id) selected="selected" @endif
                                    {{ old('citizenship') == $country->id ? 'selected' : '' }}>
                                @if ($country->nationality == NULL)
                                    {{ $country->name }}
                                @else
                                    {{ $country->nationality }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($errors->has('citizenship'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('citizenship')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">Secondary Citizenship</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    <select id="second_citizenship" name="second_citizenship"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select second citizenship</option>
                        @foreach ($countries as $country )
                            <option value="{{ old('second_citizenship') ?: $country->id }}"
                                    @if ($applicant->second_citizenship == $country->id) selected="selected" @endif
                                    {{ old('second_citizenship') == $country->id ? 'selected' : '' }}>
                                @if ($country->nationality == NULL)
                                    {{ $country->name }}
                                @else
                                    {{ $country->nationality }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($errors->has('second_citizenship'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('second_citizenship')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-students-inputs::text-input type="email" label="Personal E-mail" key="personal_email"
                                   placeholder="Email"
                                   :value="$applicant->personal_email"></x-students-inputs::text-input>

    <x-students-inputs::text-input type="tel" label="Phone Number" key="phone"
                                   value="{{ $applicant->phone ?? old('phone') }}">
    </x-students-inputs::text-input> 

</x-card>
