<div class="col-span-3 md:col-span-2 p-4 space-y-3" x-data="{
    languageErrors: {{ Js::from($errors->get('language.*')) }},
        getLanguageError(id, prop){
            return this.languageErrors[`language.${id}.${prop}`]
        }
    }">
    <input type="hidden" x-bind:name="'language['+index+'][id]'" x-model="lang.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Language</div>
        @php
            $languageOptions =DB::table('student_languages')->select('id', 'name')->get()
                ->map( fn($l) => ['key'=>$l->id, 'label' => $l->name] );
        @endphp
        <div class="w-4/5">
            <x-select :options="$languageOptions" placeholder="select language" x-model="lang.language_id" x-bind:name="'language['+index+'][language_id]'"></x-select>
            <template x-for="error of getLanguageError(index,'language_id')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Is native?</div>
        <div class="flex flex-col flex-grow w-4/5">
            <div class="flex items-center">
                <input type="radio" x-model="lang.is_native" value="1" x-bind:name="'language['+index+'][is_native]'" class="w-4 h-4 text-primary bg-gray-100 border-gray-300 focus:ring-primary __dark:focus:ring-primary __dark:ring-offset-gray-800 focus:ring-2 __dark:bg-gray-700 _dark:border-gray-600">
                <label :for="'language['+index+'][is_native]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" x-model="lang.is_native" value="0" x-bind:name="'language['+index+'][is_native]'" class="w-4 h-4 text-primary bg-gray-100 border-gray-300 focus:ring-primary __dark:focus:ring-primary __dark:ring-offset-gray-800 focus:ring-2 __dark:bg-gray-700 __dark:border-gray-600 ml-4">
                <label :for="'language['+index+'][is_native]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
            </div>
            <template x-for="error of getLanguageError(index,'is_native')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Level</div>
        @php
            $levelDescriptions = \App\Models\StudentLanguageInfo::getLevelEnglishDescriptions();
            $levelAlDescriptions = \App\Models\StudentLanguageInfo::getLevelAlbanianDescriptions();
            $levelOptions = collect(\App\Models\StudentLanguageInfo::$level)
                ->map(fn($t) => ['key' => $t, 'label' => $t.' - '.$levelDescriptions[$t].' / '.$levelAlDescriptions[$t]]);
        @endphp
        <div class="w-4/5">
            <x-select x-bind:name="'language['+index+'][level]'" :options="$levelOptions" placeholder="Select level" x-model="lang.level"></x-select>
            <template x-for="error of getLanguageError(index,'level')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>


    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Exam type</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="exam type" x-model="lang.exam_type" x-bind:name="'language['+index+'][exam_type]'"></x-input>
            <template x-for="error of getLanguageError(index,'exam_type')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm text-gray-600">Exam date</div>
        <div class="flex flex-col flex-grow w-4/5" x-data x-init="() => { if (typeof initDatepicker == 'function'){ initDatepicker() } }">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'h-5 w-5 text-gray-500 _dark:text-gray-400')
                </div>
                <input datepicker datepicker-format="yyyy-mm-dd" type="text" x-model="lang.exam_date" x-bind:name="'language['+index+'][exam_date]'"
                class="w-full bg-cyan-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300"
                placeholder="Select exam date">
            </div>
            <template x-for="error of getLanguageError(index,'exam_date')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-semibold text-sm h-6 text-gray-600">Score</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="type score number" x-model="lang.score" x-bind:name="'language['+index+'][score]'"></x-input>
            <template x-for="error of getLanguageError(index,'score')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <button type="button" @click="removeLanguage(lang)" class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-red-500 hover:bg-red-600">
            @svg('icons/trash', 'h-4 w-4') Remove
        </button>
    </div>
</div>