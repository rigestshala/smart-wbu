<div class="flex items-center justify-between space-x-2 w-full">
    <input type="hidden" x-model="book.id" x-bind:name="'textbooks['+index+'][id]'">
    <div class="font-semibold h-6 text-gray-600" x-text="index+1+'.'"></div>
    <span class="text-red-500 font-bold">*</span>
    <input type="text" x-model="book.textbook" x-bind:name="'textbooks['+index+'][textbook]'" 
        class="bg-gradient-to-t from-cyan-50 to-blue-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2">
    <div class="flex flex-col md:flex-row justify-end md:items-center">
        <template x-if="!syllabusLocked">
            <button class="flex gap-2 items-center bg-gray-100 hover:bg-gray-200 p-2 rounded" type="button" @click="removeTextbook(book)">
                @svg('icons/cross', 'h-5 w-5')
            </button>
        </template>
    </div>
</div>
<template x-for="error of getTextbookError(index,'textbook')">
    <small class="font-bold text-xs text-red-500 pl-11" x-text="error"></small>
</template>