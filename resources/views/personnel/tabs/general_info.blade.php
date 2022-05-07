<div class="grid grid-cols-3 gap-4">
    <div class="col-span-3 md:col-span-2">
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Title <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="title" name="title" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select personnel</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                </select>
                @if($errors->has('title'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('title')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Name <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="text" name="name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type personnel name"
                    :value="personnelShowing.name">
                @if($errors->has('name'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('name')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Surname <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="text" name="surname" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel surname"
                    :value="personnelShowing.surname">
                @if($errors->has('surname'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('surname')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Father's name <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="text" name="father_name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel father's name"
                    :value="personnelShowing.father_name">
                @if($errors->has('father_name'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('father_name')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Birthdate <span class="text-red-600">*</span>:</div>
            <div class="relative md:ml-1">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                </div>
                <input datepicker type="text" name="birthdate" class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300" placeholder="Select date">
            </div>
            @if($errors->has('birthdate'))
                <small class="font-bold text-red-500">
                    {{$errors->first('birthdate')}}
                </small>
            @endif
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Birth Place <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-2/3 flex flex-col md:flex-row gap-2">
                <div class="w-full md:w-1/3">
                    <input type="text" name="birth_place" id="birth_place" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300 w-full" placeholder="type birthplace"
                        :value="personnelShowing.birth_place">
                </div>
                <select id="country_id" name="country_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                    <option disabled selected value>Select birth country</option>
                    {{-- @foreach ($countries as $country )
                        <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                    @endforeach --}}
                </select>
                @if($errors->has('birth_place'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('birth_place')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Gender <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2 flex w-1/2">
                <select id="gender" name="gender" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                    {{-- @foreach ( App\Models\Student::$gender as $g )
                        <option @if ($student->gender == $g) selected="selected" @endif>{{ $g }}</option>
                    @endforeach --}}
                </select>
                @if($errors->has('gender'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('gender')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">ID Document Type/ID No</div>
            <div class="p-1 bg-white flex w-full md:w-2/3 flex flex-col md:flex-row gap-2">
                <select id="document_type" name="document_type" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                    <option disabled selected value>Select id document type</option>
                    {{-- @foreach ($countries as $country )
                        <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                    @endforeach --}}
                </select>
                <input type="text" name="id_number" id="id_number" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300" placeholder="type id number"
                    :value="personnelShowing.id_number">
                @if($errors->has('id_number'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('id_number')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Social Security No: </div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="text" name="security_number" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type social security"
                    :value="personnelShowing.security_number">
                @if($errors->has('security_number'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('security_number')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Employment type <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="employment_type" name="employment_type" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select employment type</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                </select>
                @if($errors->has('employment_type'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('employment_type')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Internal phone: </div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="tel" name="internal_phone" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type internal phone">
                @if($errors->has('internal_phone'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('internal_phone')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Email <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="email" name="email" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type email">
                @if($errors->has('email'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('email')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Office No:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="office_number" name="office_number" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select office number</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                </select>
                @if($errors->has('office_number'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('office_number')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Citizenship <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="citizenship" name="citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select citizenship</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                </select>
                @if($errors->has('citizenship'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('citizenship')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Secondary citizenship <span class="text-red-600">*</span>:</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="secondary_citizenship" name="secondary_citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select secondary citizenship</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                    <option value="#">option</option>
                </select>
                @if($errors->has('secondary_citizenship'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('secondary_citizenship')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
    <div class="border-2 border-gray-500">
        Heyy
    </div>
</div>
