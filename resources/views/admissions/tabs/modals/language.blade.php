<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'language['+index+'][admission_id]'" x-model="lang.admission_id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Language</div>
        @php
            $languageOptions =DB::table('student_languages')->select('id', 'name')->get()
                ->map( fn($l) => ['key'=>$l->id, 'label' => $l->name] );
        @endphp
        <div class="w-4/5">
            <x-select :options="$languageOptions" placeholder="select language" x-model="lang.language_id" x-bind:name="'language['+index+'][language_id]'"></x-select>
            @error('language[0].language_id')
                <small class="font-bold text-xs text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Is native?</div>
        <div class="flex flex-col flex-grow w-4/5">
            <div class="flex items-center">
                <input type="radio" x-model="lang.is_native" value="1" x-bind:name="'language['+index+'][is_native]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                <label :for="'language['+index+'][is_native]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" x-model="lang.is_native" value="0" x-bind:name="'language['+index+'][is_native]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600 ml-4">
                <label :for="'language['+index+'][is_native]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
            </div>
            @error('language[0].is_native')
                <small class="font-bold text-xs text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Level</div>
        @php
            $levelOptions = collect(\App\Models\AdmissionLanguage::$level)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-4/5">
            <x-select x-bind:name="'language['+index+'][level]'" :options="$levelOptions" placeholder="Select level" x-model="lang.level"></x-select>
            @error('language[0].level')
                <small class="font-bold text-xs text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>


    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Exam type</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="exam type" x-model="lang.exam_type" x-bind:name="'language['+index+'][exam_type]'"></x-input>
            @error('language[0].exam_type')
                <small class="font-bold text-xs text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm text-gray-600">Exam date:</div>

        <div class="flex flex-col flex-grow w-4/5" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 _dark:text-gray-400" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                              clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input datepicker datepicker-format="yyyy-mm-dd" type="text" x-model="lang.exam_date" x-bind:name="'language['+index+'][exam_date]'"
                class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                placeholder="Select exam date">
            </div>
            @error('language[0].exam_date')
                <small class="font-bold text-xs text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Score</div>
        <div class="w-4/5">
            <x-input type="number" placeholder="type score number" x-model="lang.score" x-bind:name="'language['+index+'][score]'"></x-input>
            @error('language[0].score')
                <small class="font-bold text-xs text-red-500">
                    {{ $message }}
                </small>
            @enderror
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeLanguage(lang)">
            @svg('icons/trash', 'h-4 w-4') Remove
        </x-danger-button>
    </div>
</div>