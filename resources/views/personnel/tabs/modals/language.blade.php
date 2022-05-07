<div class="absolute top-14 md:top-0 left-0 justify-center md:p-10 overflow-y-auto overflow-x-hidden flex justify-center w-full"
    x-show="isLanguageModalOpen">
    <div class="relative w-full md:w-3/4" role="dialog" tabindex="-1"
        x-on:click.away="isLanguageModalOpen = false"
        x-cloak
        x-transition>
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="relative bg-white rounded-lg shadow _dark:bg-gray-700 md:p-0"  x-on:click.away="isLanguageModalOpen = false">
            <div class="">
                <!-- Modal header -->
                <div class="flex justify-between items-center rounded-t border-b-2 border-gray-300 p-2">
                    <h3 class="text-xl font-bold text-red-900 dark:text-white">
                       Add New Language
                    </h3>
                    <button type="button" class="text-red-900 bg-transparent hover:bg-gray-200 hover:text-red-800 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="large-modal" x-on:click="isLanguageModalOpen = false">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                <!-- Modal Body -->
                <div class="col-span-3 md:col-span-2 p-4">
                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Language:</div>
                        <div class="p-1 bg-white flex w-full flex flex-col md:flex-row gap-2">
                            <select id="language_id" name="language_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                                <option disabled selected value>select language</option>
                                {{-- @foreach ($countries as $country )
                                    <option value="{{ $country->id }}" @if ($student->language_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                                @endforeach --}}
                            </select>
                            @if($errors->has('language'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('language')}}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Is Main?:</div>
                        <div class="p-1 bg-white flex w-full">
                            <div class="flex items-center">
                                <input type="checkbox" id="is_main" name="is_main" class="cursor-pointer">
                                <label for="is_main" class="ml-2 font-medium text-gray-900">This education is not completed yet</label>
                            </div>
                            <div>

                                @if($errors->has('is_main'))
                                    <small class="font-bold text-red-500">
                                        {{$errors->first('is_main')}}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Level:</div>
                        <div class="p-1 bg-white flex w-full flex flex-col md:flex-row gap-2">
                            <select id="level" name="level" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                                <option disabled selected value>select language</option>
                                <option value="A1">A1</option>
                                <option value="A2">A2</option>
                                <option value="B1">B1</option>
                                <option value="B2">B2</option>
                                <option value="C1">C1</option>
                                <option value="C2">C2</option>
                            </select>
                            @if($errors->has('level'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('level')}}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Training Type:</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="training_type" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type training type">
                            @if($errors->has('training_type'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('training_type')}}
                                </small>
                            @endif
                        </div>
                    </div>
            
                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Exam Type:</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="exam_type" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type exam type">
                            @if($errors->has('exam_type'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('exam_type')}}
                                </small>
                            @endif
                        </div>
                    </div>
            
                    <div class="flex flex-col md:flex-row items-center pb-1">
                        <div class="md:w-44 font-bold h-6 text-gray-800">Score:</div>
                        <div class="p-1 bg-white flex w-full">
                            <input type="text" name="score" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type score">
                            @if($errors->has('score'))
                                <small class="font-bold text-red-500">
                                    {{$errors->first('score')}}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Modal footer -->
                <div class="rounded-b border-t-2 border-gray-300 _dark:border-gray-600 p-4">
                    <div class="flex flex-col md:flex-row items-center justify-end mt-4 md:mt-0">
                        <button data-modal-toggle="large-modal" type="button" class="text-white bg-red-700 hover:bg-red-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto" x-on:click="isLanguageModalOpen = false">Close</button>
                        <button data-modal-toggle="large-modal" type="button" class="text-white bg-blue-700 hover:bg-blue-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto ml-2">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

