<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6"
    x-data="{
        languageErrors: {{ Js::from($errors->get('language.*')) }},
        getLanguageError(id, prop){
            return this.languageErrors[`language.${id}.${prop}`]
        }
    }">
    <input type="hidden" x-model="lang.id" x-bind:name="'language['+index+'][id]'">
    <!--language-->
    <div class="sm:col-span-2 sm:col-start-1">
        <label x-bind:for="'lang['+index+'][id]'" class="block text-xs font-medium leading-6 text-gray-900">Language <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="lang.language_id" x-bind:name="'language['+index+'][language_id]'" x-bind:id="'lang['+index+'][id]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option value="">select</option>
                @foreach ($personnelLanguages as $language )
                    <option value="{{ $language->id }}">{{ $language->name }}</option>
                @endforeach
            </select>
            <template x-for="error of getLanguageError(index,'language_id')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--is main-->
    <div class="sm:col-span-2">
        <label x-bind:for="'language['+index+'][is_main]'" class="block text-xs font-medium leading-6 text-gray-900">Is main? <span class="text-red-500 text-base">*</span></label>
        <div>
            <select type="text" x-model="lang.is_main"  x-bind:name="'language['+index+'][is_main]'" x-bind:id="'language['+index+'][is_main]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option value="false">No</option>
                <option value="true">Yes</option>
            </select>
            <template x-for="error of getLanguageError(index,'is_main')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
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
                <option value="">select</option>
                @foreach ($levelOptions as $level )
                    <option value="{{ $level }}">{{ $level }}</option>
                @endforeach
            </select>
            <template x-for="error of getLanguageError(index,'level')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--exam type-->
    <div class="sm:col-span-3">
        <label x-bind:for="'language['+index+'][exam_type]'" class="block text-xs font-medium leading-6 text-gray-900">Exam type</label>
        <div>
            <input type="text" x-model="lang.exam_type" x-bind:name="'language['+index+'][exam_type]'" x-bind:id="'language['+index+'][exam_type]'" autocomplete="off" placeholder="exam type" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getLanguageError(index,'exam_type')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <!--score-->
    <div class="sm:col-span-2">
        <label x-bind:for="'language['+index+'][score]'" class="block text-xs font-medium leading-6 text-gray-900">Score</label>
        <div>
            <input type="text" x-model="lang.score" x-bind:name="'language['+index+'][score]'" x-bind:id="'language['+index+'][score]'" autocomplete="off" placeholder="score" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            <template x-for="error of getLanguageError(index,'score')">
                <small class="font-bold text-xs text-red-500" x-text="error"></small>
            </template>
        </div>
    </div>

    <div class="sm:col-span-1">
        <button type="button" @click="removeLanguage(lang)" class="mt-4 sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>


