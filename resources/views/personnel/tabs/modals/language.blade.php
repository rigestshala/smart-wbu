<div class="bg-yellow-300 p-4">
    <div class="col-span-3 md:col-span-2">

        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Language</div>
            <div class="p-1 bg-white flex w-full md:w-2/3 flex flex-col md:flex-row gap-2">
                <select id="language_id" name="language_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                    <option disabled selected value>Select country</option>
                    {{-- @foreach ($languages as $language )
                        <option value="{{ $language->id }}" @if ($student->language_id == $country->id) selected="selected" @endif >{{ $language->name }}</option>
                    @endforeach --}}
                </select>
                @if($errors->has('language_id'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('language_id')}}
                    </small>
                @endif
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Is Main?</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <div class="flex items-center">
                    <input type="checkbox" id="is_main" name="is_main" class="cursor-pointer">
                    <label for="is_main" class="mx-2 font-medium text-gray-900">This is main language</label>
                </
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
            <div class="md:w-56 font-bold h-6 text-gray-800">Level</div>
            <div class="p-1 bg-white flex w-full md:w-2/3 flex flex-col md:flex-row gap-2">
                <select id="level" name="level" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                    <option disabled selected value>Select level</option>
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
            <div class="md:w-56 font-bold h-6 text-gray-800">Exam Type</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="text" name="exam_type" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type exam type">
                @if($errors->has('exam_type'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('exam_type')}}
                    </small>
                @endif
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center pb-1">
            <div class="md:w-56 font-bold h-6 text-gray-800">Score</div>
            <div class="p-1 bg-white flex w-full md:w-1/2">
                <input type="number" name="score" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type score">
                @if($errors->has('score'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('score')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
</div>
