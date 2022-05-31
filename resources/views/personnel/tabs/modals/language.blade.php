


<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'language['+index+'][id]'" x-model="lang.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Language</div>
        @php
            $languageOptions =DB::table('student_langs')->select('slang_id', 'slang_name')->get()
                ->map( fn($l) => ['key'=>$l->slang_id, 'label' => $l->slang_name] );
        @endphp
        <div class="w-full">
            <x-select :options="$languageOptions" placeholder="select language" x-model="lang.slang_name" x-bind:name="'language['+index+'][language_id]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Is main?</div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center" x-data="{ checked : false}">
                {{-- <input type="checkbox" class="focus:ring-red-800 h-4 w-4 text-red-900 border-gray-300 rounded" x-model="lang.is_main"> --}}
                <input type="checkbox" id="is_main" x-bind:value="'!checked'"  x-bind:name="'language['+index+'][is_main]'"
                    class="focus:ring-red-800 h-4 w-4 text-red-900 border-gray-300 rounded" x-model="lang.is_main">
                <label for="is_main" class="ml-2 font-medium text-gray-600">This language is main</label>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Level</div>
        @php
            $levelOptions = collect(\App\Models\PersonnelLanguageInfo::$level)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-full">
            <x-select x-bind:name="'language['+index+'][level]'" :options="$levelOptions" placeholder="Select level" x-model="lang.level"></x-select>
        </div>
    </div>
   

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Training type</div>
        <div class="w-full">
            <x-input type="text" placeholder="training type" x-model="lang.training_type" x-bind:name="'language['+index+'][training_type]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Exam type</div>
        <div class="w-full">
            <x-input type="text" placeholder="exam type" x-model="lang.exam_type" x-bind:name="'language['+index+'][exam_type]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Score</div>
        <div class="w-full">
            <x-input type="number" placeholder="type score number" x-model="lang.score" x-bind:name="'language['+index+'][score]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeLanguage(lang)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div>


