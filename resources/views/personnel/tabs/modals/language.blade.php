{{-- 
<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'language['+index+'][id]'" x-model="lang.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Language</div>
        @php
            $languageOptions =DB::table('personnel_languages')->select('id', 'name')->get()
                ->map( fn($l) => ['key'=>$l->id, 'label' => $l->name] );
        @endphp
        <div class="w-full">
            <x-select :options="$languageOptions" placeholder="select language" x-model="lang.language_id" x-bind:name="'language['+index+'][language_id]'"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/6 font-bold h-6 text-gray-600">Is main?</div>
        <div class="flex flex-col flex-grow">
            <div class="flex items-center">
                <input type="radio" x-model="lang.is_main" value="1" x-bind:name="'language['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                <label :for="'language['+index+'][is_main]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                <input type="radio" x-model="lang.is_main" value="0" x-bind:name="'language['+index+'][is_main]'" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-red-900 _dark:focus:ring-red-900 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600 ml-4">
                <label :for="'language['+index+'][is_main]'" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Level</div>
        @php
            $levelOptions = collect(\App\Models\PersonnelLanguageInfo::$level)
                ->map( fn($t) => ['key'=>$t, 'label' => $t] );
        @endphp
        <div class="w-full">
            <x-select x-bind:name="'language['+index+'][level]'" :options="$levelOptions" placeholder="Select level" x-model="lang.level"></x-select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Exam type</div>
        <div class="w-full">
            <x-input type="text" placeholder="exam type" x-model="lang.exam_type" x-bind:name="'language['+index+'][exam_type]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Score</div>
        <div class="w-full">
            <x-input type="number" placeholder="type score number" x-model="lang.score" x-bind:name="'language['+index+'][score]'"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removeLanguage(lang)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div> --}}





<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6">
    <input type="hidden" x-model="lang.id" x-bind:name="'language['+index+'][id]'">

    <!--language-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label x-bind:for="'lang['+index+'][id]'" class="block text-xs font-medium leading-6 text-gray-900">Language</label>
        <div>
            <select type="text" x-model="lang.language_id" x-bind:name="'language['+index+'][language_id]'" x-bind:id="'lang['+index+'][id]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($personnelLanguages as $language )
                    <option value="{{ $language->id }}">{{ $language->name }}</option>
                @endforeach
            </select>
            @error('lang.language_id')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--is main-->
    <div class="sm:col-span-2">
        <label x-bind:for="'language['+index+'][is_main]'" class="block text-xs font-medium leading-6 text-gray-900">Is main?</label>
        <div>
            <select type="text" x-model="lang.is_main"  x-bind:name="'language['+index+'][is_main]'" x-bind:id="'language['+index+'][is_main]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option value="false">No</option>
                <option value="true">Yes</option>
            </select>
            @error('lang.is_main')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--Level-->
    @php
        $levelOptions = \App\Models\PersonnelLanguageInfo::$level;
    @endphp
    <div class="sm:col-span-2">
        <label x-bind:for="'language['+index+'][level]'" class="block text-xs font-medium leading-6 text-gray-900">Level</label>
        <div>
            <select type="text" x-model="lang.level" x-bind:name="'language['+index+'][level]'" x-bind:id="'language['+index+'][level]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($levelOptions as $level )
                    <option value="{{ $level }}">{{ $level }}</option>
                @endforeach
            </select>
            @error('lang.level')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--exam type-->
    <div class="sm:col-span-3">
        <label x-bind:for="'language['+index+'][exam_type]'" class="block text-xs font-medium leading-6 text-gray-900">Exam type</label>
        <div>
            <input type="text" x-model="lang.exam_type" x-bind:name="'language['+index+'][exam_type]'" x-bind:id="'language['+index+'][exam_type]'" autocomplete="off" placeholder="exam type" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('lang.exam_type')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--score-->
    <div class="sm:col-span-2">
        <label x-bind:for="'language['+index+'][score]'" class="block text-xs font-medium leading-6 text-gray-900">Score</label>
        <div>
            <input type="text" x-model="lang.score" x-bind:name="'language['+index+'][score]'" x-bind:id="'language['+index+'][score]'" autocomplete="off" placeholder="score" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('lang.score')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="sm:col-span-1">
        <button type="button" @click="removeLanguage(lang)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>


