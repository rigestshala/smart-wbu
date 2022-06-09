<div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'publication['+index+'][id]'" x-model="p.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Code</div>
        <div class="w-full">
            <span x-text="p.id"></span>
            <x-input type="text" placeholder="code" x-bind:name="'publication['+index+'][code]'" x-model="p.code"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Citation</div>
        <div class="w-full">
            <x-textarea type="text" placeholder="citation" x-bind:name="'publication['+index+'][citation]'" x-model="p.citation"></x-textarea>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="md:w-52 font-bold h-6 text-gray-800">Author Count</div>
        <div class="w-full">
            <x-input type="number" placeholder="code" x-bind:name="'publication['+index+'][author_count]'" x-model="p.author_count"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removePublication(p)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div>