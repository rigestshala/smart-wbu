<x-card title="General Info">
    <input name="admission_application_id" type="hidden" value="<?php echo $application->id; ?>">
    {{-- {{ dd($application->id) }} --}}
    <x-admissions-inputs::text-input
        label="Name" key="first_name"
        :value="$application->name">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input
        label="Surname" key="last_name"
        :value="$application->surname">
    </x-admissions-inputs::text-input>
 
    <x-admissions-inputs::text-input
        label="Father's Name" key="father_name"
        value="{{ $application->father_name ?? old('father_name')}}">
    </x-admissions-inputs::text-input>

    @php
        $genderOptions = collect(App\Models\Admission::$gender)->map( fn($o, $k) => ['key' =>$k, 'label' => ucfirst($o)])
    @endphp
    <x-admissions-inputs::select-input
        label="Gender" key="gender"
        :value="$application->gender"
        :options="$genderOptions"
        placeholder="Select gender">
    </x-admissions-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">Birthdate</div>
        <div class="flex flex-col md:flex-row w-3/4 ml-5 mr-3 mb-1">
            <span class="text-red-500 font-bold mr-2">*</span>
            <div class="w-full">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'h-5 w-5 text-gray-500 _dark:text-gray-400')
                    </div>
                    <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="birthdate"
                    class="@error('birthdate') border-red-500 @enderror bg-gradient-to-t from-cyan-50 to-blue-50 w-full focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300"
                    placeholder="Select date" value="{{ old('birthdate') ?: $application->birthdate }}">
                </div>
                @if($errors->has('birthdate'))
                    <small class="font-bold text-xs text-red-500">
                        {{$errors->first('birthdate')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">Birthplace</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 ml-1 mr-2">
                <div class="p-1 bg-white flex flex-col md:flex-row gap-2">
                    <span class="text-red-500 font-bold">*</span>
                    <select id="birthplace_zone" name="birthplace_zone" class="block pl-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="true" @selected(old('birthplace_zone') === 'true')>Qytet</option>
                        <option value="false" @selected(old('birthplace_zone') === 'false')>Fshat</option>
                    </select>
                    <span class="text-red-500 font-bold">*</span>
                    <x-input type="text" name="birthplace_district" placeholder="Rrethi"  id="birthplace_district"
                             :value="$application->birthplace_district"></x-input>
                    <span class="text-red-500 font-bold">*</span>
                    <x-input type="text" name="birthplace_municipality" placeholder="Bashkia"  id="birthplace_municipality"
                             :value="$application->birthplace_municipality"></x-input>
                    <span class="text-red-500 font-bold">*</span>
                    <x-input type="text" name="birthplace_city" placeholder="Emri i qytetit / fshatit"  id="birthplace_city"
                             :value="$application->birthplace_city"></x-input>
                </div>
            </div>
        </div>
    </div>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-admissions-inputs::select-input
        label="Birth Place Country" key="birthplace_country_id"
        :value="$application->birthplace_country_id"
        :options="$countryOptions"
        placeholder="Select birth country">
    </x-admissions-inputs::select-input>


    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">ID document type/Number</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 ml-1 mr-2">
                <div class="p-1 bg-white flex">
                    @php
                        $documentTypeOptions = collect(App\Models\Admission::$document)->map( fn($o, $k) => ['key' =>$k, 'label' => $o])
                    @endphp
                    <div class="w-1/2 mr-4 flex">
                        <span class="text-red-500 font-bold mr-2">*</span>
                        <div class="w-full">
                            <x-select  :options="$documentTypeOptions" placeholder="Select document type" name="id_document_type" :value="$application ? $application->id_document_type: '' "></x-select>
                        </div>
                    </div>
                    <div class="w-1/2">
                        <div class="flex">
                            <span class="text-red-500 font-bold mr-1">*</span>
                            <input type="text" name="id_personal_number" id="id_personal_number"
                                class="@error('id_personal_number') border-red-500 @enderror bg-gradient-to-t from-cyan-50 to-blue-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 w-full rounded-md sm:text-sm border-gray-300"
                                placeholder="Number" value="{{ old('id_personal_number') ?: $application->id_personal_number }}">
                        </div>
                        @if($errors->has('id_personal_number'))
                            <small class="font-bold text-xs text-red-500">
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
    <x-admissions-inputs::select-input
        label="Marital Status" key="marital_status"
        :value="$application->marital_status"
        :options="$statusOptions"
        placeholder="Select status">
    </x-admissions-inputs::select-input>

      
    @php
        $bloodOptions = collect(App\Models\Student::$blood)->map( fn($blood) => ['key' =>$blood, 'label' => $blood])
    @endphp
    <x-admissions-inputs::select-input
        label="Blood Type" key="blood"
        :value="$application->blood"
        :options="$bloodOptions"
        placeholder="Select blood type">
    </x-admissions-inputs::select-input>



    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">Citizenship</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 ml-1 mr-2">
                <div class="p-1 flex bg-white">
                    <span class="text-red-500 font-bold mr-2">*</span>
                    <select id="citizenship" name="citizenship"
                            class="@error('citizenship') border-red-500 @enderror bg-cyan-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select citizenship</option>
                        @foreach ($countries as $country )
                            <option value="{{  old('citizenship') ?: $country->id  }}"
                                    @if ($application->citizenship == $country->id) selected="selected" @endif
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
                    <small class="font-bold text-xs text-red-500 ml-5">
                        {{$errors->first('citizenship')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">Secondary Citizenship</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    <span class="text-red-500 font-bold mr-2">&nbsp;</span>
                    <select id="second_citizenship" name="second_citizenship"
                            class="@error('second_citizenship') border-red-500 @enderror bg-cyan-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select second citizenship</option>
                        @foreach ($countries as $country )
                            <option value="{{ old('second_citizenship') ?: $country->id }}"
                                    @if ($application->second_citizenship == $country->id) selected="selected" @endif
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
                    <small class="font-bold text-xs text-red-500 ml-5">
                        {{$errors->first('second_citizenship')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-admissions-inputs::text-input type="email" label="Personal E-mail" key="personal_email"
                                   placeholder="Email"
                                   :value="$application->email"></x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input type="tel" label="Phone Number" key="phone"
                                   value="{{ $application->phone ?? old('phone') }}">
    </x-admissions-inputs::text-input> 
</x-card>
