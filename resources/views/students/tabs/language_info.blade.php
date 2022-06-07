<x-card title="Language Info">
    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Language</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 flex bg-white">
                    <select id="language[name]" name="language[name]"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select Language</option>
                        @foreach ($studentLanguages as $language )
                            <option value="{{ $language->slang_name }}">
                                    {{ $language->slang_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('language.name')
                    <small class="font-bold text-red-500">
                        {{ $message }}
                    </small>
                @enderror
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row items-center border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 text-gray-800">Is Native Language?</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white">
                    <input type="checkbox" id="language[is_native]" name="language[is_native]"
                       class="focus:ring-red-800 h-4 w-4 text-red-900 border-gray-300 rounded cursor-pointer">
                    <label for="language[is_native]" class="ml-2 font-medium text-gray-600">This language is main</label>
                </div>
                <div>
                    @error('language.is_native')
                        <small class="font-bold text-red-500">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    @php $levelOptions = collect(\App\Models\StudentLanguageInfo::$level)
       ->map(fn( $t, $k ) => ['key' => $k, 'label' => $t])
    @endphp
    <x-students-inputs::select-input
        label="Level"
        key="language[level]"
        placeholder="Select level"
        :options="$levelOptions"
        :value="optional($student->languageInfo)->level">
    </x-studens-inputs::select-input>

    <x-students-inputs::text-input
        label="Exam Type"
        key="language[exam_type]"
        placeholder="Exam type"
        :value="optional($student->languageInfo)->exam_type">
    </x-studens-inputs::text-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Exam Date</div>
        <div class="flex-1 flex flex-col md:flex-row">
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
                    <input datepicker type="text" id="language[exam_date]" name="language[exam_date]"
                           class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                           placeholder="Select date" value="{{ old('language.exam_date') }}">
                </div>
                @error('language.exam_date')
                    <small class="font-bold text-red-500">
                        {{ $message }}
                    </small>
                @enderror
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row items-center border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 text-gray-800">Score</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white">
                    <input type="number" id="language[score]" name="language[score]" placeholder="Type exam score"
                       class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300"
                       value="{{ old('language.score') }}">
                </div>
                <div>
                    @error('language.score')
                        <small class="font-bold text-red-500">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</x-card>

