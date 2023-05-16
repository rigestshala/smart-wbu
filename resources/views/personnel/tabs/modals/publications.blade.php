{{-- <div class="col-span-3 md:col-span-2 p-4 space-y-3">
    <input type="hidden" x-bind:name="'publication['+index+'][id]'" x-model="p.id">
    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Code</div>
        <div class="w-4/5">
            <x-input type="text" placeholder="code" x-bind:name="'publication['+index+'][code]'" x-model="p.code"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Citation</div>
        <div class="w-4/5">
            <x-textarea type="text" placeholder="citation" x-bind:name="'publication['+index+'][citation]'" x-model="p.citation"></x-textarea>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center pb-1">
        <div class="w-1/5 font-bold h-6 text-gray-600">Author Count</div>
        <div class="w-4/5">
            <x-input type="number" placeholder="code" x-bind:name="'publication['+index+'][author_count]'" x-model="p.author_count"></x-input>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-end md:items-center pb-1">
        <x-danger-button class="flex gap-2 items-center" type="button" @click="removePublication(p)">
            @svg('icons/trash', 'h-6 w-6') Remove
        </x-danger-button>
    </div>
</div> --}}


<div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6">
    <input type="hidden" x-model="pub.id" x-bind:name="'publication['+index+'][id]'">

    <!--type-->
    <div class="sm:col-span-3 sm:col-start-1">
        <label x-bind:for="'publication['+index+'][pub_type_id]'" class="block text-xs font-medium leading-6 text-gray-900">Type</label>
        <div>
            <select type="text" x-model="pub.type" x-bind:name="'publication['+index+'][pub_type_id]'" x-bind:id="'publication['+index+'][pub_type_id]'" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                <option disabled selected>select</option>
                @foreach ($pubTypes as $pub )
                    <option value="{{ $pub->id }}">{{ $pub->type }}</option>
                @endforeach
            </select>
        </div>
    </div>

     <!--author count-->
    <div class="sm:col-span-3">
        <label x-bind:for="'publication['+index+'][author_count]'"  class="block text-xs font-medium leading-6 text-gray-900">Author count</label>
        <div>
            <input type="number" x-model="pub.author_count" placeholder="author count" x-bind:name="'publication['+index+'][author_count]'" x-bind:id="'publication['+index+'][author_count]'"  autocomplete="off" placeholder="university" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            @error('pub.author_count')
                <span class="text-xs font-bold text-red-500">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!--citation-->
    <div class="sm:col-span-5 sm:col-start-1">
        <label x-bind:for="'publication['+index+'][citation]'" class="block text-xs font-medium leading-6 text-gray-900">Citation</label>
        <div>
            <textarea x-model="pub.citation" x-bind:name="'publication['+index+'][citation]'" x-bind:id="'publication['+index+'][citation]'" rows="2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"> 

            </textarea>
        </div>
    </div>


    <div class="sm:col-span-1">
        <button type="button" @click="removePublication(pub)" class="sm:mt-6 w-full rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Remove</button>
    </div>

</div>
