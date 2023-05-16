<x-card>
    {{-- @php $titleOptions = collect(\App\Models\Personnel::$title)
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
        ->map(fn( $c ) => ['key' => $c->id, 'label' => $c->name])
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
    </x-personnel-inputs::select-input> --}}









    <div>
        <h2 class="text-lg font-semibold leading-6 text-gray-900 px-3 pt-2">General information</h2>
        <p class="mb-1 max-w-2xl text-sm leading-6 text-gray-600 px-3">Here you can update personnel info.</p>
  
        <div class="mt-2 space-y-4 border-b border-gray-900/10 pb-12 sm:space-y-0 sm:divide-y sm:divide-gray-900/10 sm:border-t sm:pb-0">

            <!--first name-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">First name <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <input type="text" name="first_name" value="{{ old('first_name', $personnel->first_name) }}" id="first-name" autocomplete="off" placeholder="first name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('first_name')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--last name-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="last-name" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Last name <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <input type="text" name="last_name" value="{{ old('last_name', $personnel->last_name) }}" id="last-name" autocomplete="off" placeholder="last name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('last_name')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--father's name-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="father-name" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Father's name</label>
                <div class="sm:col-span-2">
                    <input type="text" name="father_name" value="{{ old('father_name', $personnel->father_name) }}" id="father-name" autocomplete="off" placeholder="father's name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('father_name')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--title-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="title" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Title <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <select id="title" name="title" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select title</option>
                        @foreach ($titleOptions as $title)
                            <option value="{{ $title }}" {{ $personnel->title === $title ? 'selected' : '' }} {{ old('title') == $title ? 'selected' : '' }}>{{ $title }}</option>
                        @endforeach
                    </select>
                    @error('title')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>
  
            <!--email-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="email" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Email address <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <input id="email" name="email" value="{{ old('email', $personnel->email) }}" type="email" autocomplete="off" placeholder="email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-md sm:text-sm sm:leading-6">
                    @error('email')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--birthdate-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="birthdate" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Birthdate <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input datepicker datepicker-format="yyyy-mm-dd" value="{{ old('birthdate', $personnel->birthdate) }}" type="text" name="birthdate" id="birthdate" autocomplete="off" placeholder="birthdate" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6" placeholder="Select date">
                    </div>
                    @error('birthdate')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>
  
            <!--birth coutry-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="birth-country" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Birthplace Country <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <select id="birth-country" name="birthplace_country_id" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" {{ $personnel->birthplace_country_id === $country->id ? 'selected' : '' }} {{ old('birthplace_country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                    @error('birthplace_country_id')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>
  
            <!--birth city-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="birthplace_city" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Birthplace City</label>
                <div class="sm:col-span-2">
                    <input type="text" name="birthplace_city" value="{{ old('birthplace_city', $personnel->birthplace_city) }}" id="birthplace_city" autocomplete="off" placeholder="birth city" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('birthplace_city')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            <!--gender-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="gender" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Gender <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <select id="gender" name="gender" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select gender</option>
                        <option value="0" @if ($personnel->gender == 0) selected @endif @if (old('gender') == 0) selected @endif>Female</option>
                        <option value="1" @if ($personnel->gender == 1) selected @endif @if (old('gender') == 1) selected @endif>Male</option>
                    </select>
                    @error('gender')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--document type / number-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="id_document_type" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">ID document type / Number <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2 flex items-center space-x-2">
                    <div class="w-full">
                        <select id="id_document_type" name="id_document_type" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                            <option disabled selected>select doc type</option>
                            <option value="id" @if ($personnel->id_document_type == 'id') selected @endif @if (old('id_document_type') === 'id') selected @endif>ID Card</option>
                            <option value="passport"  @if ($personnel->id_document_type == 'passport') selected @endif @if (old('id_document_type') === 'passport') selected @endif>Passport</option>
                        </select>
                        @error('id_document_type')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full">
                        <input type="text" name="id_personal_number" value="{{ old('id_personal_number', $personnel->id_personal_number) }}" id="id_personal_number" autocomplete="off" placeholder="number" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="number">
                        @error('id_personal_number')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

             <!--security no-->
             <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="security-number" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Security number</label>
                <div class="sm:col-span-2">
                    <input type="text" name="security_number" value="{{ old('security_number', $personnel->security_number) }}" id="security-number" autocomplete="off" placeholder="security number" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('security_number')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            <!--employment type-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="employment_type" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Employment type <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <select id="employment_type" name="employment_type" autocomplete="off" placeholder="employment type" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select employment type</option>
                        <option value="0" @if ($personnel->employment_type == 0) selected @endif @if (old('employment_type') == 0) selected @endif>Part time</option>
                        <option value="1" @if ($personnel->employment_type == 1) selected @endif @if (old('employment_type') == 1) selected @endif>Full time</option>
                    </select>
                    @error('employment_type')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--internal phone-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="internal-phone" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Internal phone</label>
                <div class="sm:col-span-2">
                    <input type="text" name="internal_phone" value="{{ old('internal_phone', $personnel->internal_phone) }}" id="internal-phone" autocomplete="off" placeholder="phone" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('internal_phone')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            
            
            <!--office no-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="office-number" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Office number</label>
                <div class="sm:col-span-2">
                    <input type="text" name="office_number" value="{{ old('office_number', $personnel->office_number) }}" id="office-number" autocomplete="off" placeholder="office number" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('office_number')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            <!--citizenship-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="citizenship" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Citizenship <span class="text-red-500 font-bold">*</span></label>
                <div class="sm:col-span-2">
                    <select id="citizenship" name="citizenship" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select country</option>
                        @foreach ($nationalities as $country)
                            <option value="{{ $country->id }}" {{ $personnel->citizenship === $country->id ? 'selected' : '' }} {{ old('citizenship') == $country->id ? 'selected' : '' }}>{{ $country->nationality }}</option>
                        @endforeach
                    </select>
                    @error('citizenship')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!--second citizenship-->
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                <label for="second_citizenship" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Second citizenship</label>
                <div class="sm:col-span-2">
                    <select id="second_citizenship" name="second_citizenship" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <option disabled selected>select country</option>
                        @foreach ($nationalities as $country)
                            <option value="{{ $country->id }}" {{ $personnel->second_citizenship === $country->id ? 'selected' : '' }} {{ old('second_citizenship') == $country->id ? 'selected' : '' }}>{{ $country->nationality }}</option>
                        @endforeach
                    </select>
                    @error('second_citizenship')
                        <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                    @enderror
                </div>
            </div>


        </div>
      </div>
</x-card>
