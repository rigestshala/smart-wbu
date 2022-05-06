<div class="bg-yellow-300 p-4">
    <div class="col-span-3 md:col-span-2">
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Role Type</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="role_type" name="role_type"
                        class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select role type</option>
                    <option value="#">Administrative</option>
                    <option value="#">Academic</option>
                    <option value="#">Council</option>
                </select>
                @if($errors->has('role_type'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('role_type')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Position</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="position" name="position"
                        class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select position</option>
                    <option value="#">option</option>
                </select>
                @if($errors->has('position'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('position')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Unit</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="unit" name="unit"
                        class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select role type</option>
                    <option value="#">Administrative</option>
                    <option value="#">Academic</option>
                    <option value="#">Council</option>
                </select>
                @if($errors->has('unit'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('unit')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Appointment Type</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <select id="appointment_type" name="appointment_type"
                        class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                    <option disabled selected value>Select role type</option>
                    <option value="#">Appointed</option>
                    <option value="#">Acting</option>
                    <option value="#">Ex Officio</option>
                </select>
                @if($errors->has('appointment_type'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('appointment_type')}}
                    </small>
                @endif
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Is Main?</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <div class="flex items-center">
                    <input type="checkbox" id="is_main" name="is_main" class="cursor-pointer">
                    <label for="is_main" class="mx-2 font-medium text-gray-900">This is main appointment</label>
                </<div>

                @if($errors->has('is_main'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('is_main')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Start Date</div>
            <div class="relative md:ml-1">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                </div>
                <input datepicker type="text" name="start_date" class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300" placeholder="Select date">
            </div>
            @if($errors->has('start_date'))
                <small class="font-bold text-red-500">
                    {{$errors->first('start_date')}}
                </small>
            @endif
        </div>
        <div class="flex flex-col md:flex-row items-center pb-1">
        <div class="md:w-56 font-bold h-6 text-gray-800">End Date</div>
        <div class="relative md:ml-1">
            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
            </div>
            <input datepicker type="text" name="end_date" class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300" placeholder="Select date">
        </div>
        @if($errors->has('end_date'))
            <small class="font-bold text-red-500">
                {{$errors->first('end_date')}}
            </small>
        @endif
    </div>
    </div>
</div>
