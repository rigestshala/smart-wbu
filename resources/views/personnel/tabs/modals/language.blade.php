


<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'language['+index+'][id]'" x-model="lang.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Language</div>
        @php
            $languageOptions =DB::table('personnel_langs')->select('plang_id', 'plang_name')->get()
                ->map( fn($l) => ['key'=>$l->plang_id, 'label' => $l->plang_name] );
        @endphp
        <div class="w-full">
            <x-select :options="$languageOptions" placeholder="select language" x-model="lang.plang_name" x-bind:name="'language['+index+'][language_id]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-44 font-bold h-6 text-gray-800">Is main?</div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center">
                <input checked type="radio" value="true" id="is_main" x-bind:name="'language['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                <label for="is_main" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" value="false" id="is_main" x-bind:name="'language['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600 ml-4">
                <label for="is_main" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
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


