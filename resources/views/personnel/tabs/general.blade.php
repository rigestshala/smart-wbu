<x-card>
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
