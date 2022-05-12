<x-card title="General Info">
    <x-students-inputs::text-input label="Name" key="name"
                                   value="{{ $student->name ??  old('name') }}">
    </x-students-inputs::text-input>
    <x-students-inputs::text-input label="Surname" key="surname"
                                    value="{{ $student->surname ??  old('surname') }}">
    </x-students-inputs::text-input>
    <x-students-inputs::text-input label="Father's Name" key="father_name"
                                value="{{ $student->father_name ?? old('father_name')}}">
    </x-students-inputs::text-input>

    @php
        $genderOptions = collect(App\Models\Student::$gender)->map( fn($o, $k) => ['key' =>$k, 'label' => $o])
    @endphp

    <x-students-inputs::select-input label="Gender" key="gender"
                                     :value="$student->gender"
                                     :options="$genderOptions"
                                     placeholder="Select gender"></x-students-inputs::select-input>


    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-2 mb-2">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birthdate</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="w-full flex-1 mx-3">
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
                           placeholder="Select date" value="{{ old('birthdate') ?: $student->birthdate }}">
                </div>
                @if($errors->has('birthdate'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('birthdate')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-students-inputs::text-input label="Birth Place" key="birth_place"
                                   value="{{ $student->birth_place ?? old('birth_place') }}">
    </x-students-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-students-inputs::select-input label="Birth Place Country" key="country_id"
                                     :value="$student->country_id"
                                     :options="$countryOptions"
                                     placeholder="Select birth country"></x-students-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">ID document type/Number</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    <select id="document_type" name="document_type"
                            class="bg-gray-50 mr-2 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        @foreach ( App\Models\Student::$document as $d )
                            <option @if ($student->document_type == $d) selected="selected" @endif>{{ $d }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="personal_number" id="personal_number"
                           class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300"
                           placeholder="Number" value="{{ old('personal_number') ?: $student->personal_number }}">
                </div>
                @if($errors->has('personal_number'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('personal_number')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Marital Status</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 flex bg-white">
                    <select id="status" name="status"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select marital status</option>
                        @foreach ( App\Models\Student::$status as $s )
                            <option @if ($student->status == $s) selected="selected" @endif>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                @if($errors->has('status'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('status')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Blood Type</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 flex bg-white">
                    <select id="blood" name="blood"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select blood group</option>
                        @foreach ( App\Models\Student::$blood as $b )
                            <option @if ($student->blood == $b) selected="selected" @endif>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                @if($errors->has('blood'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('blood')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Citizenship</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 flex bg-white">
                    <select id="citizenship" name="citizenship"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select citizenship</option>
                        @foreach ($countries as $country )
                            <option value="{{ $country->id }}"
                                    @if ($student->citizenship == $country->id) selected="selected" @endif>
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
    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Secondary Citizenship</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    <select id="second_citizenship" name="second_citizenship"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select second citizenship</option>
                        @foreach ($countries as $country )
                            <option value="{{ $country->id }}"
                                    @if ($student->second_citizenship == $country->id) selected="selected" @endif>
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

    <x-students-inputs::text-input type="email" label="Personal E-mail" key="email"
                                   placeholder="Email"
                                   value="{{ $student->email ?? old('email') }}">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input type="tel" label="Phone Number" key="phone"
                                   value="{{ $student->phone ?? old('phone') }}">
    </x-students-inputs::text-input>

</x-card>
