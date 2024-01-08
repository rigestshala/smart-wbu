<div>
    <div class="flex items-center justify-between space-x-2 w-full py-1">
        <div class="text-right bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded" x-text="index + 1"></div>
        <input type="hidden" x-model="otc.id" x-bind:name="'outcomesAlb['+index+'][id]'">
        <input type="text" x-model="otc.text" x-bind:name="'outcomesAlb['+index+'][text]'" autocomplete="off" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
        <template x-if="!syllabusLocked">
            <button class="text-right bg-gray-100 hover:bg-gray-200 p-2 rounded" type="button" @click="removeOutcome(otc)">
                @svg('icons/cross', 'h-5 w-5')
            </button>
        </template>
        <input type="hidden" x-bind:value="index+1" x-bind:name="'outcomesAlb['+index+'][order]'">
    </div>
    <template x-for="error of getOutcomeAlbError(index, 'text')">
        <small class="font-bold text-xs text-red-500 ml-10 relative -top-2" x-text="error"></small>
    </template>
</div>
    