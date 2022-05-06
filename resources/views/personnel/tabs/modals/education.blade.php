<div class="absolute top-14 md:top-0 left-0 justify-center md:p-10 overflow-y-auto overflow-x-hidden flex w-full"
    x-show="isEducationModalOpen">
    <div class="relative w-full md:w-3/4" role="dialog" tabindex="-1"
        x-on:click.away="isEducationModalOpen = false"
        x-cloak
        x-transition>
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="relative bg-white rounded-lg shadow _dark:bg-gray-700 md:p-0"  x-on:click.away="isEducationModalOpen = false">
            <div class="">
                <!-- Modal header -->
                <div class="flex justify-between items-center rounded-t border-b-2 border-gray-300 p-2">
                    <h3 class="text-xl font-bold text-red-900 dark:text-white">
                       Add New Education Info
                    </h3>
                    <button type="button" class="text-red-900 bg-transparent hover:bg-gray-200 hover:text-red-800 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="large-modal" x-on:click="isEducationModalOpen = false">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                <!-- Modal Body -->
                <div class="col-span-3 md:col-span-2 p-4">
                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Degree</div>
                        <div class="p-1 bg-white flex w-full">
                            <select id="degree" name="degree"
                                    class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                                <option disabled selected value>Select role type</option>
                                <option value="#">BA - Bachelor</option>
                                <option value="#">MA - Master</option>
                                <option value="#">PhD - Doctorate</option>
                            </select>
                            @if($errors->has('degree'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('degree')}}
                                </small>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Is Ongoing?</div>
                        <div class="p-1 bg-white flex w-full">
                            <div class="flex items-center">
                                <input type="checkbox" id="is_ongoing" name="is_ongoing" class="cursor-pointer">
                                <label for="is_ongoing" class="ml-2 font-medium text-gray-900">This education is not completed yet</label>
                            </div>
                            <div>

                                @if($errors->has('is_ongoing'))
                                    <small class="font-bold text-red-500">
                                        {{$errors->first('is_ongoing')}}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold text-gray-800">Year Completed</div>
                        <div class="relative md:ml-1 w-full mx-1">
                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input datepicker type="text" name="year_completed"
                                class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300"
                                placeholder="Select date">
                        </div>
                        @if($errors->has('year_completed'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('year_completed')}}
                            </small>
                        @endif
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">University</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="university" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type personnel university">
                            @if($errors->has('university'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('university')}}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Faculty</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="faculty" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type personnel faculty">
                            @if($errors->has('faculty'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('faculty')}}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Department</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="department" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type personnel department">
                            @if($errors->has('department'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('department')}}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Program</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="program" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type personnel program">
                            @if($errors->has('program'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('program')}}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                    <div class="md:w-44 font-bold h-6 text-gray-800">Country</div>
                    <div class="p-1 bg-white flex w-full flex flex-col md:flex-row gap-2">
                        <select id="country_id" name="country_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                            <option disabled selected value>Select country</option>
                            {{-- @foreach ($countries as $country )
                                <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                            @endforeach --}}
                        </select>
                        @if($errors->has('country'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('country')}}
                            </small>
                        @endif
                    </div>
                </div>
                
            </div>
                <!-- Modal footer -->
                <div class="rounded-b border-t-2 border-gray-300 _dark:border-gray-600 p-4">
                    <div class="flex flex-col md:flex-row items-center justify-end mt-4 md:mt-0">
                        <button data-modal-toggle="large-modal" type="button" class="text-white bg-red-700 hover:bg-red-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto" x-on:click="isEducationModalOpen = false">Close</button>
                        <button data-modal-toggle="large-modal" type="button" class="text-white bg-blue-700 hover:bg-blue-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto ml-2">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>