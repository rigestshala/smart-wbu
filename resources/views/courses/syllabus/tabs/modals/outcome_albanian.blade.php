<div class="flex items-center justify-between space-x-2 w-full">
    <input type="hidden" x-model="otc.id" x-bind:name="'outcomeAlb['+index+'][id]'">
    <div class="font-bold h-6 text-gray-600" x-text="index+1+'.'"></div>
    <span class="text-red-500 font-bold">*</span>
    <input type="text" x-model="otc.text" x-bind:name="'outcomeAlb['+index+'][text]'" class="bg-gradient-to-t from-cyan-50 to-blue-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2">
    <input type="hidden" x-bind:value="index+1" x-bind:name="'outcomeAlb['+index+'][order]'">
    <div class="flex flex-col md:flex-row justify-end md:items-center">
        <template x-if="!syllabusLocked">
            <button class="flex gap-2 items-center bg-gray-100 hover:bg-gray-200 p-2 rounded" type="button" @click="removeOutcome(otc)">
                @svg('icons/cross', 'h-5 w-5')
            </button>
        </template>
    </div>
</div>
<template x-for="error of getOutcomeAlbError(index,'text')">
    <small class="font-bold text-xs text-red-500 pl-11" x-text="error"></small>
</template>